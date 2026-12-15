@extends('layouts.app')

@section('title', 'Crédits clients')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

    {{-- Header de page --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Crédits clients</h1>
            <p class="mt-1 text-sm text-gray-600">Suivi des comptes clients et relances</p>
        </div>

        <a href="{{ route('credits-client.relances') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-amber-600 rounded-lg hover:bg-amber-700 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Voir les relances
        </a>
    </div>

    {{-- Statistiques --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8" id="credits-stats">
        {{-- Total crédits --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Total crédits</p>
            <p class="mt-2 text-2xl font-bold text-gray-900 tracking-tight" id="stat-total-credits">0 FCFA</p>
        </div>

        {{-- À relancer --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">À relancer</p>
            <p class="mt-2 text-2xl font-bold text-amber-600 tracking-tight" id="stat-a-relancer">0 FCFA</p>
        </div>

        {{-- En retard --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">En retard</p>
            <p class="mt-2 text-2xl font-bold text-red-600 tracking-tight" id="stat-en-retard">0 FCFA</p>
        </div>

        {{-- Clients concernés --}}
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Clients concernés</p>
            <p class="mt-2 text-2xl font-bold text-gray-900 tracking-tight" id="stat-clients">0</p>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-6">
        <form id="credits-filters" class="p-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label for="filter-client" class="block text-sm font-medium text-gray-700 mb-1.5">Client</label>
                    <select id="filter-client"
                            name="client_id"
                            class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow">
                        <option value="">Tous les clients</option>
                    </select>
                </div>

                <div>
                    <label for="filter-statut" class="block text-sm font-medium text-gray-700 mb-1.5">Statut</label>
                    <select id="filter-statut"
                            name="statut"
                            class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow">
                        <option value="">Tous</option>
                        <option value="en_cours">En cours</option>
                        <option value="partiel">Partiellement payé</option>
                        <option value="solde">Soldé</option>
                        <option value="en_retard">En retard</option>
                    </select>
                </div>

                <div>
                    <label for="filter-boutique" class="block text-sm font-medium text-gray-700 mb-1.5">Boutique</label>
                    <select id="filter-boutique"
                            name="boutique_id"
                            class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900
                                   focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow">
                        <option value="">Toutes</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center px-4 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                        Filtrer
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Tableau --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full" id="credits-table">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Client</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Boutique</th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Total dû</th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Payé</th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Restant</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Échéance</th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white" id="credits-tbody">
                    <tr>
                        <td colspan="8" class="px-5 py-16 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="mt-3 text-sm font-medium text-gray-900">Aucun crédit client</p>
                                <p class="mt-1 text-sm text-gray-500">Les crédits apparaîtront ici une fois créés.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="px-5 py-4 border-t border-gray-200 bg-gray-50/50" id="credits-pagination">
            {{-- Contenu injecté par JS --}}
        </div>
    </div>
</div>
@endsection

@push('scripts')
@vite('resources/js/pages/credits.js')
@endpush