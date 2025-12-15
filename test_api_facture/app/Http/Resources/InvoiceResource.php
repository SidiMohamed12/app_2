<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InvoiceResource extends JsonResource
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
            'invoice_reference' => $this->invoice_reference,
            'nom_ecole' => $this->nom_ecole,
            'date' => $this->date->format('Y-m-d'),
            'montant' => (float) $this->montant,
            'services' => $this->services,
            'status' => $this->status,
            'sent_at' => $this->sent_at?->toIso8601String(),
            'school' => [
                'id' => $this->school->id,
                'nom_ecole' => $this->school->nom_ecole,
                'contact_email' => $this->school->contact_email,
            ],
            'payment' => new PaymentResource($this->whenLoaded('payment')),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
