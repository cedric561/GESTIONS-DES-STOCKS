<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMarqueRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $marque = $this->route('marque');
        $boutiqueId = $marque->boutique_id ?? session('boutique_id') ?? $this->user()?->boutique_id;

        return [
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'code' => ['nullable', 'string', 'max:50', Rule::unique('marques', 'code')->where('boutique_id', $boutiqueId)->ignore($marque->id)],
            'actif' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom de la marque est obligatoire.',
            'nom.max' => 'Le nom ne doit pas dépasser 255 caractères.',
            'code.unique' => 'Ce code est déjà utilisé pour une autre marque.',
            'code.max' => 'Le code ne doit pas dépasser 50 caractères.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'actif' => $this->boolean('actif', true),
        ]);
    }
}