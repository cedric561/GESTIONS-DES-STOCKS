@extends('layouts.app')

@section('title', 'Nouvelle dépense')
@section('page', 'depenses.create')

@section('content')
<div class="p-6 lg:p-8">

    {{-- En-tête --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Nouvelle dépense</h1>
            <p class="mt-1 text-sm text-gray-600">
                Enregistrer une sortie d'argent de votre boutique.
            </p>
        </div>

        <a href="{{ route('depenses.index') }}"
           class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
            Retour
        </a>
    </div>

    {{-- Messages d'erreur --}}
    @if ($errors->any())
        <div class="max-w-3xl mx-auto mb-4 rounded-lg border border-red-200 bg-red-50 p-4">
            <ul class="list-disc pl-5 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulaire --}}
    <form id="depense-form"
          class="bg-white rounded-lg border border-gray-200 shadow-sm max-w-3xl mx-auto"
          method="POST"
          action="{{ route('depenses.store') }}">
        @csrf

        <div class="p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                Informations de la dépense
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                {{-- Boutique active --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Boutique
                    </label>

                    <input type="text"
                           value="{{ $boutique->nom }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 text-sm"
                           disabled>
                </div>

                {{-- Date --}}
                <div>
                    <label for="date_depense" class="block text-sm font-medium text-gray-700 mb-1">
                        Date <span class="text-red-500">*</span>
                    </label>

                    <input type="date"
                           id="date_depense"
                           name="date_depense"
                           value="{{ old('date_depense', now()->format('Y-m-d')) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                           required>
                </div>

                {{-- Mode de paiement --}}
                <div>
                    <label for="mode_paiement" class="block text-sm font-medium text-gray-700 mb-1">
                        Mode de paiement <span class="text-red-500">*</span>
                    </label>

                    <select id="mode_paiement"
                            name="mode_paiement"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                            required>
                        <option value="">Sélectionner</option>
                        <option value="especes" {{ old('mode_paiement') == 'especes' ? 'selected' : '' }}>Espèces</option>
                        <option value="mobile_money" {{ old('mode_paiement') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                        <option value="carte_bancaire" {{ old('mode_paiement') == 'carte_bancaire' ? 'selected' : '' }}>Carte bancaire</option>
                        <option value="virement" {{ old('mode_paiement') == 'virement' ? 'selected' : '' }}>Virement bancaire</option>
                        <option value="cheque" {{ old('mode_paiement') == 'cheque' ? 'selected' : '' }}>Chèque</option>
                    </select>
                </div>

                {{-- Libellé --}}
                <div class="sm:col-span-2">
                    <label for="libelle" class="block text-sm font-medium text-gray-700 mb-1">
                        Libellé de la dépense <span class="text-red-500">*</span>
                    </label>

                    <textarea id="libelle"
                              name="libelle"
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                              placeholder="Exemple : Achat de fournitures, paiement du transport, réparation..."
                              required>{{ old('libelle') }}</textarea>
                </div>

                {{-- Montant --}}
                <div>
                    <label for="montant" class="block text-sm font-medium text-gray-700 mb-1">
                        Montant (FCFA) <span class="text-red-500">*</span>
                    </label>

                    <input type="number"
                           id="montant"
                           name="montant"
                           value="{{ old('montant') }}"
                           step="1"
                           min="1"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                           placeholder="Exemple : 15000"
                           required>
                </div>

                {{-- Référence --}}
                <div>
                    <label for="reference" class="block text-sm font-medium text-gray-700 mb-1">
                        Référence
                    </label>

                    <input type="text"
                           id="reference"
                           name="reference"
                           value="{{ old('reference') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                           placeholder="Référence du paiement">
                </div>

                {{-- Notes --}}
                <div class="sm:col-span-2">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">
                        Notes complémentaires
                    </label>

                    <textarea id="notes"
                              name="notes"
                              rows="2"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                              placeholder="Informations complémentaires...">{{ old('notes') }}</textarea>
                </div>

            </div>
        </div>

        {{-- Boutons --}}
        <div class="p-6 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
            <a href="{{ route('depenses.index') }}"
               class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50">
                Annuler
            </a>

            <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                Enregistrer la dépense
            </button>
        </div>
    </form>
</div>
@endsection