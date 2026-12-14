@extends('layouts.app')

@section('title', 'Mouvement #' . $mouvement['id'])

@section('content')
<div class="p-6 lg:p-8">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Détail du mouvement</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $caisse->nom }} ({{ $caisse->code }})</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('caisse.mouvements.edit', [$caisse, $mouvement['id']]) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Modifier
            </a>
            <form method="POST" action="{{ route('caisse.mouvements.destroy', [$caisse, $mouvement['id']]) }}" class="inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce mouvement ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Supprimer
                </button>
            </form>
            <a href="{{ route('caisse.mouvements', $caisse) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Informations générales</h2>
                <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm text-gray-500">Type</dt>
                        <dd class="mt-1">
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
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Mode de paiement</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $mouvement['mode_paiement'] ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Libellé</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $mouvement['libelle'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Référence</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $mouvement['reference'] ?? 'N/A' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Date du mouvement</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ \Carbon\Carbon::parse($mouvement['date'])->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Utilisateur</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $mouvement['utilisateur'] }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Session</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $mouvement['session_id'] ?? 'N/A' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Montant</h2>
                <div class="text-center">
                    <p class="text-4xl font-bold {{ $mouvement['montant'] > 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $mouvement['montant'] > 0 ? '+' : '' }}{{ number_format($mouvement['montant'], 0, ',', ' ') }} FCFA
                    </p>
                    <p class="mt-2 text-sm text-gray-500">
                        @if($mouvement['montant'] > 0)
                            Encaissement
                        @else
                            Décaissement
                        @endif
                    </p>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Actions</h2>
                <div class="space-y-3">
                    <a href="{{ route('caisse.mouvements.edit', [$caisse, $mouvement['id']]) }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Modifier
                    </a>
                    <form method="POST" action="{{ route('caisse.mouvements.destroy', [$caisse, $mouvement['id']]) }}" class="w-full" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce mouvement ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Supprimer
                        </button>
                    </form>
                    <a href="{{ route('caisse.mouvements', $caisse) }}" class="w-full inline-flex items-center justify-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Retour à la liste
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection