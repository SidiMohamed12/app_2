<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'montant_payement' => (float) $this->montant_payement,
            'banque' => $this->banque,
            'code_transaction' => $this->code_transaction,
            'status' => $this->status,
            'date' => $this->date->toIso8601String(),
            'confirmed_at' => $this->confirmed_at?->toIso8601String(),
            'refused_at' => $this->refused_at?->toIso8601String(),
            'refusal_reason' => $this->refusal_reason,
            'invoice' => new InvoiceResource($this->whenLoaded('invoice')),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
