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
        return [
            'boutique_id' => ['required', 'integer', 'exists:boutiques,id'],
            'nom' => ['required', 'string', 'max:255'],
            'symbole' => ['required', 'string', 'max:20', Rule::unique('unites', 'symbole')->where('boutique_id', auth()->user()->boutique_id)],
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
        $this->merge([
            'boutique_id' => auth()->user()->boutique_id,
            'actif' => $this->boolean('actif', true),
        ]);
    }
}