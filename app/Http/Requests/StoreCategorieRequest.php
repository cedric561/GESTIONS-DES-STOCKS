<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCategorieRequest extends FormRequest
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
            'description' => ['nullable', 'string'],
            'code' => ['nullable', 'string', 'max:50', Rule::unique('categories', 'code')->where('boutique_id', auth()->user()->boutique_id)],
            'actif' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom de la catégorie est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'code.unique' => 'Ce code est déjà utilisé pour une autre catégorie.',
            'code.max' => 'Le code ne doit pas dépasser 50 caractères.',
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