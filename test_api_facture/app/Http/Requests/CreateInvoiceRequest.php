<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateInvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'nom_ecole' => 'required|string|max:255|exists:schools,nom_ecole',
            'date' => 'required|date',
            'montant' => 'required|numeric|min:0',
            'services' => 'required|array|min:1',
            'services.*' => 'required|string',
        ];
    }

    /**
     * Get custom error messages.
     */
    public function messages(): array
    {
        return [
            'nom_ecole.required' => 'Le nom de l\'école est obligatoire.',
            'nom_ecole.exists' => 'Cette école n\'existe pas dans notre système.',
            'date.required' => 'La date est obligatoire.',
            'date.date' => 'La date doit être au format valide.',
            'montant.required' => 'Le montant est obligatoire.',
            'montant.numeric' => 'Le montant doit être un nombre.',
            'montant.min' => 'Le montant doit être supérieur ou égal à 0.',
            'services.required' => 'Les services sont obligatoires.',
            'services.array' => 'Les services doivent être un tableau.',
            'services.min' => 'Au moins un service doit être spécifié.',
        ];
    }
}
