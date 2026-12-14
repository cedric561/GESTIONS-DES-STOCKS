@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Modifier la dépense</h1>
    </div>

    <form id="depense-form" class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 max-w-2xl mx-auto"
        method="POST" action="{{ route('depenses.update', $depense->id) }}">
        @method('PUT')
        @csrf
        <input type="hidden" name="depense_id" value="{{ $depense->id }}">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="categorie_id" class="block text-sm font-medium text-gray-700 mb-1">Catégorie <span class="text-red-500">*</span></label>
                <select id="categorie_id" name="categorie_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                    <option value="">Sélectionner une catégorie</option>
                    @foreach ($categories as $categorie)
                        <option value="{{ $categorie->id }}" {{ old('categorie_id') == $categorie->id ? 'selected' : '' || $depense->categorie_id == $categorie->id ? 'selected' : '' }}>
                            {{ $categorie->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="boutique_id" class="block text-sm font-medium text-gray-700 mb-1">Boutique <span class="text-red-500">*</span></label>
                <select id="boutique_id" name="boutique_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                    <option value="">Sélectionner une boutique</option>
                    @foreach ($caisses as $caisse)
                        <option value="{{ $caisse->boutique_id }}" {{ old('boutique_id') == $caisse->boutique_id ? 'selected' : '' || $depense->boutique_id == $caisse->boutique_id ? 'selected' : '' }}>
                            {{ $caisse->boutique->nom ?? 'Sans boutique' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="date_depense" class="block text-sm font-medium text-gray-700 mb-1">Date <span class="text-red-500">*</span></label>
                <input type="date" id="date_depense" name="date_depense" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required value="{{ old('date_depense', $depense->date_depense ? $depense->date_depense->format('Y-m-d') : '') }}">
            </div>
            <div>
                <label for="mode_paiement_id" class="block text-sm font-medium text-gray-700 mb-1">Mode de paiement</label>
                <select id="mode_paiement_id" name="mode_paiement_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                    <option value="">Sélectionner</option>
                    @foreach ($modePaiements as $mode)
                        <option value="{{ $mode->id }}" {{ old('mode_paiement_id') == $mode->id ? 'selected' : '' || $depense->mode_paiement_id == $mode->id ? 'selected' : '' }}>
                            {{ $mode->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="libelle" class="block text-sm font-medium text-gray-700 mb-1">Libellé <span class="text-red-500">*</span></label>
                <input type="text" id="libelle" name="libelle" placeholder="Ex: Achat fournitures bureau, Facture électricité..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required value="{{ old('libelle', $depense->libelle) }}">
            </div>
            <div>
                <label for="tva" class="block text-sm font-medium text-gray-700 mb-1">TVA %</label>
                <input type="number" id="tva" name="tva" step="0.01" min="0" max="100" value="{{ old('tva', $depense->tva ?? 0) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="observations" class="block text-sm font-medium text-gray-700 mb-1">Observations</label>
                <textarea id="observations" name="observations" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">{{ old('observations', $depense->observations) }}</textarea>
            </div>
        </div>

        <div class="pt-6 border-t border-gray-200 flex justify-end gap-3">
            <a href="{{ route('depenses.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                Annuler
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
@vite('resources/js/pages/depenses-edit.js')
@endpush