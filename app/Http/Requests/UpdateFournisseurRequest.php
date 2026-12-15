<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFournisseurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $fournisseur = $this->route('fournisseur');

        // Fallback chain: route model -> input -> session -> authenticated user -> first boutique
        $boutiqueId = $fournisseur->boutique_id
            ?? $this->input('boutique_id')
            ?? session('boutique_id')
            ?? $this->user()?->boutique_id;

        return [
            'nom' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50', Rule::unique('fournisseurs', 'code')->where('boutique_id', $boutiqueId)->ignore($fournisseur->id)],
            'adresse' => ['nullable', 'string'],
            'ville' => ['nullable', 'string', 'max:100'],
            'code_postal' => ['nullable', 'string', 'max:20'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'telefa' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'contact_nom' => ['nullable', 'string', 'max:100'],
            'rc_numero' => ['nullable', 'string', 'max:50'],
            'nif_numero' => ['nullable', 'string', 'max:50'],
            'rib' => ['nullable', 'string', 'max:50'],
            'banque' => ['nullable', 'string', 'max:100'],
            'encours_max' => ['nullable', 'numeric', 'min:0'],
            'statut' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du fournisseur est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'code.unique' => 'Ce code est déjà utilisé pour un autre fournisseur.',
            'code.max' => 'Le code ne doit pas dépasser 50 caractères.',
            'telephone.max' => 'Le numéro de téléphone ne doit pas dépasser 20 caractères.',
            'email.email' => 'L\'adresse email doit être valide.',
            'email.max' => 'L\'adresse email ne doit pas dépasser 255 caractères.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => $this->input('code') ?? $this->route('fournisseur')->code,
            'encours_max' => $this->input('encours_max') ?? $this->route('fournisseur')->encours_max,
            'statut' => $this->input('statut', $this->route('fournisseur')->statut),
        ]);
    }
}