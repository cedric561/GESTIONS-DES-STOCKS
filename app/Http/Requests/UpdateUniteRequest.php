<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUniteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $uniteId = $this->route('unite')->id ?? null;

        return [
            'nom' => ['required', 'string', 'max:255'],
            'symbole' => ['required', 'string', 'max:20', Rule::unique('unites', 'symbole')->where('boutique_id', auth()->user()->boutique_id)->ignore($uniteId)],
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
            'actif' => $this->boolean('actif', true),
        ]);
    }
}