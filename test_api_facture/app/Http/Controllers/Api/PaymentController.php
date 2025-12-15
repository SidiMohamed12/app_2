<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePaymentStatusRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
{
    public function __construct(
        private PaymentService $paymentService
    ) {}

    /**
     * Confirm a payment.
     */
    public function confirm(Payment $payment, UpdatePaymentStatusRequest $request): JsonResponse
    {
        try {
            if ($payment->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce paiement a déjà été traité.',
                ], 400);
            }

            $payment = $this->paymentService->confirmPayment($payment);

            return response()->json([
                'success' => true,
                'message' => 'Paiement confirmé et notification envoyée à l\'école.',
                'data' => new PaymentResource($payment->load('invoice')),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la confirmation du paiement.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Refuse a payment.
     */
    public function refuse(Payment $payment, UpdatePaymentStatusRequest $request): JsonResponse
    {
        try {
            if ($payment->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Ce paiement a déjà été traité.',
                ], 400);
            }

            $payment = $this->paymentService->refusePayment(
                $payment,
                $request->validated('refusal_reason')
            );

            return response()->json([
                'success' => true,
                'message' => 'Paiement refusé et notification envoyée à l\'école.',
                'data' => new PaymentResource($payment->load('invoice')),
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du refus du paiement.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get payment by transaction code.
     */
    public function getByTransactionCode(string $code): JsonResponse
    {
        $payment = Payment::where('code_transaction', $code)
            ->with(['invoice.school'])
            ->first();

        if (!$payment) {
            return response()->json([
                'success' => false,
                'message' => 'Paiement non trouvé.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => new PaymentResource($payment),
        ]);
    }

    /**
     * Get all payments.
     */
    public function index(): JsonResponse
    {
        $payments = Payment::with(['invoice.school'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => PaymentResource::collection($payments),
            'meta' => [
                'current_page' => $payments->currentPage(),
                'total' => $payments->total(),
                'per_page' => $payments->perPage(),
            ],
        ]);
    }

    /**
     * Receive payment from school.
     * This endpoint receives payment info sent by the school after receiving an invoice.
     */
    public function receivePayment(\Illuminate\Http\Request $request): JsonResponse
    {
        \Log::info('📨 Paiement reçu depuis école', $request->all());

        try {
            $validated = $request->validate([
                'montant_payement' => 'required|numeric',
                'banque' => 'required|string|in:bankily,sedad,masrivi',
                'code_transaction' => 'required|string',
                'date' => 'required',
                'reference' => 'required|string', // Invoice reference
            ]);

            // Find the invoice by reference
            $invoice = \App\Models\Invoice::where('invoice_reference', $validated['reference'])
                ->first();

            if (!$invoice) {
                \Log::warning('❌ Facture non trouvée', ['reference' => $validated['reference']]);
                return response()->json([
                    'success' => false,
                    'message' => 'Facture non trouvée avec la référence: ' . $validated['reference'],
                ], 404);
            }

            // Check if payment already exists
            $existingPayment = Payment::where('code_transaction', $validated['code_transaction'])->first();
            
            if ($existingPayment) {
                \Log::info('⚠️ Paiement déjà existant', ['code_transaction' => $validated['code_transaction']]);
                return response()->json([
                    'success' => true,
                    'message' => 'Paiement déjà enregistré',
                    'payment_id' => $existingPayment->id,
                ], 200);
            }

            // Create the payment
            $payment = Payment::create([
                'invoice_id' => $invoice->id,
                'montant_payement' => $validated['montant_payement'],
                'banque' => $validated['banque'],
                'code_transaction' => $validated['code_transaction'],
                'date' => $validated['date'],
                'status' => 'pending',
            ]);

            // Update invoice status
            $invoice->update(['status' => 'received']);

            \Log::info('✅ Paiement créé avec succès', [
                'payment_id' => $payment->id,
                'code_transaction' => $payment->code_transaction,
                'invoice_reference' => $invoice->invoice_reference,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Paiement reçu et enregistré avec succès',
                'payment_id' => $payment->id,
                'code_transaction' => $payment->code_transaction,
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('❌ Erreur validation paiement', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Données de paiement invalides',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            \Log::error('❌ Erreur réception paiement', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'enregistrement du paiement',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
