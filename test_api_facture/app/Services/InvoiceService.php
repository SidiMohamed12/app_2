<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\School;
use App\Models\ApiLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class InvoiceService
{
    /**
     * Create an invoice and send it to the school's API.
     */
    public function createAndSendInvoice(School $school, array $data): Invoice
    {
        return DB::transaction(function () use ($school, $data) {
            // Create invoice
            $invoice = Invoice::create([
                'school_id' => $school->id,
                'invoice_reference' => Invoice::generateReference(),
                'nom_ecole' => $data['nom_ecole'],
                'date' => $data['date'],
                'montant' => $data['montant'],
                'services' => $data['services'],
                'status' => 'sent',
                'sent_at' => now(),
            ]);

            // Send invoice to school's API if configured and create payment from response
            if ($school->api_url) {
                $paymentData = $this->sendInvoiceToSchool($school, $invoice);
                
                // Create payment record from school's response
                if ($paymentData) {
                    Payment::create([
                        'invoice_id' => $invoice->id,
                        'montant_payement' => $paymentData['montant_payement'],
                        'banque' => $paymentData['banque'],
                        'code_transaction' => $paymentData['code_transaction'],
                        'date' => $paymentData['date'],
                        'statut' => 'pending',
                    ]);
                }
            } else {
                // If no API URL, create default payment
                Payment::create([
                    'invoice_id' => $invoice->id,
                    'montant_payement' => $data['montant'],
                    'banque' => Payment::getRandomBank(),
                    'code_transaction' => Payment::generateTransactionCode(),
                    'date' => now(),
                    'statut' => 'pending',
                ]);
            }

            return $invoice->fresh('payment');
        });
    }

    /**
     * Send invoice to school's API endpoint.
     * Returns payment data from school's response.
     */
    private function sendInvoiceToSchool(School $school, Invoice $invoice): ?array
    {
        try {
            // 1. Send ONLY invoice data (no payment info)
            $payload = [
                'nom_ecole' => $invoice->nom_ecole,
                'date' => $invoice->date->format('Y-m-d'),
                'montant' => (float) $invoice->montant,
                'services' => $invoice->services,
                'reference' => $invoice->invoice_reference,
            ];

            $response = Http::timeout(30)
                ->withHeaders([
                    'X-API-Key' => $school->api_key ?? '',
                    'Accept' => 'application/json',
                ])
                ->post($school->api_url, $payload);

            $responseData = $response->json();

            // Log the API call
            ApiLog::create([
                'invoice_id' => $invoice->id,
                'school_id' => $school->id,
                'request_payload' => $payload,
                'response_payload' => $responseData,
                'status_code' => $response->status(),
                'error_message' => $response->successful() ? null : $response->body(),
            ]);

            // Update invoice status and return payment data from school
            if ($response->successful() && isset($responseData['montant_payement'])) {
                $invoice->update(['statut' => 'received']);
                
                // 2. Return payment data received from school
                return [
                    'montant_payement' => $responseData['montant_payement'],
                    'banque' => $responseData['banque'],
                    'code_transaction' => $responseData['code_transaction'],
                    'date' => $responseData['date'],
                ];
            } else {
                $invoice->update(['statut' => 'failed']);
                return null;
            }

        } catch (\Exception $e) {
            // Log the error
            ApiLog::create([
                'invoice_id' => $invoice->id,
                'school_id' => $school->id,
                'request_payload' => $payload ?? [],
                'response_payload' => null,
                'status_code' => 0,
                'error_message' => $e->getMessage(),
            ]);

            $invoice->update(['statut' => 'failed']);
            return null;
        }
    }
}
