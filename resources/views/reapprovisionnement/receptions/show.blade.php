@extends('layouts.app')

@section('title', 'Réception #{{ $reception->numero }}')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Réception #{{ $reception->numero }}</h1>
            <p class="mt-1 text-sm text-gray-600">Détails de la réception fournisseur</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('reapprovisionnement.receptions.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
            @if($reception->statut === 'brouillon')
                <a href="{{ route('reapprovisionnement.receptions.edit', $reception) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    Modifier
                </a>
            @endif
        </div>
    </div>

    {{-- Statut badge --}}
    <div class="mb-6">
        <span class="inline-flex px-3 py-1 text-base font-semibold rounded-full
            @switch($reception->statut)
                @case('brouillon') bg-gray-100 text-gray-800 @break
                @case('validee') bg-green-100 text-green-800 @break
                @case('annulee') bg-red-100 text-red-800 @break
                @default bg-gray-100 text-gray-800
            @endswitch
        ">
            {{ ucfirst($reception->statut) }}
        </span>
    </div>

    {{-- Info Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-500">Bon de commande</p>
            <p class="mt-1 text-lg font-semibold text-gray-900">
                <a href="{{ route('reapprovisionnement.bons-commande.show', $reception->bonCommande) }}" class="text-blue-600 hover:underline">
                    {{ $reception->bonCommande->numero }}
                </a>
            </p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-500">Fournisseur</p>
            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $reception->fournisseur->nom }}</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-500">Boutique</p>
            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $reception->boutique->nom }}</p>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-500">Date réception</p>
            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $reception->date_reception->format('d/m/Y') }}</p>
        </div>
    </div>

    {{-- Lines Table --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Lignes de réception</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Référence</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Qté commandée</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Qté reçue</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Prix achat</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total HT</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($reception->lignes as $ligne)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $ligne->produit->nom }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $ligne->produit->reference }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ $ligne->quantite_commandee }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ $ligne->quantite_recue }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 text-right">{{ number_format($ligne->prix_achat, 0, ',', ' ') }} FCFA</td>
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

    {{-- Totaux --}}
    <div class="mt-6 flex justify-end">
        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm w-full max-w-md">
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Total HT</span>
                    <span class="font-medium text-gray-900">{{ number_format($reception->montant_ht, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">TVA</span>
                    <span class="font-medium text-gray-900">{{ number_format($reception->montant_tva, 0, ',', ' ') }} FCFA</span>
                </div>
                <div class="border-t border-gray-300 pt-3 flex justify-between text-lg font-semibold">
                    <span class="text-gray-900">Total TTC</span>
                    <span class="text-blue-600">{{ number_format($reception->montant_ttc, 0, ',', ' ') }} FCFA</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    @if($reception->statut === 'brouillon')
    <div class="mt-6 flex items-center justify-end gap-3">
        <form method="POST" action="{{ route('reapprovisionnement.receptions.valider', $reception) }}" onsubmit="return confirm('Valider cette réception ? Cela mettra à jour le stock.');">
            @csrf
            <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                Valider la réception
            </button>
        </form>
        <form method="POST" action="{{ route('reapprovisionnement.receptions.destroy', $reception) }}" onsubmit="return confirm('Annuler cette réception ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                Annuler
            </button>
        </form>
    </div>
    @endif
</div>
@endsection