<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProduitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }



    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du produit est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',

            'unite.required' => 'L’unité de mesure est obligatoire.',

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

   public function rules(): array
{
    // dd(
    //     $this->input('boutique_id'),
    //     \App\Models\Boutique::where('id', $this->input('boutique_id'))
    //         ->where('statut', 'actif')
    //         ->exists()
    // );
    return [
        'boutique_id' => [
            'required',
            'integer',
            \Illuminate\Validation\Rule::exists('boutiques', 'id')
                ->where('statut', 'actif'),
        ],
        'nom' => ['required', 'string', 'max:255'],
        'reference' => ['nullable', 'string', 'max:100'],
        'description' => ['nullable', 'string'],
        'unite' => ['required', 'string', 'max:50'],
        'prix_achat' => ['required', 'numeric', 'min:0'],
        'prix_vente' => ['required', 'numeric', 'min:0'],
        'prix_vente_ttc' => ['nullable', 'numeric', 'min:0'],
        'tva_taux' => ['required', 'numeric', 'min:0', 'max:100'],
        'seuil_alerte' => ['required', 'integer', 'min:0'],
        'stock_disponible' => ['required', 'integer', 'min:0'],
        'stock_max' => ['nullable', 'integer', 'min:0'],
        'image' => ['nullable', 'image', 'max:2048'],
        'actif' => ['boolean'],
        'gerez_stock' => ['boolean'],
        'est_service' => ['boolean'],
    ];
}

protected function prepareForValidation(): void
{
    

    $tva = $this->input('tva_taux') ?? 18;
    $prixVente = (float) ($this->input('prix_vente') ?? 0);

    $this->merge([
        
        'tva_taux' => $tva,
        'prix_achat' => $this->input('prix_achat') ?? 0,
        'seuil_alerte' => $this->input('seuil_alerte') ?? 5,
        'stock_disponible' => $this->input('stock_disponible') ?? 0,
        'prix_vente_ttc' => round($prixVente * (1 + ((float) $tva) / 100), 2),
        // sans valeur par défaut : décoché = false
        'actif' => $this->boolean('actif'),
        'gerez_stock' => $this->boolean('gerez_stock'),
        'est_service' => $this->boolean('est_service'),
    ]);
}
}
