@extends('layouts.app')

@section('title', 'Modifier la dépense')
@section('page', 'depenses.edit')

@section('content')
<div class="p-6 lg:p-8">

    <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">
            Modifier la dépense
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Modifiez les informations de cette dépense.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="depense-form"
        method="POST"
        action="{{ route('depenses.update', $depense->id) }}"
        class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 max-w-3xl mx-auto">

        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

            

            {{-- Boutique --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Boutique
                </label>

                <input type="text"
                    value="{{ $depense->boutique->nom ?? 'Boutique active' }}"
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-100 text-sm"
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
                    value="{{ old('date_depense', $depense->date_depense?->format('Y-m-d')) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                    required>
            </div>

            {{-- Montant --}}
            <div>
                <label for="montant" class="block text-sm font-medium text-gray-700 mb-1">
                    Montant (FCFA) <span class="text-red-500">*</span>
                </label>

                <input type="number"
                    id="montant"
                    name="montant"
                    value="{{ old('montant', $depense->montant) }}"
                    min="0.01"
                    step="0.01"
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

                    <option value="">Sélectionner un mode</option>

                    <option value="especes"
                        {{ old('mode_paiement', $depense->mode_paiement) == 'especes' ? 'selected' : '' }}>
                        Espèces
                    </option>

                    <option value="mobile_money"
                        {{ old('mode_paiement', $depense->mode_paiement) == 'mobile_money' ? 'selected' : '' }}>
                        Mobile Money
                    </option>

                    <option value="carte_bancaire"
                        {{ old('mode_paiement', $depense->mode_paiement) == 'carte_bancaire' ? 'selected' : '' }}>
                        Carte bancaire
                    </option>

                    <option value="virement"
                        {{ old('mode_paiement', $depense->mode_paiement) == 'virement' ? 'selected' : '' }}>
                        Virement
                    </option>

                    <option value="cheque"
                        {{ old('mode_paiement', $depense->mode_paiement) == 'cheque' ? 'selected' : '' }}>
                        Chèque
                    </option>
                </select>
            </div>

            {{-- Référence --}}
            <div>
                <label for="reference" class="block text-sm font-medium text-gray-700 mb-1">
                    Référence
                </label>

                <input type="text"
                    id="reference"
                    name="reference"
                    value="{{ old('reference', $depense->reference) }}"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

        </div>

        {{-- Libellé --}}
        <div class="mt-5">
            <label for="libelle" class="block text-sm font-medium text-gray-700 mb-1">
                Libellé <span class="text-red-500">*</span>
            </label>

            <textarea id="libelle"
                name="libelle"
                rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                required>{{ old('libelle', $depense->libelle) }}</textarea>
        </div>

        {{-- Notes --}}
        <div class="mt-5">
            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">
                Notes complémentaires
            </label>

            <textarea id="notes"
                name="notes"
                rows="3"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">{{ old('notes', $depense->notes) }}</textarea>
        </div>

        {{-- Boutons --}}
        <div class="pt-6 mt-6 border-t border-gray-200 flex justify-end gap-3">

            <a href="{{ route('depenses.index') }}"
                class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50">
                Annuler
            </a>

            <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">
                Mettre à jour
            </button>

        </div>

    </form>
</div>
@endsection

@push('scripts')
@vite('resources/js/pages/depenses-edit.js')
@endpush
