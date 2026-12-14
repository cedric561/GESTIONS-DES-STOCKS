@extends('layouts.app')

@section('title', 'Session #' . $sessionCaisse->id)

@section('content')
<div class="p-6 lg:p-8">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Détail de la session</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $sessionCaisse->caisse->nom }} ({{ $sessionCaisse->caisse->code }})</p>
        </div>
        <div class="flex items-center gap-3">
            @if($sessionCaisse->statut === 'ouverte')
                <a href="{{ route('sessions-caisse.fermer', $sessionCaisse) }}" class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Fermer la session
                </a>
            @endif
            <a href="{{ route('sessions-caisse.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <dt class="text-sm text-gray-500">Statut</dt>
            <dd class="mt-1">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                    @if($sessionCaisse->statut === 'ouverte')
                        bg-green-100 text-green-800
                    @else
                        bg-gray-100 text-gray-800
                    @endif
                ">
                    {{ $sessionCaisse->statut === 'ouverte' ? 'Ouverte' : 'Fermée' }}
                </span>
            </dd>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <dt class="text-sm text-gray-500">Utilisateur</dt>
            <dd class="mt-1 text-sm font-medium text-gray-900">{{ $sessionCaisse->utilisateur->name ?? 'N/A' }}</dd>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <dt class="text-sm text-gray-500">Ouverture</dt>
            <dd class="mt-1 text-sm font-medium text-gray-900">{{ $sessionCaisse->date_ouverture->format('d/m/Y H:i') }}</dd>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <dt class="text-sm text-gray-500">Fermeture</dt>
            <dd class="mt-1 text-sm font-medium text-gray-900">{{ $sessionCaisse->date_fermeture ? $sessionCaisse->date_fermeture->format('d/m/Y H:i') : '—' }}</dd>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <dt class="text-sm text-gray-500">Montant d'ouverture</dt>
            <dd class="mt-1 text-2xl font-semibold text-blue-600">{{ number_format($sessionCaisse->montant_ouverture, 0, ',', ' ') }} FCFA</dd>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <dt class="text-sm text-gray-500">Montant de fermeture</dt>
            <dd class="mt-1 text-2xl font-semibold text-purple-600">{{ $sessionCaisse->montant_fermeture ? number_format($sessionCaisse->montant_fermeture, 0, ',', ' ') . ' FCFA' : '—' }}</dd>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <dt class="text-sm text-gray-500">Total encaissements</dt>
            <dd class="mt-1 text-2xl font-semibold text-green-600">{{ number_format($totalEncaissements, 0, ',', ' ') }} FCFA</dd>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <dt class="text-sm text-gray-500">Total décaissements</dt>
            <dd class="mt-1 text-2xl font-semibold text-red-600">{{ number_format($totalDecaissements, 0, ',', ' ') }} FCFA</dd>
        </div>
    </div>

    @if($sessionCaisse->montant_fermeture !== null)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <dt class="text-sm text-gray-500">Théorique en caisse</dt>
                <dd class="mt-1 text-2xl font-semibold text-blue-600">{{ number_format($montantTheorique, 0, ',', ' ') }} FCFA</dd>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <dt class="text-sm text-gray-500">Écart</dt>
                <dd class="mt-1 text-2xl font-semibold {{ $ecart >= 0 ? 'text-green-600' : 'text-red-600' }}">{{ $ecart >= 0 ? '+' : '' }}{{ number_format($ecart, 0, ',', ' ') }} FCFA</dd>
            </div>
        </div>
    @endif

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Mouvements de la session</h2>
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
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @if($sessionCaisse->mouvements->isEmpty())
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">Aucun mouvement pour cette session</td>
                        </tr>
                    @else
                        @foreach($sessionCaisse->mouvements as $mouvement)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ \Carbon\Carbon::parse($mouvement->date)->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        @if($mouvement->type === 'Vente')
                                            bg-green-100 text-green-800
                                        @elseif($mouvement->type === 'Paiement')
                                            bg-blue-100 text-blue-800
                                        @else
                                            bg-red-100 text-red-800
                                        @endif
                                    ">
                                        {{ $mouvement->type }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $mouvement->mode_paiement ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $mouvement->libelle }}</td>
                                <td class="px-6 py-4 text-sm text-gray-500">{{ $mouvement->reference ?? 'N/A' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium
                                    @if($mouvement->montant > 0)
                                        text-green-600
                                    @else
                                        text-red-600
                                    @endif
                                ">
                                    {{ $mouvement->montant > 0 ? '+' : '' }}{{ number_format($mouvement->montant, 0, ',', ' ') }} FCFA
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection