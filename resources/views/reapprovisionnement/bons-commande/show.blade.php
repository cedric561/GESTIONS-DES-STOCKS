@extends('layouts.app')

@section('title', 'Bon de commande #{{ $bonCommande->numero }}')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Bon de commande #{{ $bonCommande->numero }}</h1>
            <p class="mt-1 text-sm text-gray-600">Détails du bon de commande fournisseur</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('reapprovisionnement.bons-commande.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
            @if(in_array($bonCommande->statut, ['brouillon', 'envoye']))
                <a href="{{ route('reapprovisionnement.bons-commande.edit', $bonCommande) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Modifier
                </a>
            @endif
            <a href="{{ route('reapprovisionnement.bons-commande.imprimer', $bonCommande) }}" target="_blank" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Imprimer
            </a>
        </div>
    </div>

    {{-- Alert for received --}}
    @if($bonCommande->receptions->count() > 0)
    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-blue-800">
                    Ce bon a {{ $bonCommande->receptions->count() }} réception(s) associée(s).
                    <a href="{{ route('reapprovisionnement.receptions.index', ['bon_commande_id' => $bonCommande->id]) }}" class="font-medium underline">Voir les réceptions</a>
                </p>
            </div>
        </div>
    </div>
    @endif

    {{-- Info Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-500">Fournisseur</p>
            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $bonCommande->fournisseur->nom }}</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-500">Boutique destination</p>
            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $bonCommande->boutique->nom }}</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-500">Date commande</p>
            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $bonCommande->date_commande->format('d/m/Y') }}</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-500">Réception prévue</p>
            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $bonCommande->date_reception_prevue ? $bonCommande->date_reception_prevue->format('d/m/Y') : '-' }}</p>
        </div>
    </div>

    {{-- Statut & Totaux --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-500">Statut</p>
            <div class="mt-1">
                <span class="inline-flex px-3 py-1 text-base font-semibold rounded-full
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
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-500">Montant HT</p>
            <p class="mt-1 text-lg font-semibold text-gray-900">{{ number_format($bonCommande->montant_ht, 0, ',', ' ') }} FCFA</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-500">TVA</p>
            <p class="mt-1 text-lg font-semibold text-gray-900">{{ number_format($bonCommande->montant_tva, 0, ',', ' ') }} FCFA</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-500">Total TTC</p>
            <p class="mt-1 text-lg font-semibold text-blue-600">{{ number_format($bonCommande->montant_ttc, 0, ',', ' ') }} FCFA</p>
        </div>
    </div>

    {{-- Lines Table --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Lignes de commande</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Référence</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Prix achat</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Qté commandée</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Qté reçue</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total HT</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($bonCommande->lignes as $ligne)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $ligne->produit->nom }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $ligne->produit->reference }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ number_format($ligne->prix_achat, 0, ',', ' ') }} FCFA</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ $ligne->quantite }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ $ligne->quantite_recue }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 text-right">{{ number_format($ligne->total_ht, 0, ',', ' ') }} FCFA</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">Aucune ligne</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Actions --}}
    @if(in_array($bonCommande->statut, ['brouillon', 'envoye']))
    <div class="mt-6 flex items-center justify-end gap-3">
        <form method="POST" action="{{ route('reapprovisionnement.bons-commande.envoyer', $bonCommande) }}" onsubmit="return confirm('Envoyer ce bon au fournisseur ?');">
            @csrf
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                Envoyer au fournisseur
            </button>
        </form>
        <form method="POST" action="{{ route('reapprovisionnement.bons-commande.annuler', $bonCommande) }}" onsubmit="return confirm('Annuler ce bon de commande ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                Annuler
            </button>
        </form>
    </div>
    @endif

    {{-- Receptions linked --}}
    @if($bonCommande->receptions->count() > 0)
    <div class="mt-8">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Réceptions associées</h2>
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Réception N°</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($bonCommande->receptions as $reception)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $reception->numero }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $reception->date_reception->format('d/m/Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                    @switch($reception->statut)
                                        @case('brouillon') bg-gray-100 text-gray-800 @break
                                        @case('validee') bg-green-100 text-green-800 @break
                                        @case('annulee') bg-red-100 text-red-800 @break
                                        @default bg-gray-100 text-gray-800
                                    @endswitch
                                ">
                                    {{ ucfirst($reception->statut) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="{{ route('reapprovisionnement.receptions.show', $reception) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection