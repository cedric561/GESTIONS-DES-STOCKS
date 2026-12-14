@extends('layouts.app')

@section('title', 'Nouveau bon de commande')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Nouveau bon de commande</h1>
            <p class="mt-1 text-sm text-gray-600">Créer un bon de commande fournisseur</p>
        </div>
        <a href="{{ route('reapprovisionnement.bons-commande.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour
        </a>
    </div>

    {{-- Form --}}
    <form id="reappro-form" class="bg-white rounded-lg border border-gray-200 shadow-sm" method="POST" action="{{ route('reapprovisionnement.bons-commande.store') }}">
        @csrf
        {{-- Header Info --}}
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Informations générales</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label for="fournisseur_id" class="block text-sm font-medium text-gray-700 mb-1">Fournisseur <span class="text-red-500">*</span></label>
                    <select id="fournisseur_id" name="fournisseur_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                        <option value="">Sélectionner un fournisseur</option>
                        @foreach($fournisseurs as $fournisseur)
                            <option value="{{ $fournisseur->id }}">{{ $fournisseur->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="boutique_id" class="block text-sm font-medium text-gray-700 mb-1">Boutique destination <span class="text-red-500">*</span></label>
                    <select id="boutique_id" name="boutique_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                        <option value="">Sélectionner une boutique</option>
                        @foreach($boutiques as $boutique)
                            <option value="{{ $boutique->id }}">{{ $boutique->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="date_commande" class="block text-sm font-medium text-gray-700 mb-1">Date commande <span class="text-red-500">*</span></label>
                    <input type="date" id="date_commande" name="date_commande" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                </div>
                <div>
                    <label for="date_reception_prevue" class="block text-sm font-medium text-gray-700 mb-1">Réception prévue</label>
                    <input type="date" id="date_reception_prevue" name="date_reception_prevue" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                </div>
            </div>
        </div>

        {{-- Lines --}}
        <div class="p-6 border-b border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Lignes de commande</h2>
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
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix achat</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                            <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody id="lines-tbody">
                        {{-- Lines will be added here dynamically --}}
                    </tbody>
                </table>
            </div>

            {{-- Empty state --}}
            <div id="lines-empty" class="text-center py-8 text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                </svg>
                <p class="mt-2">Aucun produit ajouté. Cliquez sur "Ajouter un produit" pour commencer.</p>
            </div>
        </div>

        {{-- Totals --}}
        <div class="p-6 bg-gray-50 border-t border-gray-200">
            <div class="max-w-md mx-auto">
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Total HT</span>
                        <span class="font-medium text-gray-900" id="total-ht">0 FCFA</span>
                    </div>
                    <div class="border-t border-gray-300 pt-3 flex justify-between text-lg font-semibold">
                        <span class="text-gray-900">Total TTC</span>
                        <span class="text-blue-600" id="total-ttc">0 FCFA</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="p-6 border-t border-gray-200 flex items-center justify-end gap-3">
            <button type="submit" name="action" value="brouillon" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                Enregistrer brouillon
            </button>
            <button type="submit" name="action" value="envoyer" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                Envoyer au fournisseur
            </button>
        </div>
    </form>
</div>
@endsection