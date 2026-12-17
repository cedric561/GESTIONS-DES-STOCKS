@extends('layouts.app')

@section('title', 'Enregistrer une Vente')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Nouvelle Vente</h1>
            <p class="mt-1 text-sm text-gray-600">Enregistrer une nouvelle vente et mettre à jour les stocks</p>
        </div>
        <a href="{{ route('ventes.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour à la liste
        </a>
    </div>

    <form action="{{ route('ventes.store') }}" method="POST" class="space-y-6" id="vente-form">
        @csrf
          <input type="hidden" name="subtotal" id="subtotal_hidden" value="0">
          <input type="hidden" name="grand_total" id="grand_total_hidden" value="0">

        @if ($errors->any())
            <div class="rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Colonne Gauche / Principale : Lignes de produits --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Informations Client --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-base font-semibold text-gray-900 mb-4">Informations du Client</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="client_nom" class="block text-sm font-medium text-gray-700 mb-1">Nom du Client <span class="text-red-500">*</span></label>
                            <input type="text" id="client_nom" name="client_nom" required value="{{ old('client_nom') }}"
                                   class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 focus:ring-2 focus:ring-blue-500"
                                   placeholder="Nom ou Prénom du client">
                        </div>
                        <div>
                            <label for="client_telephone" class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                            <input type="text" id="client_telephone" name="client_telephone" value="{{ old('client_telephone') }}"
                                   class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 focus:ring-2 focus:ring-blue-500"
                                   placeholder="Ex: 0102030405">
                        </div>
                    </div>
                </div>

                {{-- Lignes de Vente --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-base font-semibold text-gray-900">Produits de la vente</h2>
                        <button type="button" data-add-line
                                class="inline-flex items-center gap-2 px-3 py-1.5 text-sm font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Ajouter un produit
                        </button>
                    </div>

                    <div data-lines-container class="space-y-4">
                        <!-- Les lignes dynamiques seront insérées ici -->
                    </div>

                    {{-- Template de ligne caché --}}
                    <template data-line-template>
                        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 p-4 bg-gray-50 rounded-xl border border-gray-200 relative line-item">
                            <div class="flex-1 w-full">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Produit</label>
                                <select name="lignes[INDEX][produit_id]" required
                                        class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:ring-2 focus:ring-blue-500 produit-select">
                                    <option value="">-- Sélectionner un produit --</option>
                                    @foreach($produits as $prod)
                                        <option value="{{ $prod->id }}" data-prix="{{ $prod->prix_vente }}" data-stock="{{ $prod->stock_disponible ?? 0 }}">
                                            {{ $prod->nom }} (Stock: {{ $prod->stock_disponible ?? 0 }} - {{ $prod->prix_vente }} FCFA)
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="w-full sm:w-28">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Quantité</label>
                                <input type="number" name="lignes[INDEX][quantite]" value="1" min="1" required
                                       class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:ring-2 focus:ring-blue-500 qte-input">
                            </div>

                            <div class="w-full sm:w-32">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Prix Unitaire</label>
                                <input type="number" name="lignes[INDEX][prix_unitaire_ht]" required readonly
                                       class="block w-full rounded-lg border border-gray-200 bg-gray-100 px-3 py-2 text-sm text-gray-700 prix-input">
                            </div>

                            <div class="w-full sm:w-32">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Total Ligne</label>
                                <input type="text" readonly
                                       class="block w-full rounded-lg border border-gray-200 bg-gray-100 px-3 py-2 text-sm font-bold text-gray-900 total-input" value="0">
                            </div>

                            <div class="pt-5">
                                <button type="button" data-remove-line
                                        class="p-2 text-gray-400 hover:text-red-600 rounded-lg hover:bg-red-50 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Colonne Droite : Paiement et Validation --}}
            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
                    <h2 class="text-base font-semibold text-gray-900 mb-4">Paiement & Boutique</h2>

                    <div class="space-y-4">
                        <div>
                            <label for="boutique_id" class="block text-sm font-medium text-gray-700 mb-1">Boutique <span class="text-red-500">*</span></label>
                            <select id="boutique_id" name="boutique_id" required
                                    class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 focus:ring-2 focus:ring-blue-500">
                                @foreach($boutiques as $boutique)
                                    <option value="{{ $boutique->id }}">{{ $boutique->nom }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="mode_paiement" class="block text-sm font-medium text-gray-700 mb-1">Mode de Paiement <span class="text-red-500">*</span></label>
                            <select id="mode_paiement" name="mode_paiement" required
                                    class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 focus:ring-2 focus:ring-blue-500">
                                <option value="">-- Choisir un mode --</option>
                                <option value="especes" {{ old('mode_paiement') == 'especes' ? 'selected' : '' }}>Espèces</option>
                                <option value="mobile_money" {{ old('mode_paiement') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                                <option value="carte_bancaire" {{ old('mode_paiement') == 'carte_bancaire' ? 'selected' : '' }}>Carte Bancaire</option>
                                <option value="virement" {{ old('mode_paiement') == 'virement' ? 'selected' : '' }}>Virement</option>
                                <option value="cheque" {{ old('mode_paiement') == 'cheque' ? 'selected' : '' }}>Chèque</option>
                            </select>
                        </div>

                        <div class="border-t border-gray-200 pt-4 mt-4">
                            <div class="flex justify-between items-center text-lg font-bold text-gray-900">
                                <span>Montant Total :</span>
                                <span id="grand-total">0 FCFA</span>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full mt-4 inline-flex items-center justify-center px-5 py-3 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 transition-colors shadow-sm">
                            Valider la Vente
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </form>
</div>

@push('scripts')
@vite('resources/js/pages/ventes-create.js')
@endpush
@endsection