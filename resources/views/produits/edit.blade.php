@extends('layouts.app')

@section('title', 'Modifier le produit')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Modifier le produit</h1>
            <p class="mt-1 text-sm text-gray-600">Mettre à jour les informations du produit</p>
        </div>
        <a href="{{ route('produits.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour
        </a>
    </div>

    {{-- Form --}}
    <form id="produit-form" method="POST" action="{{ route('produits.update', $produit->id) }}" class="bg-white rounded-lg border border-gray-200 shadow-sm max-w-3xl mx-auto">
        @csrf
        @method('PUT')
        <div class="p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Informations principales</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="nom" class="block text-sm font-medium text-gray-700 mb-1">Nom <span class="text-red-500">*</span></label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom', $produit->nom) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm @error('nom') border-red-500 @enderror" required>
                    @error('nom')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="code" class="block text-sm font-medium text-gray-700 mb-1">Code <span class="text-red-500">*</span></label>
                    <input type="text" id="code" name="code" value="{{ old('code', $produit->code) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm @error('code') border-red-500 @enderror" required>
                    @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="reference" class="block text-sm font-medium text-gray-700 mb-1">Référence</label>
                    <input type="text" id="reference" name="reference" value="{{ old('reference', $produit->reference) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm @error('reference') border-red-500 @enderror">
                    @error('reference')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="code_barre" class="block text-sm font-medium text-gray-700 mb-1">Code barre</label>
                    <input type="text" id="code_barre" name="code_barre" value="{{ old('code_barre', $produit->code_barre) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm @error('code_barre') border-red-500 @enderror">
                    @error('code_barre')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="categorie_id" class="block text-sm font-medium text-gray-700 mb-1">Catégorie <span class="text-red-500">*</span></label>
                    <select id="categorie_id" name="categorie_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm @error('categorie_id') border-red-500 @enderror" required>
                        <option value="">Sélectionner</option>
                        @foreach($categories as $categorie)
                            <option value="{{ $categorie->id }}" {{ (old('categorie_id', $produit->categorie_id) == $categorie->id) ? 'selected' : '' }}>{{ $categorie->nom }}</option>
                        @endforeach
                    </select>
                    @error('categorie_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="marque_id" class="block text-sm font-medium text-gray-700 mb-1">Marque</label>
                    <select id="marque_id" name="marque_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm @error('marque_id') border-red-500 @enderror">
                        <option value="">Sélectionner</option>
                        @foreach($marques as $marque)
                            <option value="{{ $marque->id }}" {{ (old('marque_id', $produit->marque_id) == $marque->id) ? 'selected' : '' }}>{{ $marque->nom }}</option>
                        @endforeach
                    </select>
                    @error('marque_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="unite_id" class="block text-sm font-medium text-gray-700 mb-1">Unité <span class="text-red-500">*</span></label>
                    <select id="unite_id" name="unite_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm @error('unite_id') border-red-500 @enderror" required>
                        <option value="">Sélectionner</option>
                        @foreach($unites as $unite)
                            <option value="{{ $unite->id }}" {{ (old('unite_id', $produit->unite) == $unite->symbole) ? 'selected' : '' }}>{{ $unite->nom }} ({{ $unite->symbole }})</option>
                        @endforeach
                    </select>
                    @error('unite_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="p-6 border-t border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Description et image</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea id="description" name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm @error('description') border-red-500 @enderror">{{ old('description', $produit->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-1">Image</label>
                    <input type="file" id="image" name="image" accept="image/*" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm @error('image') border-red-500 @enderror">
                    @error('image')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="p-6 border-t border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Prix et stocks</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label for="prix_achat" class="block text-sm font-medium text-gray-700 mb-1">Prix d'achat (FCFA)</label>
                    <input type="number" id="prix_achat" name="prix_achat" step="1" min="0" value="{{ old('prix_achat', $produit->prix_achat) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm @error('prix_achat') border-red-500 @enderror">
                    @error('prix_achat')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="prix_vente" class="block text-sm font-medium text-gray-700 mb-1">Prix de vente (FCFA) <span class="text-red-500">*</span></label>
                    <input type="number" id="prix_vente" name="prix_vente" step="1" min="1" value="{{ old('prix_vente', $produit->prix_vente) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm @error('prix_vente') border-red-500 @enderror" required>
                    @error('prix_vente')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="stock_actuel" class="block text-sm font-medium text-gray-700 mb-1">Stock actuel</label>
                    <input type="number" id="stock_actuel" name="stock_actuel" step="1" min="0" value="{{ old('stock_actuel', $produit->stock_disponible) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm @error('stock_actuel') border-red-500 @enderror" readonly>
                    @error('stock_actuel')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="seuil_alerte" class="block text-sm font-medium text-gray-700 mb-1">Seuil d'alerte</label>
                    <input type="number" id="seuil_alerte" name="seuil_alerte" step="1" min="0" value="{{ old('seuil_alerte', $produit->seuil_alerte) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm @error('seuil_alerte') border-red-500 @enderror">
                    @error('seuil_alerte')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>

        <div class="p-6 border-t border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Options</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="flex items-center">
                    <input type="checkbox" id="gerer_stock" name="gerer_stock" value="1" {{ old('gerer_stock', $produit->gerer_stock) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <label for="gerer_stock" class="ml-2 text-sm text-gray-700">Gérer le stock</label>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" id="est_service" name="est_service" value="1" {{ old('est_service', $produit->est_service) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <label for="est_service" class="ml-2 text-sm text-gray-700">Est un service</label>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" id="actif" name="actif" value="1" {{ old('actif', $produit->actif) ? 'checked' : '' }} class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <label for="actif" class="ml-2 text-sm text-gray-700">Actif</label>
                </div>
            </div>
        </div>

        <div class="p-6 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
            <a href="{{ route('produits.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                Annuler
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                Enregistrer les modifications
            </button>
        </div>
    </form>
</div>
@endsection

