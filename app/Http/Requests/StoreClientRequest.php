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

            'boutique_id' => [
                'required',
                'integer',
                'exists:boutiques,id'
            ],

            'nom' => [
                'required',
                'string',
                'max:255'
            ],

            'prenom' => [
                'nullable',
                'string',
                'max:255'
            ],

           

            'adresse' => [
                'nullable',
                'string'
            ],

            'ville' => [
                'nullable',
                'string',
                'max:100'
            ],

            'telephone' => [
                'required',
                'string',
                'max:20'
            ],

            'email' => [
                'nullable',
                'email',
                'max:255'
            ],

            'type' => [
                'nullable',
                'string'
            ],

            'rc_numero' => [
                'nullable',
                'string',
                'max:50'
            ],

            'nif_numero' => [
                'nullable',
                'string',
                'max:50'
            ],

            'encours_max' => [
                'nullable',
                'numeric',
                'min:0'
            ],

            'statut' => [
                'nullable',
                Rule::in(['actif', 'inactif', 'bloque'])
            ],

            'boutique_preferee_id' => [
                'nullable',
                'integer',
                'exists:boutiques,id'
            ],

            'plafond_credit' => [
                'nullable',
                'numeric',
                'min:0'
            ],

            'delai_paiement' => [
                'nullable',
                'integer',
                'min:0'
            ],

        ];
    }

    public function messages(): array
    {
        return [
            'nom.required' => 'Le nom du client est obligatoire.',
            'telephone.required' => 'Le numéro de téléphone est obligatoire.',
            'email.email' => 'L’adresse email doit être valide.',
            'boutique_id.required' => 'Aucune boutique active sélectionnée.',
            'boutique_id.exists' => 'La boutique sélectionnée est introuvable.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $boutiqueId = session('boutique_id')
            ?: $this->user()?->boutique_id;

        if (!$boutiqueId) {
            $boutiqueId = \App\Models\Boutique::where('statut', 'actif')
                ->value('id');
        }

        $this->merge([

            'boutique_id' => $boutiqueId,

          

            'encours_max' => $this->input('encours_max', 0),

            'statut' => $this->input('statut', 'actif'),

        ]);
    }
}