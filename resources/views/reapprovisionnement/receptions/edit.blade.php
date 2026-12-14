@extends('layouts.app')

@section('title', 'Modifier réception #{{ $reception->numero }}')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Modifier réception #{{ $reception->numero }}</h1>
            <p class="mt-1 text-sm text-gray-600">Modifier les informations de la réception</p>
        </div>
        <a href="{{ route('reapprovisionnement.receptions.show', $reception) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour
        </a>
    </div>

    {{-- Form --}}
    <form id="reception-form" class="bg-white rounded-lg border border-gray-200 shadow-sm" method="POST" action="{{ route('reapprovisionnement.receptions.update', $reception) }}">
        @csrf
        @method('PUT')
        {{-- Header Info --}}
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Informations générales</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label for="bon_commande_id" class="block text-sm font-medium text-gray-700 mb-1">Bon de commande <span class="text-red-500">*</span></label>
                    <select id="bon_commande_id" name="bon_commande_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                        <option value="">Sélectionner un bon de commande</option>
                        @foreach($bonsCommande as $bc)
                            <option value="{{ $bc->id }}" {{ $reception->bon_commande_id == $bc->id ? 'selected' : '' }} data-fournisseur="{{ $bc->fournisseur_id }}" data-boutique="{{ $bc->boutique_id }}">{{ $bc->numero }} - {{ $bc->fournisseur->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="date_reception" class="block text-sm font-medium text-gray-700 mb-1">Date réception <span class="text-red-500">*</span></label>
                    <input type="date" id="date_reception" name="date_reception" value="{{ $reception->date_reception->format('Y-m-d') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                </div>
                <div>
                    <label for="fournisseur_id" class="block text-sm font-medium text-gray-700 mb-1">Fournisseur</label>
                    <select id="fournisseur_id" name="fournisseur_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" disabled>
                        <option value="">Sélectionnez un bon de commande</option>
                    </select>
                </div>
                <div>
                    <label for="boutique_id" class="block text-sm font-medium text-gray-700 mb-1">Boutique</label>
                    <select id="boutique_id" name="boutique_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" disabled>
                        <option value="">Sélectionnez un bon de commande</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Lines --}}
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Lignes de réception</h2>
                <button type="button" id="add-line-btn" class="inline-flex items-center px-3 py-2 text-sm font-medium text-blue-600 hover:text-blue-700 transition-colors">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Ajouter un produit
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full" id="lines-table">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-64">Produit</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qté commandée</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qté déjà reçue</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qté reçue <span class="text-red-500">*</span></th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody id="lines-tbody">
                        @foreach($reception->lignes as $ligne)
                        <tr data-line-id="{{ $ligne->id }}">
                            <td class="px-4 py-2">
                                <select name="lignes[{{ $ligne->id }}][produit_id]" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                                    <option value="">Sélectionner un produit</option>
                                    @foreach($produits as $produit)
                                        <option value="{{ $produit->id }}" {{ $ligne->produit_id == $produit->id ? 'selected' : '' }}>
                                            {{ $produit->nom }} ({{ $produit->reference }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="px-4 py-2 text-right text-sm text-gray-900">{{ $ligne->quantite_commandee }}</td>
                            <td class="px-4 py-2 text-right text-sm text-gray-900">{{ $ligne->quantite_recue - $ligne->quantite_recue }}</td>
                            <td class="px-4 py-2">
                                <input type="number" name="lignes[{{ $ligne->id }}][quantite_recue]" value="{{ $ligne->quantite_recue }}" min="0" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm text-right" required>
                            </td>
                            <td class="px-4 py-2 text-right">
                                <button type="button" class="text-red-600 hover:text-red-900 remove-line" data-line-id="{{ $ligne->id }}">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Empty state --}}
            <div id="lines-empty" class="text-center py-8 text-gray-500 hidden">
                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <p class="mt-2">Sélectionnez un bon de commande pour voir les produits à réceptionner.</p>
            </div>
        </div>

        {{-- Actions --}}
        <div class="p-6 border-t border-gray-200 flex items-center justify-end gap-3">
            <button type="submit" name="action" value="brouillon" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                Enregistrer brouillon
            </button>
            <button type="submit" name="action" value="valider" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                Valider la réception
            </button>
        </div>
    </form>
</div>
@endsection