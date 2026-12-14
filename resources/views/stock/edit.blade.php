@extends('layouts.app')

@section('title', 'Modifier mouvement de stock')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Modifier mouvement de stock</h1>
            <p class="mt-1 text-sm text-gray-600">Mise à jour d'un mouvement existant</p>
        </div>
        <a href="{{ route('stock.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour
        </a>
    </div>

    {{-- Form --}}
    <form id="mouvement-stock-edit-form" method="POST" action="{{ route('stock.mouvements.index') }}" class="bg-white rounded-lg border border-gray-200 shadow-sm max-w-xl mx-auto">
        @csrf
        @method('PUT')
        <div class="p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Type de mouvement</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                    <select id="type" name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                        <option value="">Sélectionner un type</option>
                        <option value="entrée">Entrée de stock</option>
                        <option value="sortie">Sortie de stock</option>
                        <option value="ajustement">Ajustement</option>
                    </select>
                </div>
                <div>
                    <label for="produit_id" class="block text-sm font-medium text-gray-700 mb-1">Produit <span class="text-red-500">*</span></label>
                    <select id="produit_id" name="produit_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                        <option value="">Sélectionner un produit</option>
                        @foreach($produits as $produit)
                            <option value="{{ $produit->id }}" {{ old('produit_id') == $produit->id ? 'selected' : '' }}>{{ $produit->nom }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <label for="quantite" class="block text-sm font-medium text-gray-700 mb-1">Quantité <span class="text-red-500">*</span></label>
                <input type="number" id="quantite" name="quantite" value="{{ old('quantite') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
            </div>
            <div class="mt-4">
                <label for="date_mouvement" class="block text-sm font-medium text-gray-700 mb-1">Date <span class="text-red-500">*</span></label>
                <input type="date" id="date_mouvement" name="date_mouvement" value="{{ old('date_mouvement') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
            </div>
        </div>

        <div class="p-6 border-t border-gray-200 flex justify-end gap-3">
            <a href="{{ route('stock.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                Annuler
            </a>
            <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                Mettre à jour
            </button>
        </div>
    </form>
</div>
@endsection

