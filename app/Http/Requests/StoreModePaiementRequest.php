<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreModePaiementRequest extends FormRequest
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
            'boutique_id' => ['required', 'integer', 'exists:boutiques,id'],
            'nom' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50', Rule::unique('modes_paiement', 'code')->where('boutique_id', $boutiqueId)],
            'type' => ['nullable', 'string', 'in:especes,carte,cheque,virement,mobile,autre'],
            'frais_taux' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'description' => ['nullable', 'string'],
            'actif' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du mode de paiement est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'code.required' => 'Le code est obligatoire.',
            'code.max' => 'Le code ne doit pas dépasser 50 caractères.',
            'code.unique' => 'Ce code est déjà utilisé pour un autre mode de paiement.',
            'type.required' => 'Le type est obligatoire.',
            'type.in' => 'Le type doit être : espèces, carte, chèque, virement, mobile ou autre.',
            'frais_taux.numeric' => 'Le taux de frais doit être un nombre.',
            'frais_taux.min' => 'Le taux de frais ne peut pas être négatif.',
            'frais_taux.max' => 'Le taux de frais ne peut pas dépasser 100%.',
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

        $this->merge([
            'boutique_id' => $boutiqueId,
            'code' => $this->input('code') ?? 'MP-'.str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT),
            'type' => $this->input('type') ?? 'especes',
            'actif' => $this->boolean('actif', true),
        ]);
    }
}