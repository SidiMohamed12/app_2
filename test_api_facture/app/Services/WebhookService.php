<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PaymentNotification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WebhookService
{
    /**
     * Send payment status notification to school's webhook.
     */
    public function sendPaymentNotification(Payment $payment, string $status): void
    {
        $school = $payment->invoice->school;

        if (!$school->webhook_url) {
            Log::info("No webhook URL configured for school: {$school->nom_ecole}");
            return;
        }

        $notification = PaymentNotification::create([
            'payment_id' => $payment->id,
            'school_id' => $school->id,
            'status' => $status,
            'sent_at' => now(),
        ]);

        $this->sendWebhook($payment, $school, $notification, $status);
    }

    /**
     * Send webhook with retry logic.
     */
    private function sendWebhook(Payment $payment, $school, PaymentNotification $notification, string $status, int $attempt = 1): void
    {
        try {
            $payload = [
                'statut' => $status,  // confirmed ou refused
                'code_transaction' => $payment->code_transaction,
                'montant' => (float) $payment->montant_payement,
                'reference_facture' => $payment->invoice->invoice_reference,
                'date_notification' => now()->format('Y-m-d H:i:s'),
                'message' => $status === 'confirmed' 
                    ? 'Paiement confirmé avec succès' 
                    : 'Paiement refusé: ' . ($payment->refusal_reason ?? 'Aucune raison spécifiée'),
            ];

            Log::info("📤 Envoi webhook vers {$school->nom_ecole}", [
                'url' => $school->webhook_url,
                'payload' => $payload,
            ]);

            $response = Http::timeout(30)
                ->withHeaders([
                    'X-API-Key' => $school->api_key ?? '',
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->post($school->webhook_url, $payload);

            $notification->update([
                'response_code' => $response->status(),
                'is_delivered' => $response->successful(),
                'retry_count' => $attempt - 1,
            ]);

            Log::info("📥 Réponse webhook de {$school->nom_ecole}", [
                'status' => $response->status(),
                'body' => $response->body(),
                'attempt' => $attempt,
            ]);

            if (!$response->successful() && $attempt < 3) {
                // Retry after delay
                sleep(5 * $attempt);
                $this->sendWebhook($payment, $school, $notification, $status, $attempt + 1);
            }

        } catch (\Exception $e) {
            Log::error("Webhook failed for {$school->nom_ecole}", [
                'error' => $e->getMessage(),
                'attempt' => $attempt,
            ]);

            $notification->update([
                'retry_count' => $attempt,
                'is_delivered' => false,
            ]);

            if ($attempt < 3) {
                sleep(5 * $attempt);
                $this->sendWebhook($payment, $school, $notification, $status, $attempt + 1);
            }
        }
    }
}
