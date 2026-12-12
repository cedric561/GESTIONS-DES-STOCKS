@extends('layouts.app')

@section('title', 'Détails du produit')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Détails du produit</h1>
            <p class="mt-1 text-sm text-gray-600">Informations complètes du produit</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('produits.edit', $produit->id) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Modifier
            </a>
            <a href="{{ route('produits.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
        </div>
    </div>

    {{-- Product Info --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6">
        <div class="p-6">
            <div class="flex flex-col sm:flex-row gap-6">
                @if($produit->image)
                <div class="w-full sm:w-48 h-48 sm:h-auto rounded-lg overflow-hidden bg-gray-100 flex-shrink-0">
                    <img src="{{ asset('storage/' . $produit->image) }}" alt="{{ $produit->nom }}" class="w-full h-full object-cover">
                </div>
                @else
                <div class="w-full sm:w-48 h-48 sm:h-auto rounded-lg overflow-hidden bg-gray-100 flex-shrink-0 flex items-center justify-center">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                @endif
                <div class="flex-1">
                    <h2 class="text-2xl font-semibold text-gray-900">{{ $produit->nom }}</h2>
                    <p class="mt-1 text-sm text-gray-500">Code: {{ $produit->code }}</p>
                    @if($produit->reference)
                    <p class="text-sm text-gray-500">Référence: {{ $produit->reference }}</p>
                    @endif
                    @if($produit->code_barre)
                    <p class="text-sm text-gray-500">Code barre: {{ $produit->code_barre }}</p>
                    @endif
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $produit->actif ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $produit->actif ? 'Actif' : 'Inactif' }}
                        </span>
                        @if($produit->est_service)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Service</span>
                        @endif
                        @if($produit->gerer_stock)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">Stock géré</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Details Grid --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {{-- Infos générales --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
            <div class="p-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Informations générales</h3>
            </div>
            <div class="p-6">
                <dl class="space-y-4">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Catégorie</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $produit->categorie->nom ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Marque</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $produit->marque->nom ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Unité</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $produit->unite->nom ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Description</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $produit->description ?? '—' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Prix et Stock --}}
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
            <div class="p-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">Prix et Stock</h3>
            </div>
            <div class="p-6">
                <dl class="space-y-4">
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Prix d'achat</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ number_format($produit->prix_achat, 0, ',', ' ') }} FCFA</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Prix de vente</dt>
                        <dd class="mt-1 text-sm font-semibold text-gray-900">{{ number_format($produit->prix_vente, 0, ',', ' ') }} FCFA</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Marge</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ number_format($produit->prix_vente - $produit->prix_achat, 0, ',', ' ') }} FCFA ({{ $produit->prix_achat > 0 ? round((($produit->prix_vente - $produit->prix_achat) / $produit->prix_achat) * 100) : 0 }}%)</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Stock actuel</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $produit->stock_actuel }} {{ $produit->unite->symbole ?? '' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Seuil d'alerte</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $produit->seuil_alerte }} {{ $produit->unite->symbole ?? '' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Statut stock</dt>
                        <dd class="mt-1">
                            @if($produit->stock_actuel <= 0)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Rupture</span>
                            @elseif($produit->stock_actuel <= $produit->seuil_alerte)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Stock bas</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">OK</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>

    {{-- Mouvements récents --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="p-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900">Mouvements de stock récents</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantité</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock après</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Origine</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Référence</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($produit->mouvementsStock()->latest()->take(10)->get() as $mouvement)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $mouvement->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ $mouvement->type === 'entree' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($mouvement->type) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $mouvement->type === 'entree' ? '+' : '-' }}{{ $mouvement->quantite }} {{ $produit->unite->symbole ?? '' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $mouvement->stock_apres }} {{ $produit->unite->symbole ?? '' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ ucfirst(str_replace('_', ' ', $mouvement->origine_type ?? '')) }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $mouvement->reference_id ?? '—' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">Aucun mouvement</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection