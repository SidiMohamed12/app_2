<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateInvoiceRequest;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Models\School;
use App\Services\InvoiceService;
use Illuminate\Http\JsonResponse;

class InvoiceController extends Controller
{
    public function __construct(
        private InvoiceService $invoiceService
    ) {}

    /**
     * Create and send an invoice to a school.
     */
    public function store(CreateInvoiceRequest $request): JsonResponse
    {
        try {
            $school = School::where('nom_ecole', $request->nom_ecole)
                ->where('is_active', true)
                ->firstOrFail();

            $invoice = $this->invoiceService->createAndSendInvoice($school, $request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Facture créée et envoyée avec succès.',
                'data' => new InvoiceResource($invoice->load('payment')),
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création de la facture.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get all invoices.
     */
    public function index(): JsonResponse
    {
        $invoices = Invoice::with(['school', 'payment'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => InvoiceResource::collection($invoices),
            'meta' => [
                'current_page' => $invoices->currentPage(),
                'total' => $invoices->total(),
                'per_page' => $invoices->perPage(),
            ],
        ]);
    }

    /**
     * Get a specific invoice.
     */
    public function show(Invoice $invoice): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => new InvoiceResource($invoice->load(['school', 'payment'])),
        ]);
    }

    /**
     * Get invoices for a specific school.
     */
    public function bySchool(School $school): JsonResponse
    {
        $invoices = $school->invoices()
            ->with('payment')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return response()->json([
            'success' => true,
            'data' => InvoiceResource::collection($invoices),
            'meta' => [
                'current_page' => $invoices->currentPage(),
                'total' => $invoices->total(),
                'per_page' => $invoices->perPage(),
            ],
        ]);
    }
}
