@extends('layouts.app')

@section('title', 'Caisse #' . $caisse->code)

@section('content')
<div class="p-6 lg:p-8">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Caisse {{ $caisse->nom }}</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $caisse->type === 'principale' ? 'Caisse principale' : ucfirst($caisse->type) }} - {{ $caisse->boutique->nom }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('caisse.edit', $caisse) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Modifier
            </a>
            <a href="{{ route('caisse.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Informations principales --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Infos caisse --}}
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Informations</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm text-gray-500">Code</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-900">{{ $caisse->code }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Type</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-900">{{ ucfirst($caisse->type) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Devise</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-900">{{ $caisse->devise }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Solde initial</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-900">{{ number_format($caisse->solde_initial, 0, ',', ' ') }} FCFA</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Statut</dt>
                        <dd class="mt-1">
                            @if($caisse->actif)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Active</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Inactive</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Boutique</dt>
                        <dd class="mt-1 text-sm font-medium text-gray-900">{{ $caisse->boutique->nom }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Session actuelle --}}
            @if($caisse->sessionActuelle)
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-lg font-semibold text-gray-900">Session en cours</h2>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Ouverte</span>
                    </div>
                    <dl class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <dt class="text-sm text-gray-500">Ouverte le</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900">{{ $caisse->sessionActuelle->date_ouverture->format('d/m/Y H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Utilisateur</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900">{{ $caisse->sessionActuelle->utilisateur->name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Montant ouverture</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900">{{ number_format($caisse->sessionActuelle->montant_ouverture, 0, ',', ' ') }} FCFA</dd>
                        </div>
                    </dl>
                    @if($caisse->sessionActuelle->observations)
                        <div class="mt-4">
                            <dt class="text-sm text-gray-500">Observations</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $caisse->sessionActuelle->observations }}</dd>
                        </div>
                    @endif
                    <div class="mt-4 flex gap-3">
                        <a href="{{ route('caisse.mouvements', $caisse) }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                            Voir mouvements
                        </a>
                        <a href="{{ route('caisse.fermer', $caisse) }}" class="inline-flex items-center px-4 py-2 bg-orange-600 text-white text-sm font-medium rounded-lg hover:bg-orange-700 transition-colors">
                            Fermer la session
                        </a>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-lg font-semibold text-gray-900">Aucune session ouverte</h2>
                        <a href="{{ route('caisse.ouvrir', $caisse) }}" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Ouvrir une session
                        </a>
                    </div>
                </div>
            @endif
        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">
            {{-- Actions rapides --}}
            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Actions rapides</h3>
                <div class="space-y-3">
                    @if(!$caisse->sessionActuelle)
                        <a href="{{ route('caisse.ouvrir', $caisse) }}" class="block w-full text-left px-4 py-3 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors">
                            <p class="font-medium text-green-800">Ouvrir une session</p>
                            <p class="text-sm text-green-600">Démarrer l'encaissement</p>
                        </a>
                    @else
                        <a href="{{ route('caisse.mouvements', $caisse) }}" class="block w-full text-left px-4 py-3 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors">
                            <p class="font-medium text-blue-800">Voir les mouvements</p>
                            <p class="text-sm text-blue-600">Encaissements et décaissements</p>
                        </a>
                        <a href="{{ route('caisse.fermer', $caisse) }}" class="block w-full text-left px-4 py-3 bg-orange-50 border border-orange-200 rounded-lg hover:bg-orange-100 transition-colors">
                            <p class="font-medium text-orange-800">Fermer la session</p>
                            <p class="text-sm text-orange-600">Clôturer l'encaissement</p>
                        </a>
                    @endif
                    <a href="{{ route('caisse.rapport-journalier') }}?date={{ now()->format('Y-m-d') }}" class="block w-full text-left px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 transition-colors">
                        <p class="font-medium text-gray-800">Rapport journalier</p>
                        <p class="text-sm text-gray-600">Voir le rapport du jour</p>
                    </a>
                </div>
            </div>

            {{-- Dernières sessions --}}
            @if($caisse->sessions->count() > 0)
                <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Dernières sessions</h3>
                    <div class="space-y-3">
                        @foreach($caisse->sessions->take(5) as $session)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="text-sm font-medium text-gray-900">{{ $session->date_ouverture->format('d/m/Y H:i') }}</p>
                                    <p class="text-xs text-gray-500">{{ $session->utilisateur->name ?? 'N/A' }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                        @if($session->statut === 'ouverte')
                                            bg-blue-100 text-blue-800
                                        @else
                                            bg-gray-100 text-gray-800
                                        @endif
                                    ">
                                        {{ ucfirst($session->statut) }}
                                    </span>
                                    @if($session->statut === 'fermee')
                                        <p class="text-xs text-gray-500 mt-1">{{ $session->date_fermeture->format('d/m/Y H:i') }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                        <a href="{{ route('caisse.sessions.index') }}?caisse_id={{ $caisse->id }}" class="text-sm text-blue-600 hover:text-blue-800 block text-center mt-2">Voir tout l'historique</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection