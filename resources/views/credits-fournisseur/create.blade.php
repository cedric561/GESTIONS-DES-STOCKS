@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Nouveau crédit fournisseur</h1>
    </div>

    <form id="credit-fournisseur-form" class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 max-w-2xl mx-auto"
        method="POST" action="{{ route('credits-fournisseur.store') }}">
        @csrf
        @method('POST')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="fournisseur_id" class="block text-sm font-medium text-gray-700 mb-1">Fournisseur <span class="text-red-500">*</span></label>
                <select id="fournisseur_id" name="fournisseur_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                    <option value="">-- Sélectionner un fournisseur --</option>
                    @foreach ($fournisseurs as $fournisseur)
                        <option value="{{ $fournisseur->id }}" {{ old('fournisseur_id') == $fournisseur->id ? 'selected' : '' }}>
                            {{ $fournisseur->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="boutique_id" class="block text-sm font-medium text-gray-700 mb-1">Boutique <span class="text-red-500">*</span></label>
                <select id="boutique_id" name="boutique_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
                    <option value="">-- Sélectionner une boutique --</option>
                    @foreach ($boutiques as $boutique)
                        <option value="{{ $boutique->id }}" {{ old('boutique_id') == $boutique->id ? 'selected' : '' }}>
                            {{ $boutique->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="montant" class="block text-sm font-medium text-gray-700 mb-1">Montant total <span class="text-red-500">*</span></label>
                <input type="number" id="montant" name="montant" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
            </div>
            <div>
                <label for="taux_tva" class="block text-sm font-medium text-gray-700 mb-1">Taux TVA</label>
                <input type="number" id="taux_tva" name="taux_tva" step="0.01" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" value="{{ old('taux_tva') }}">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="date_echeance" class="block text-sm font-medium text-gray-700 mb-1">Échéance <span class="text-red-500">*</span></label>
                <input type="date" id="date_echeance" name="date_echeance" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" required>
            </div>
            <div>
                <label for="statut" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                <select id="statut" name="statut" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                    <option value="solde">Solde</option>
                    <option value="partiel">Partiel</option>
                    <option value="en_retard">En retard</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
            <div>
                <label for="bon_commande_id" class="block text-sm font-medium text-gray-700 mb-1">Bon de commande</label>
                <select id="bon_commande_id" name="bon_commande_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                    <option value="">-- Aucun --</option>
                    @foreach ($bonsCommande as $bon)
                        <option value="{{ $bon->id }}" {{ old('bon_commande_id') == $bon->id ? 'selected' : '' }}>
                            {{ $bon->reference }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="observations" class="block text-sm font-medium text-gray-700 mb-1">Observations</label>
                <textarea id="observations" name="observations" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">{{ old('observations') }}</textarea>
            </div>
        </div>

        <div class="pt-6 border-t border-gray-200 flex justify-end gap-3">
            <a href="{{ route('credits-fournisseur.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                Annuler
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('credit-fournisseur-form');

        if (form) {
            form.addEventListener('submit', function(e) {
                const montant = document.getElementById('montant').value;
                const dateEcheance = document.getElementById('date_echeance').value;
                const fournisseurId = document.getElementById('fournisseur_id').value;
                const boutiqueId = document.getElementById('boutique_id').value;

                let hasError = false;
                const errorMessages = [];

                if (!fournisseurId) {
                    errorMessages.push('Veuillez sélectionner un fournisseur');
                    hasError = true;
                }

                if (!boutiqueId) {
                    errorMessages.push('Veuillez sélectionner une boutique');
                    hasError = true;
                }

                if (!montant || parseFloat(montant) <= 0) {
                    errorMessages.push('Le montant doit être supérieur à 0');
                    hasError = true;
                }

                if (!dateEcheance) {
                    errorMessages.push('Veuillez sélectionner une date d\'échéance');
                    hasError = true;
                }

                if (hasError) {
                    e.preventDefault();
                    alert(errorMessages.join('\n'));
                }
            });
        }
    });
</script>
@endpush