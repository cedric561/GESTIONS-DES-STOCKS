@extends('layouts.app')

@section('title', 'Mode de paiement')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Mode de paiement</h1>
            <p class="mt-1 text-sm text-gray-600">Informations du mode de paiement</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('modes-paiement.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
        </div>
    </div>

    {{-- Mode Paiement Info --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6">
        <div class="p-6">
            <div class="flex flex-col sm:flex-row gap-6">
                <div class="w-full sm:w-48 h-48 sm:h-auto rounded-lg overflow-hidden bg-gray-100 flex-shrink-0 flex items-center justify-center">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <h2 class="text-2xl font-semibold text-gray-900">{{ $modePaiement->nom }}</h2>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $modePaiement->actif ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $modePaiement->actif ? 'Actif' : 'Inactif' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Details --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Infos générales --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
            <div class="p-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Informations générales</h3>
            </div>
            <div class="p-6">
                <dl class="space-y-4">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $modePaiement->nom }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Description</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $modePaiement->description ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $modePaiement->actif ? 'Actif' : 'Inactif' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Transactions --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
            <div class="p-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Transactions</h3>
            </div>
            <div class="p-6">
                @if($modePaiement->ventes->isNotEmpty())
                <div class="space-y-4">
                    <p class="text-sm text-gray-500">Ventes réalisées</p>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Référence</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Client</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($modePaiement->ventes as $vente)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $vente->ref }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $vente->created_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ number_format($vente->total, 0, ',', ' ') }} FCFA</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $vente->client->nom ?? '—' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endif
                @if($modePaiement->paiementsFournisseur->isNotEmpty())
                <div class="space-y-4">
                    <p class="text-sm text-gray-500">Paiements fournisseurs</p>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Référence</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fournisseur</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($modePaiement->paiementsFournisseur as $paiement)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $paiement->ref }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $paiement->created_at->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</td>
                                <td class="px-4 py-3 text-sm text-gray-900">{{ $paiement->fournisseur->nom ?? '—' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="mt-2 text-sm text-gray-500">Aucune transaction enregistrée pour ce mode de paiement</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection