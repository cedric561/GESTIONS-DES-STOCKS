@extends('layouts.app')

@section('title', 'Détail entreprise')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Détail entreprise</h1>
            <p class="mt-1 text-sm text-gray-600">Fiche d'entreprise #{{ $entreprise->id }}</p>
        </div>
        <a href="{{ route('entreprises.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour
        </a>
    </div>

    {{-- Enterprise Details --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm max-w-2xl mx-auto">
        <div class="p-6">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-xl">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Nom</dt>
                    <dd class="mt-1 text-lg font-medium text-gray-900">{{ $entreprise->nom }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">SIRET</dt>
                    <dd class="mt-1 text-lg font-medium text-gray-900">{{ $entreprise->siret }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">SIREN</dt>
                    <dd class="mt-1 text-lg font-medium text-gray-900">{{ $entreprise->siren }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Code NAF</dt>
                    <dd class="mt-1 text-lg font-medium text-gray-900">{{ $entreprise->code_naf }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Adresse</dt>
                    <dd class="mt-1 text-lg font-medium text-gray-900">{{ $entreprise->adresse }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Téléphone</dt>
                    <dd class="mt-1 text-lg font-medium text-gray-900">{{ $entreprise->telephone }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Email</dt>
                    <dd class="mt-1 text-lg font-medium text-gray-900">{{ $entreprise->email }}</dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- Action buttons --}}
    <div class="mt-6 p-6 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
        <a href="{{ route('entreprises.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
            Liste des entreprises
        </a>
        <a href="{{ route('entreprises.edit', $entreprise->id) }}" class="px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-lg hover:bg-yellow-700 transition-colors">
            Modifier
        </a>
    </div>
</div>
@endsection

@push('scripts')
<script src="@vite('resources/js/pages/entreprises-show.js')" defer></script>
@endpush