<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'boutique_id' => ['required', 'exists:boutiques,id'],
            'produit_id' => ['required', 'exists:produits,id'],
            'quantite' => ['required', 'numeric', 'min:0'],
            'quantite_reservee' => ['nullable', 'numeric', 'min:0'],
            'prix_moyen_achat' => ['nullable', 'numeric', 'min:0'],
        ];
    }
}