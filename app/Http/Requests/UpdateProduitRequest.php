<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProduitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $produit = $this->route('produit');

        // Fallback chain: route model -> input -> session -> authenticated user -> first boutique
        $boutiqueId = $produit->boutique_id
            ?? $this->input('boutique_id')
            ?? session('boutique_id')
            ?? $this->user()?->boutique_id;

        // If still null, fall back to first boutique
        if (!$boutiqueId) {
            $boutiqueId = \App\Models\Boutique::value('id');
        }

        return [
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            // CORRECTION : sans cette règle, validated() supprimait "unite"
            // et la base appliquait la valeur par défaut "pcs".
            'unite' => ['required', 'string', 'max:50'],
            'prix_achat' => ['required', 'numeric', 'min:0'],
            'prix_vente' => ['required', 'numeric', 'min:0'],
            'prix_vente_ttc' => ['nullable', 'numeric', 'min:0'],
            'tva_taux' => ['required', 'numeric', 'min:0', 'max:100'],
            'seuil_alerte' => ['nullable', 'integer', 'min:0'],
            'stock_max' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:2048'],
            'actif' => ['boolean'],
            'gerez_stock' => ['boolean'],
            'est_service' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            
            'nom.required' => 'Le nom du produit est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'unite.required' => 'L\'unité est obligatoire.',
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
        ];
    }

    protected function prepareForValidation(): void
    {
       

        $this->merge([
            'actif' => $this->boolean('actif', true),
            'gerez_stock' => $this->boolean('gerez_stock', true),
            'est_service' => $this->boolean('est_service', false),
        ]);
    }
}
