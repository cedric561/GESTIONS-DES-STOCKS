@extends('layouts.app')

@section('title', 'Rapport de Stock')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Rapport de Stock</h1>
            <p class="text-gray-600 mt-1">État des stocks, alertes et valorisation</p>
        </div>
        <a href="{{ route('rapports.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
            Retour
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Boutique</label>
                <select name="boutique_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Toutes</option>
                    @foreach($boutiques ?? [] as $boutique)
                        <option value="{{ $boutique->id }}" {{ request('boutique_id') == $boutique->id ? 'selected' : '' }}>{{ $boutique->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Filtre</label>
                <select name="filtre" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Tous</option>
                    <option value="alerte" {{ request('filtre') === 'alerte' ? 'selected' : '' }}>Seuil d'alerte</option>
                    <option value="rupture" {{ request('filtre') === 'rupture' ? 'selected' : '' }}>Rupture</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                <select name="categorie_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Toutes</option>
                    @foreach($categories ?? [] as $cat)
                        <option value="{{ $cat->id }}" {{ request('categorie_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">Filtrer</button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Produits en stock</p>
            <p class="text-2xl font-bold text-gray-900">{{ $nbProduitsStock ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Valorisation stock (HT)</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($valorisationHt ?? 0, 2, ',', ' ') }} €</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Produits en alerte</p>
            <p class="text-2xl font-bold text-red-600">{{ $nbAlerte ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Produits en rupture</p>
            <p class="text-2xl font-bold text-red-600">{{ $nbRupture ?? 0 }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-medium text-gray-900">Détail des stocks</h2>
            <form action="{{ route('rapports.export') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="type" value="stock">
                <button type="submit" class="px-3 py-1 bg-gray-100 text-gray-700 rounded hover:bg-gray-200 text-sm">Exporter</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Boutique</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Qté</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Seuil</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Prix achat</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Valorisation</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($stocks ?? [] as $stockItem)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $stockItem->produit->nom }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $stockItem->produit->categorie->nom ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $stockItem->boutique->nom }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($stockItem->quantite, 2, ',', ' ') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ $stockItem->produit->seuil_alerte }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($stockItem->produit->prix_achat, 2, ',', ' ') }} €</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($stockItem->quantite * $stockItem->produit->prix_achat, 2, ',', ' ') }} €</td>
                        <td class="px-4 py-3">
                            @php
                                $statut = 'normal';
                                $class = 'bg-green-100 text-green-800';
                                if ($stockItem->quantite <= 0) {
                                    $statut = 'Rupture';
                                    $class = 'bg-red-100 text-red-800';
                                } elseif ($stockItem->quantite <= $stockItem->produit->seuil_alerte) {
                                    $statut = 'Alerte';
                                    $class = 'bg-yellow-100 text-yellow-800';
                                }
                            @endphp
                            <span class="px-2 py-1 text-xs rounded-full {{ $class }}">{{ $statut }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">Aucun stock trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-200">
           @if(($stocks ?? null) instanceof \Illuminate\Contracts\Pagination\Paginator)
                {{ $stocks->links() }}
            @endif
        </div>
    </div>
</div>
@endsection
