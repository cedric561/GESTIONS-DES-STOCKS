@extends('layouts.app')

@section('title', 'Imprimer bon de commande #{{ $bonCommande->numero }}')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Print Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Bon de commande #{{ $bonCommande->numero }}</h1>
            <p class="mt-1 text-sm text-gray-600">Impression du bon de commande fournisseur</p>
        </div>
        <button onclick="window.print()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
            </svg>
            Imprimer
        </button>
    </div>

    {{-- Company & Supplier Info --}}
    <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6 shadow-sm print:shadow-none print:border-gray-300">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-900 mb-3">Notre société</h2>
                <p class="font-medium text-gray-900">{{ config('app.name') }}</p>
                <p class="text-sm text-gray-600">{{ session('boutique.nom', 'Boutique principale') }}</p>
            </div>
            <div class="text-right sm:text-left">
                <h2 class="text-lg font-semibold text-gray-900 mb-3">Fournisseur</h2>
                <p class="font-medium text-gray-900">{{ $bonCommande->fournisseur->nom }}</p>
                @if($bonCommande->fournisseur->adresse)
                    <p class="text-sm text-gray-600">{{ $bonCommande->fournisseur->adresse }}</p>
                @endif
                @if($bonCommande->fournisseur->telephone)
                    <p class="text-sm text-gray-600">Tél: {{ $bonCommande->fournisseur->telephone }}</p>
                @endif
                @if($bonCommande->fournisseur->email)
                    <p class="text-sm text-gray-600">Email: {{ $bonCommande->fournisseur->email }}</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Order Details --}}
    <div class="bg-white rounded-lg border border-gray-200 p-6 mb-6 shadow-sm print:shadow-none print:border-gray-300">
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div>
                <p class="text-sm text-gray-500">Référence</p>
                <p class="font-semibold text-gray-900">{{ $bonCommande->numero }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Date commande</p>
                <p class="font-semibold text-gray-900">{{ $bonCommande->date_commande->format('d/m/Y') }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Réception prévue</p>
                <p class="font-semibold text-gray-900">{{ $bonCommande->date_reception_prevue ? $bonCommande->date_reception_prevue->format('d/m/Y') : '-' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Statut</p>
                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                    @switch($bonCommande->statut)
                        @case('brouillon') bg-gray-100 text-gray-800 @break
                        @case('envoye') bg-blue-100 text-blue-800 @break
                        @case('recu_partiel') bg-yellow-100 text-yellow-800 @break
                        @case('recu_total') bg-green-100 text-green-800 @break
                        @case('annule') bg-red-100 text-red-800 @break
                        @default bg-gray-100 text-gray-800
                    @endswitch
                ">
                    {{ ucfirst(str_replace('_', ' ', $bonCommande->statut)) }}
                </span>
            </div>
        </div>
    </div>

    {{-- Lines Table --}}
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden shadow-sm print:shadow-none print:border-gray-300">
        <table class="w-full">
            <thead class="bg-gray-50 border-b border-gray-200 print:bg-gray-100 print:border-gray-300">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Référence</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Prix achat</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Qté</th>
                    <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total HT</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 print:divide-gray-300">
                @forelse($bonCommande->lignes as $ligne)
                <tr>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $ligne->produit->nom }}</div>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $ligne->produit->reference }}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-right">{{ number_format($ligne->prix_achat, 0, ',', ' ') }} FCFA</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-right">{{ $ligne->quantite }}</td>
                    <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900 text-right">{{ number_format($ligne->total_ht, 0, ',', ' ') }} FCFA</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-12 text-center text-gray-500">Aucune ligne</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Totals --}}
        <div class="p-4 bg-gray-50 border-t border-gray-200 print:bg-gray-100 print:border-gray-300">
            <div class="max-w-md mx-auto text-right">
                <div class="space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Total HT</span>
                        <span class="font-medium text-gray-900">{{ number_format($bonCommande->montant_ht, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">TVA ({{ $bonCommande->taux_tva ?? 18 }}%)</span>
                        <span class="font-medium text-gray-900">{{ number_format($bonCommande->montant_tva, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="border-t border-gray-300 pt-2 flex justify-between text-lg font-semibold">
                        <span class="text-gray-900">Total TTC</span>
                        <span class="text-blue-600">{{ number_format($bonCommande->montant_ttc, 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Footer --}}
    <div class="mt-6 text-center text-sm text-gray-500 print:hidden">
        <p>Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
    </div>
</div>
@endsection