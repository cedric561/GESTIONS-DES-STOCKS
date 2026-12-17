<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreVenteRequest extends FormRequest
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
            'boutique_id' => ['required', 'exists:boutiques,id'],
            'client_nom' => ['nullable', 'string', 'max:255'], // On valide le nom du client à la place de l'ID
            'client_telephone' => ['nullable', 'string', 'max:50'],
            'date_vente' => ['required', 'date'],
            'lignes' => ['required', 'array', 'min:1'],
            'user_id' => ['required', 'exists:users,id'],
            'client_id' => ['required', Rule::exists('clients', 'id')->where('boutique_id', $boutiqueId)],
            'statut' => ['required', 'in:brouillon,en_attente,validee,annulee'],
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
        // Fallback chain: input -> session -> authenticated user -> first boutique
        $boutiqueId = $this->input('boutique_id')
            ?: session('boutique_id')
            ?: $this->user()?->boutique_id;

        // If still null, fall back to first boutique
        if (!$boutiqueId) {
            $boutiqueId = \App\Models\Boutique::value('id');
        }

        $mergeData = [
            'boutique_id' => $boutiqueId,
        ];

        if (!$this->has('user_id') && auth()->check()) {
            $mergeData['user_id'] = auth()->id();
        }

        $this->merge($mergeData);
    }
}