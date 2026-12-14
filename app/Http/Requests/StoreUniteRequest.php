<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUniteRequest extends FormRequest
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
            'symbole' => ['required', 'string', 'max:20', Rule::unique('unites', 'symbole')->where('boutique_id', $boutiqueId)],
            'description' => ['nullable', 'string'],
            'actif' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom de l\'unité est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'symbole.required' => 'Le symbole est obligatoire.',
            'symbole.max' => 'Le symbole ne doit pas dépasser 20 caractères.',
            'symbole.unique' => 'Ce symbole est déjà utilisé pour une autre unité.',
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
            'actif' => $this->boolean('actif', true),
        ]);
    }
}