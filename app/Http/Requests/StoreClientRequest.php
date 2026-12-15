<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'boutique_id' => ['required', 'integer', 'exists:boutiques,id'],
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['nullable', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50', Rule::unique('clients', 'code')],
            'adresse' => ['nullable', 'string'],
            'ville' => ['nullable', 'string', 'max:100'],
            'code_postal' => ['nullable', 'string', 'max:20'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'type' => ['nullable', 'string'],
            'rc_numero' => ['nullable', 'string', 'max:50'],
            'nif_numero' => ['nullable', 'string', 'max:50'],
            'encours_max' => ['nullable', 'numeric', 'min:0'],
            'statut' => ['nullable', 'string'],
            'boutique_preferee_id' => ['nullable', 'integer', 'exists:boutiques,id'],
            'plafond_credit' => ['nullable', 'numeric', 'min:0'],
            'delai_paiement' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du client est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'code.unique' => 'Ce code est déjà utilisé pour un autre client.',
            'code.max' => 'Le code ne doit pas dépasser 50 caractères.',
            'telephone.max' => 'Le numéro de téléphone ne doit pas dépasser 20 caractères.',
            'email.email' => 'L\'adresse email doit être valide.',
            'email.max' => 'L\'adresse email ne doit pas dépasser 255 caractères.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Fallback chain: input -> session -> authenticated user -> first boutique
        $boutiqueId = $this->input('boutique_id')
            ?: session('boutique_id')
            ?: $this->user()?->boutique_id;

        // If still null, fall back to first boutique (using 'statut' if 'actif' doesn't exist)
        if (!$boutiqueId) {
            $boutiqueId = \App\Models\Boutique::value('id');
        }

        $this->merge([
            'boutique_id' => $boutiqueId,
            'code' => $this->input('code') ?? 'CLI-'.str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT),
            'encours_max' => $this->input('encours_max') ?? 0,
            'statut' => $this->input('statut', 'actif'),
        ]);
    }
}
