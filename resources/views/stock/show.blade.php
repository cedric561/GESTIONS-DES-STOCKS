@extends('layouts.app')

@section('title', 'Détail mouvement de stock')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Détail mouvement de stock</h1>
            <p class="mt-1 text-sm text-gray-600">Mouvement de stock #{{ $mouvement->id }}</p>
        </div>
        <a href="{{ route('stock.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour
        </a>
    </div>

    {{-- Movement Details --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm max-w-2xl mx-auto">
        <div class="p-6">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-6 max-w-xl">
                <div>
                    <dt class="text-sm font-medium text-gray-500">Type</dt>
                    <dd class="mt-1 text-lg font-medium text-gray-900">{{ ucfirst($mouvement->type) }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Produit</dt>
                    <dd class="mt-1 text-lg font-medium text-gray-900">{{ $mouvement->produit ? $mouvement->produit->nom : 'Non défini' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Quantité</dt>
                    <dd class="mt-1 text-lg font-medium text-gray-900">{{ $mouvement->quantite }} {{ $mouvement->unite ? $mouvement->unite->nom : 'un' }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-gray-500">Date</dt>
                    <dd class="mt-1 text-lg font-medium text-gray-900">{{ \Carbon\Carbon::parse($mouvement->date_mouvement)->format('d/m/Y') }}</dd>
                </div>
                @if($mouvement->reference)
                <div>
                    <dt class="text-sm font-medium text-gray-500">Référence</dt>
                    <dd class="mt-1 text-lg font-medium text-gray-900">{{ $mouvement->reference }}</dd>
                </div>
                @endif
            </dl>
        </div>
    </div>

    {{-- Action buttons --}}
    <div class="mt-6 p-6 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
        <a href="{{ route('stock.index') }}" class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
            Liste des mouvements
        </a>
        @can('update', $mouvement)
        <form method="POST" action="{{ route('stock.update', $mouvement->id) }}" class="inline">
            @csrf @method('PUT')
            <button type="submit" class="px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-lg hover:bg-yellow-700 transition-colors">
                Modifier
            </button>
        </form>
        @can('delete', $mouvement)
        <form method="POST" action="{{ route('stock.destroy', $mouvement->id) }}" onreturn="return confirm('Êtes-vous sûr de vouloir supprimer ce mouvement ?');">
            @csrf @method('DELETE')
            <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                Supprimer
            </button>
        </form>
        @endcan
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/stock-show.js') }}" defer></script>
@endpush