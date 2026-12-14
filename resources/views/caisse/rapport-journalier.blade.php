@extends('layouts.app')

@section('title', 'Rapport journalier - ' . $caisse->nom)

@section('content')
<div class="p-6 lg:p-8">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Rapport journalier</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $caisse->nom }} ({{ $caisse->code }}) - {{ $date->format('d/m/Y') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('caisse.show', $caisse) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <dt class="text-sm text-gray-500">Montant d'ouverture</dt>
            <dd class="mt-1 text-3xl font-semibold text-blue-600">{{ number_format($session->montant_ouverture ?? 0, 0, ',', ' ') }} FCFA</dd>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <dt class="text-sm text-gray-500">Total encaissements</dt>
            <dd class="mt-1 text-3xl font-semibold text-green-600">{{ number_format($totalEncaissements, 0, ',', ' ') }} FCFA</dd>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <dt class="text-sm text-gray-500">Total décaissements</dt>
            <dd class="mt-1 text-3xl font-semibold text-red-600">{{ number_format($totalDecaissements, 0, ',', ' ') }} FCFA</dd>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <dt class="text-sm text-gray-500">Théorique en caisse</dt>
            <dd class="mt-1 text-3xl font-semibold text-blue-600">{{ number_format($montantTheorique, 0, ',', ' ') }} FCFA</dd>
        </div>
    </div>

    @if($session && $session->montant_fermeture !== null)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <dt class="text-sm text-gray-500">Montant de fermeture</dt>
                <dd class="mt-1 text-3xl font-semibold text-purple-600">{{ number_format($session->montant_fermeture, 0, ',', ' ') }} FCFA</dd>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <dt class="text-sm text-gray-500">Écart</dt>
                <dd class="mt-1 text-3xl font-semibold {{ $ecart >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ $ecart >= 0 ? '+' : '' }}{{ number_format($ecart, 0, ',', ' ') }} FCFA</dd>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Détail par mode de paiement</h2>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($detailParMode as $mode => $data)
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <p class="font-medium text-gray-900">{{ $mode }}</p>
                            <p class="text-sm text-gray-500">Encaissements: {{ number_format($data['encaissements'], 0, ',', ' ') }} FCFA | Décaissements: {{ number_format($data['decaissements'], 0, ',', ' ') }} FCFA</p>
                        </div>
                        <p class="font-semibold {{ $data['net'] >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ $data['net'] >= 0 ? '+' : '' }}{{ number_format($data['net'], 0, ',', ' ') }} FCFA</p>
                    </div>
                @endforeach
                @if(empty($detailParMode))
                    <div class="p-6 text-center text-gray-500">Aucun mouvement pour cette période</div>
                @endif
            </div>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Détail par type de mouvement</h2>
            </div>
            <div class="divide-y divide-gray-200">
                @foreach($detailParType as $type => $data)
                    <div class="p-6 flex items-center justify-between">
                        <div>
                            <p class="font-medium text-gray-900">{{ $type }}</p>
                            <p class="text-sm text-gray-500">{{ $data['count'] }} mouvement(s)</p>
                        </div>
                        <p class="font-semibold {{ $data['montant'] >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ $data['montant'] >= 0 ? '+' : '' }}{{ number_format($data['montant'], 0, ',', ' ') }} FCFA</p>
                    </div>
                @endforeach
                @if(empty($detailParType))
                    <div class="p-6 text-center text-gray-500">Aucun mouvement pour cette période</div>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Liste complète des mouvements</h2>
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
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">Aucun mouvement pour cette journée</td>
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
    </div>
</div>
@endsection