<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateVenteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $venteId = $this->route('vente')?->id ?? $this->route('id');

        return [
            'client_id' => ['required', 'exists:clients,id,boutique_id,' . auth()->user()->boutique_id],
            'date_vente' => ['required', 'date'],
            'statut' => ['required', 'in:brouillon,en_attente,validee,annulee'],
            'lignes' => ['required', 'array', 'min:1'],
            'lignes.*.produit_id' => ['required', 'exists:produits,id,boutique_id,' . auth()->user()->boutique_id],
            'lignes.*.quantite' => ['required', 'numeric', 'min:0.01'],
            'lignes.*.prix_unitaire' => ['required', 'numeric', 'min:0'],
            'lignes.*.remise' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'total_discount' => ['required', 'numeric', 'min:0'],
            'tax_amount' => ['required', 'numeric', 'min:0'],
            'grand_total' => ['required', 'numeric', 'min:0'],
            'paiements' => ['nullable', 'array'],
            'paiements.*.mode_paiement_id' => ['required', 'exists:mode_paiements,id,boutique_id,' . auth()->user()->boutique_id],
            'paiements.*.montant' => ['required', 'numeric', 'min:0.01'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'boutique_id' => auth()->user()->boutique_id,
        ]);
    }
}