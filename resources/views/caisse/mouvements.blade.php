@extends('layouts.app')

@section('title', 'Mouvements de caisse')

@section('content')
<div class="p-6 lg:p-8">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Mouvements de caisse</h1>
            @if($caisse)
                <p class="mt-1 text-sm text-gray-600">{{ $caisse->nom }} ({{ $caisse->code }})</p>
            @else
                <p class="mt-1 text-sm text-gray-600">Toutes les caisses de la boutique</p>
            @endif
        </div>
        <div class="flex items-center gap-3">
            @if($session)
                <a href="{{ route('caisse.mouvements.create', $caisse) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Nouveau mouvement
                </a>
            @else
                <span class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-500 text-sm font-medium rounded-lg cursor-not-allowed">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Aucune session ouverte
                </span>
            @endif
            <a href="{{ route('caisse.show', $caisse) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
        </div>
    </div>

    @if($session)
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <p class="font-medium text-blue-800">Session ouverte</p>
                    <p class="text-sm text-blue-600">Ouverte le {{ $session->date_ouverture->format('d/m/Y H:i') }} par {{ $session->utilisateur->name ?? 'N/A' }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-blue-600">Montant d'ouverture</p>
                    <p class="font-semibold text-blue-800">{{ number_format($session->montant_ouverture, 0, ',', ' ') }} FCFA</p>
                </div>
            </div>
        </div>
    @else
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
            <p class="text-yellow-800">Aucune session n'est actuellement ouverte pour cette caisse. Vous devez ouvrir une session pour enregistrer des mouvements.</p>
        </div>
    @endif

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Liste des mouvements</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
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
                <tbody class="divide-y divide-gray-200">
                    @if($mouvements->isEmpty())
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="mt-2">Aucun mouvement pour cette session</p>
                            </td>
                        </tr>
                    @else
                        @foreach($mouvements as $mouvement)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ \Carbon\Carbon::parse($mouvement['date'])->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($mouvement['type'] === 'Vente')
                                            bg-green-100 text-green-800
                                        @elseif($mouvement['type'] === 'Paiement')
                                            bg-blue-100 text-blue-800
                                        @else
                                            bg-red-100 text-red-800
                                        @endif
                                    ">
                                        {{ $mouvement['type'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $mouvement['mode_paiement'] ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $mouvement['libelle'] }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $mouvement['reference'] ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium
                                    @if($mouvement['montant'] > 0)
                                        text-green-600
                                    @else
                                        text-red-600
                                    @endif
                                ">
                                    {{ $mouvement['montant'] > 0 ? '+' : '' }}{{ number_format($mouvement['montant'], 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $mouvement['utilisateur'] }}</td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        @if(!$mouvements->isEmpty())
            <div class="p-6 bg-gray-50 border-t border-gray-200">
                <div class="flex justify-end">
                    <dl class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                        <div>
                            <dt class="text-sm text-gray-500">Total encaissements</dt>
                            <dd class="mt-1 text-lg font-semibold text-green-600">{{ number_format($mouvements->where('montant', '>', 0)->sum('montant'), 0, ',', ' ') }} FCFA</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Total décaissements</dt>
                            <dd class="mt-1 text-lg font-semibold text-red-600">{{ number_format(abs($mouvements->where('montant', '<', 0)->sum('montant')), 0, ',', ' ') }} FCFA</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Net</dt>
                            <dd class="mt-1 text-lg font-semibold {{ $mouvements->sum('montant') >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ $mouvements->sum('montant') >= 0 ? '+' : '' }}{{ number_format($mouvements->sum('montant'), 0, ',', ' ') }} FCFA</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Théorique en caisse</dt>
                            <dd class="mt-1 text-lg font-semibold text-blue-600">{{ number_format(($session->montant_ouverture ?? 0) + $mouvements->sum('montant'), 0, ',', ' ') }} FCFA</dd>
                        </div>
                    </dl>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection