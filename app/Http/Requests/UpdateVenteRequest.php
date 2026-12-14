<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateVenteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Fallback chain: input -> session -> authenticated user -> first active boutique
        $boutiqueId = $this->input('boutique_id')
            ?: session('boutique_id')
            ?: $this->user()?->boutique_id;

        // If still null, fall back to first boutique
        if (!$boutiqueId) {
            $boutiqueId = \App\Models\Boutique::value('id');
        }

        return [
            'client_id' => ['required', Rule::exists('clients', 'id')->where('boutique_id', $boutiqueId)],
            'date_vente' => ['required', 'date'],
            // La validation et l'annulation passent par leurs propres routes (stock).
            'statut' => ['required', 'in:brouillon,en_attente'],
            'lignes' => ['required', 'array', 'min:1'],
            'lignes.*.produit_id' => ['required', Rule::exists('produits', 'id')->where('boutique_id', $boutiqueId)],
            'lignes.*.quantite' => ['required', 'numeric', 'min:0.01'],
            'lignes.*.prix_unitaire_ht' => ['required', 'numeric', 'min:0'],
            'lignes.*.remise' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'total_discount' => ['required', 'numeric', 'min:0'],
            'tax_amount' => ['required', 'numeric', 'min:0'],
            'grand_total' => ['required', 'numeric', 'min:0'],
            'paiements' => ['nullable', 'array'],
            'paiements.*.mode_paiement_id' => ['required', Rule::exists('modes_paiement', 'id')->where('boutique_id', $boutiqueId)],
            'paiements.*.montant' => ['required', 'numeric', 'min:0.01'],
        ];
    }

    protected function prepareForValidation(): void
    {
        // La vente reste dans sa boutique d'origine.
        $this->merge([
            'boutique_id' => $this->route('vente')->boutique_id,
        ]);
    }
}
