@extends('layouts.app')

@section('title', 'Détail de la vente')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Détail de la vente</h1>
            <p class="mt-1 text-sm text-gray-600">Facture n° <span id="vente-numero">--</span></p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('ventes.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
            <button type="button" id="btn-print" class="inline-flex items-center px-4 py-2 bg-gray-900 text-white text-sm font-medium rounded-lg hover:bg-gray-800 transition-colors hidden">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Imprimer
            </button>
        </div>
    </div>

    {{-- Status badge --}}
    <div class="mb-6" id="status-badge-container">
        {{-- Badge will be inserted here --}}
    </div>

    {{-- Info Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6" id="info-cards">
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-600">Client</p>
            <p class="font-medium text-gray-900" id="info-client">--</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-600">Date</p>
            <p class="font-medium text-gray-900" id="info-date">--</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-600">Mode paiement</p>
            <p class="font-medium text-gray-900" id="info-paiement">--</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-600">Statut paiement</p>
            <p class="font-medium text-gray-900" id="info-statut-paiement">--</p>
        </div>
    </div>

    {{-- Lines Table --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Lignes de vente</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full" id="lines-table">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prix unitaire</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Qté</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Remise %</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">TVA %</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200" id="lines-tbody">
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <p class="mt-2">Aucune ligne</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Totals --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="p-6 bg-gray-50 border-b border-gray-200">
            <div class="max-w-md mx-auto">
                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Sous-total HT</span>
                        <span class="font-medium text-gray-900" id="total-ht">0 FCFA</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Total TVA</span>
                        <span class="font-medium text-gray-900" id="total-tva">0 FCFA</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Total remise</span>
                        <span class="font-medium text-red-600" id="total-remise">0 FCFA</span>
                    </div>
                    <div class="border-t border-gray-300 pt-3 flex justify-between text-lg font-semibold">
                        <span class="text-gray-900">Total TTC</span>
                        <span class="text-blue-600" id="total-ttc">0 FCFA</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Payment info --}}
        <div class="p-6 border-t border-gray-200" id="payment-section" hidden>
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Paiements</h3>
            <div class="divide-y divide-gray-200" id="payments-list">
                {{-- Payments will be listed here --}}
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/ventes-show.js') }}" defer></script>
@endpush