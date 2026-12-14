@extends('layouts.app')

@section('title', 'Nouveau mouvement de stock')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Nouveau mouvement de stock</h1>
            <p class="mt-1 text-sm text-gray-600">Créer un nouveau mouvement</p>
        </div>
        <a href="{{ route('stock.mouvements.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour
        </a>
    </div>

    {{-- Form --}}
    <form action="{{ route('stock.mouvements.store') }}" method="POST" id="mouvement-stock-form" class="bg-white rounded-lg border border-gray-200 shadow-sm max-w-xl mx-auto">
        @csrf
        <div class="p-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Type de mouvement</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type <span class="text-red-500">*</span></label>
                    <select id="type" name="type" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                        <option value="">Sélectionner un type</option>
                        <option value="entree">Entrée de stock</option>
                        <option value="sortie">Sortie de stock</option>
                        <option value="transfert">Transfert</option>
                        <option value="inventaire">Inventaire</option>
                        <option value="ajustement">Ajustement</option>
                    </select>
                </div>
                <div>
                    <label for="stock_id" class="block text-sm font-medium text-gray-700 mb-1">Produit / Stock <span class="text-red-500">*</span></label>
                    <select id="stock_id" name="stock_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                        <option value="">Sélectionner un produit</option>
                        @foreach($stocks as $stock)
                            <option value="{{ $stock->id }}">{{ $stock->produit->nom }} ({{ $stock->boutique->nom }})</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div id="boutique-destination-field" class="mt-4 hidden">
                <label for="boutique_destination_id" class="block text-sm font-medium text-gray-700 mb-1">Boutique destination <span class="text-red-500">*</span></label>
                <select id="boutique_destination_id" name="boutique_destination_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                    <option value="">Sélectionner une boutique</option>
                    @foreach($boutiques as $boutique)
                        <option value="{{ $boutique->id }}">{{ $boutique->nom }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mt-4">
                <label for="quantite" class="block text-sm font-medium text-gray-700 mb-1">Quantité <span class="text-red-500">*</span></label>
                <input type="number" id="quantite" name="quantite" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required step="0.01" min="0.01">
            </div>
            <div class="mt-4">
                <label for="date_mouvement" class="block text-sm font-medium text-gray-700 mb-1">Date <span class="text-red-500">*</span></label>
                <input type="date" id="date_mouvement" name="date_mouvement" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
            </div>
            <div class="mt-4">
                <label for="reference" class="block text-sm font-medium text-gray-700 mb-1">Référence</label>
                <input type="text" id="reference" name="reference" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" placeholder="Numéro de bon, facture, etc.">
            </div>
            <div class="mt-4">
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                <textarea id="notes" name="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm"></textarea>
            </div>
        </div>

        <div class="p-6 border-t border-gray-200 flex justify-end gap-3">
            <a href="{{ route('stock.mouvements.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                Annuler
            </a>
            <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const typeSelect = document.getElementById('type');
    const boutiqueDestinationField = document.getElementById('boutique-destination-field');
    const boutiqueDestinationSelect = document.getElementById('boutique_destination_id');
    const stockSelect = document.getElementById('stock_id');

    function updateBoutiqueDestination() {
        if (typeSelect.value === 'transfert') {
            boutiqueDestinationField.classList.remove('hidden');
            boutiqueDestinationSelect.required = true;
        } else {
            boutiqueDestinationField.classList.add('hidden');
            boutiqueDestinationSelect.required = false;
            boutiqueDestinationSelect.value = '';
        }
    }

    typeSelect.addEventListener('change', updateBoutiqueDestination);
    updateBoutiqueDestination();

    // Empêcher de sélectionner la même boutique pour un transfert
    stockSelect.addEventListener('change', function() {
        if (typeSelect.value === 'transfert') {
            const selectedOption = stockSelect.options[stockSelect.selectedIndex];
            if (selectedOption.value) {
                // On pourrait stocker la boutique source dans un data-attribute
            }
        }
    });
});
</script>
@endpush