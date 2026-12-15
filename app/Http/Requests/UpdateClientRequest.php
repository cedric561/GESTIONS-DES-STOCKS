<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $clientId = $this->route('client')->id ?? null;

        // Fallback chain: input -> session -> authenticated user -> first active boutique
        $boutiqueId = $this->input('boutique_id')
            ?: session('boutique_id')
            ?: $this->user()?->boutique_id;

        // If still null, fall back to first boutique
        if (!$boutiqueId) {
            $boutiqueId = \App\Models\Boutique::value('id');
        }

        return [
            'nom' => ['required', 'string', 'max:255'],
            'prenom' => ['nullable', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50', Rule::unique('clients', 'code')->where('boutique_id', $boutiqueId)->ignore($clientId)],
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
        $this->merge([
            'code' => $this->input('code') ?? $this->route('client')->code,
            'encours_max' => $this->input('encours_max') ?? $this->route('client')->encours_max,
            'statut' => $this->input('statut', $this->route('client')->statut),
        ]);
    }
}