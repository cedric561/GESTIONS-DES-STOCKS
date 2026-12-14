@extends('layouts.app')

@section('title', 'Rapport Produits')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Rapport Produits</h1>
            <p class="text-gray-600 mt-1">Performance, marges et rotation par produit</p>
        </div>
        <a href="{{ route('rapports.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
            Retour
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date début</label>
                <input type="date" name="date_debut" value="{{ request('date_debut') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date fin</label>
                <input type="date" name="date_fin" value="{{ request('date_fin') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                <select name="categorie_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Toutes</option>
                    @foreach($categories ?? [] as $categorie)
                        <option value="{{ $categorie->id }}" {{ request('categorie_id') == $categorie->id ? 'selected' : '' }}>{{ $categorie->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">Filtrer</button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Total produits</p>
            <p class="text-2xl font-bold text-gray-900">{{ $totalProduits ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Vendus</p>
            <p class="text-2xl font-bold text-blue-600">{{ $produitsVendus ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Non vendus</p>
            <p class="text-2xl font-bold text-gray-400">{{ $produitsNonVendus ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Marge moyenne</p>
            <p class="text-2xl font-bold text-green-600">{{ number_format($margeMoyenne ?? 0, 1, ',', ' ') }}%</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-medium text-gray-900">Détail par produit</h2>
            <form action="{{ route('rapports.export') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="type" value="produits">
                <button type="submit" class="px-3 py-1 bg-gray-100 text-gray-700 rounded hover:bg-gray-200 text-sm">Exporter</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Qté vendue</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">CA HT</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Coût</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Marge €</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Marge %</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Stock</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Rotation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($produits ?? [] as $index => $produit)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $produit->nom }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $produit->categorie?->nom ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ $produit->quantite_vendue ?? 0 }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($produit->ca_ht ?? 0, 2, ',', ' ') }} €</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($produit->cout_total ?? 0, 2, ',', ' ') }} €</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($produit->marge_euro ?? 0, 2, ',', ' ') }} €</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">
                            @php
                                $margePct = $produit->marge_pourcent ?? 0;
                            @endphp
                            <span class="{{ $margePct >= 30 ? 'text-green-600' : ($margePct >= 15 ? 'text-yellow-600' : 'text-red-600') }} font-medium">
                                {{ number_format($margePct, 1, ',', ' ') }}%
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ $produit->stock_actuel ?? 0 }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($produit->rotation ?? 0, 1, ',', ' ') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-4 py-8 text-center text-gray-500">Aucun produit trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-200">
            {{ ($produits ?? collect())->links() }}
        </div>
    </div>
</div>
@endsection