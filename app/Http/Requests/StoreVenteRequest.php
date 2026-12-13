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
        return [
            'boutique_id' => ['required', 'exists:boutiques,id'],
            'user_id' => ['required', 'exists:users,id'],
            'client_id' => ['required', Rule::exists('clients', 'id')->where('boutique_id', $this->input('boutique_id'))],
            'date_vente' => ['required', 'date'],
            'statut' => ['required', 'in:brouillon,en_attente,validee,annulee'],
            'lignes' => ['required', 'array', 'min:1'],
            'lignes.*.produit_id' => ['required', Rule::exists('produits', 'id')->where('boutique_id', $this->input('boutique_id'))],
            'lignes.*.quantite' => ['required', 'numeric', 'min:0.01'],
            'lignes.*.prix_unitaire_ht' => ['required', 'numeric', 'min:0'],
            'lignes.*.remise' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'total_discount' => ['required', 'numeric', 'min:0'],
            'tax_amount' => ['required', 'numeric', 'min:0'],
            'grand_total' => ['required', 'numeric', 'min:0'],
            'paiements' => ['nullable', 'array'],
            'paiements.*.mode_paiement_id' => ['required', Rule::exists('mode_paiements', 'id')->where('boutique_id', $this->input('boutique_id'))],
            'paiements.*.montant' => ['required', 'numeric', 'min:0.01'],
        ];
    }

    protected function prepareForValidation(): void
    {
        // boutique_id et user_id sont fournis par le formulaire (données POST)
        // On ne force pas l'utilisation de auth()->user()->boutique_id
        // Si boutique_id n'est pas dans les données validées, le formulaire imposera un choix
        // On vérifie si boutique_id est déjà dans les données validées (via session ou formulaires multiples)
        if ($this->has('boutique_id')) {
            // boutique_id déjà fourni, on le conserve
        }
        // user_id aussi fourni par le formulaire
        if ($this->has('user_id')) {
            // user_id déjà fourni, on le conserve
        }
    }
}