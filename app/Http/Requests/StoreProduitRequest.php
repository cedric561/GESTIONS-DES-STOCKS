<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProduitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Get boutique_id from session or authenticated user (same as prepareForValidation)
        $boutiqueId = $this->input('boutique_id')
            ?: session('boutique_id')
            ?: $this->user()?->boutique_id;

        // If still null, fall back to first boutique
        if (!$boutiqueId) {
            $boutiqueId = \App\Models\Boutique::value('id');
        }

        return [
            'boutique_id' => ['required', 'exists:boutiques,id'],
            'categorie_id' => ['nullable', Rule::exists('categories', 'id')->where('boutique_id', $boutiqueId)],
            'marque_id' => ['nullable', Rule::exists('marques', 'id')->where('boutique_id', $boutiqueId)],
            'code' => ['required', 'string', 'max:50', Rule::unique('produits', 'code')],
            'nom' => ['required', 'string', 'max:255'],
            'reference' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'unite_id' => ['required', Rule::exists('unites', 'id')->where('boutique_id', $boutiqueId)],
            // CORRECTION : sans cette règle, validated() supprimait "unite"
            // et la base appliquait la valeur par défaut "pcs".
            'unite' => ['required', 'string', 'max:50'],
            'prix_achat' => ['required', 'numeric', 'min:0'],
            'prix_vente' => ['required', 'numeric', 'min:0'],
            'prix_vente_ttc' => ['nullable', 'numeric', 'min:0'],
            'tva_taux' => ['required', 'numeric', 'min:0', 'max:100'],
            'seuil_alerte' => ['nullable', 'integer', 'min:0'],
            'stock_max' => ['nullable', 'integer', 'min:0'],
            'code_barre' => ['nullable', 'string', 'max:100', Rule::unique('produits', 'code_barre')],
            'image' => ['nullable', 'image', 'max:2048'],
            'actif' => ['boolean'],
            'gerez_stock' => ['boolean'],
            'est_service' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.required' => 'Le code du produit est obligatoire.',
            'code.max' => 'Le code ne doit pas dépasser 50 caractères.',
            'code.unique' => 'Ce code est déjà utilisé pour un autre produit.',
            'nom.required' => 'Le nom du produit est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'categorie_id.exists' => 'La catégorie sélectionnée n\'existe pas.',
            'marque_id.exists' => 'La marque sélectionnée n\'existe pas.',
            'unite_id.required' => 'L\'unité est obligatoire.',
            'unite_id.exists' => 'L\'unité sélectionnée n\'existe pas ou n\'est pas active.',
            'unite.required' => 'L\'unité est obligatoire.',
            'prix_achat.required' => 'Le prix d\'achat est obligatoire.',
            'prix_achat.numeric' => 'Le prix d\'achat doit être un nombre.',
            'prix_achat.min' => 'Le prix d\'achat ne peut pas être négatif.',
            'prix_vente.required' => 'Le prix de vente est obligatoire.',
            'prix_vente.numeric' => 'Le prix de vente doit être un nombre.',
            'prix_vente.min' => 'Le prix de vente ne peut pas être négatif.',
            'tva_taux.required' => 'Le taux de TVA est obligatoire.',
            'tva_taux.numeric' => 'Le taux de TVA doit être un nombre.',
            'tva_taux.min' => 'Le taux de TVA ne peut pas être négatif.',
            'tva_taux.max' => 'Le taux de TVA ne peut pas dépasser 100%.',
            'code_barre.unique' => 'Ce code-barres est déjà utilisé.',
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

        // Récupère le symbole de l'unité à partir de unite_id
        $uniteSymbole = null;
        if ($this->filled('unite_id')) {
            $unite = \App\Models\Unite::find($this->input('unite_id'));
            if ($unite) {
                $uniteSymbole = strtoupper($unite->symbole);
            }
        }

        $this->merge([
            'boutique_id' => $boutiqueId,
            'unite' => $uniteSymbole,
            'actif' => $this->boolean('actif', true),
            'gerez_stock' => $this->boolean('gerez_stock', true),
            'est_service' => $this->boolean('est_service', false),
        ]);
    }
}
