@extends('layouts.app')

@section('title', 'Caisse')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Gestion de caisse</h1>
            <p class="mt-1 text-sm text-gray-600">Suivi des encaissements et décaissements</p>
        </div>
        <div class="flex items-center gap-3" id="caisse-actions">
            {{-- Buttons will be rendered based on caisse status --}}
        </div>
    </div>

    {{-- Caisse Status Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6" id="caisse-stats">
        <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
            <p class="text-sm text-gray-600">Ouverture</p>
            <p class="text-3xl font-bold text-gray-900" id="stat-ouverture">--</p>
            <p class="mt-1 text-sm text-gray-500" id="stat-ouverture-heure">--</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
            <p class="text-sm text-gray-600">Encaissements</p>
            <p class="text-3xl font-bold text-green-600" id="stat-encaissements">0 FCFA</p>
            <p class="mt-1 text-sm text-gray-500" id="stat-nb-encaissements">0 opérations</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
            <p class="text-sm text-gray-600">Décaissements</p>
            <p class="text-3xl font-bold text-red-600" id="stat-decaissements">0 FCFA</p>
            <p class="mt-1 text-sm text-gray-500" id="stat-nb-decaissements">0 opérations</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
            <p class="text-sm text-gray-600">Théorique en caisse</p>
            <p class="text-3xl font-bold text-blue-600" id="stat-theorique">0 FCFA</p>
        </div>
    </div>

    {{-- Tabs --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="border-b border-gray-200" id="caisse-tabs">
            <nav class="flex -mb-px" aria-label="Tabs">
                <button data-tab="mouvements" class="tab-btn px-6 py-4 text-sm font-medium text-blue-600 border-b-2 border-blue-600">Mouvements</button>
                <button data-tab="cloture" class="tab-btn px-6 py-4 text-sm font-medium text-gray-500 hover:text-gray-700 border-b-2 border-transparent hover:border-gray-300">Clôture</button>
                <button data-tab="historique" class="tab-btn px-6 py-4 text-sm font-medium text-gray-500 hover:text-gray-700 border-b-2 border-transparent hover:border-gray-300">Historique</button>
            </nav>
        </div>

        {{-- Mouvements Tab --}}
        <div class="p-6" id="tab-mouvements">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                <h2 class="text-lg font-semibold text-gray-900">Mouvements de caisse</h2>
                <div class="flex items-center gap-3">
                    <button type="button" id="btn-encaissement" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors hidden">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Encaissement
                    </button>
                    <button type="button" id="btn-decaissement" class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors hidden">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Décaissement
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full" id="mouvements-table">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date/Heure</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mode paiement</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Libellé</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Référence</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilisateur</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200" id="mouvements-tbody">
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="mt-2">Aucun mouvement</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Clôture Tab --}}
        <div class="p-6 hidden" id="tab-cloture">
            <h2 class="text-lg font-semibold text-gray-900 mb-6">Clôture de caisse</h2>
            <div class="max-w-2xl">
                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Récapitulatif</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Montant théorique</span>
                            <span class="font-semibold text-gray-900" id="cloture-theorique">0 FCFA</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Montant réel compté</span>
                            <input type="number" id="cloture-reel" class="w-48 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm text-right" step="1" min="0">
                        </div>
                        <div class="flex justify-between border-t border-gray-300 pt-3">
                            <span class="text-gray-600">Écart</span>
                            <span class="font-semibold" id="cloture-ecart">0 FCFA</span>
                        </div>
                    </div>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" id="btn-cloturer" class="px-6 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors hidden">
                        Clôturer la caisse
                    </button>
                </div>
            </div>
        </div>

        {{-- Historique Tab --}}
        <div class="p-6 hidden" id="tab-historique">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Historique des clôtures</h2>
            <div class="overflow-x-auto">
                <table class="w-full" id="historique-table">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date ouverture</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date clôture</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Ouverture</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Théorique</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Réel</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Écart</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilisateur</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200" id="historique-tbody">
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="mt-2">Aucune clôture</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/caisse.js') }}" defer></script>
@endpush