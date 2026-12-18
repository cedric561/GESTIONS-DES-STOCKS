
@extends('layouts.app')

@section('title', 'Rapport des Produits')

@section('content')
<div class="max-w-7xl mx-auto">

    {{-- En-tête --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Rapport des Produits</h1>
            <p class="text-gray-600 mt-1">Analyse des ventes et de la rentabilité des produits</p>
        </div>

        <a href="{{ route('rapports.index') }}"
           class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
            Retour
        </a>
    </div>

    {{-- Filtres --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Rechercher un produit
                </label>
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Nom du produit..."
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Date début
                </label>
                <input type="date"
                       name="date_debut"
                       value="{{ request('date_debut') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Date fin
                </label>
                <input type="date"
                       name="date_fin"
                       value="{{ request('date_fin') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="flex items-end">
                <button type="submit"
                        class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    Filtrer
                </button>
            </div>

        </form>
    </div>

    {{-- Statistiques --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Total des produits</p>
            <p class="text-2xl font-bold text-gray-900">
                {{ number_format($totalProduits ?? 0, 0, ',', ' ') }}
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Produits vendus</p>
            <p class="text-2xl font-bold text-green-600">
                {{ number_format($produitsVendus ?? 0, 0, ',', ' ') }}
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Produits non vendus</p>
            <p class="text-2xl font-bold text-orange-600">
                {{ number_format($produitsNonVendus ?? 0, 0, ',', ' ') }}
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Marge moyenne</p>
            <p class="text-2xl font-bold text-blue-600">
                {{ number_format($margeMoyenne ?? 0, 2, ',', ' ') }} %
            </p>
        </div>

    </div>

    {{-- Tableau des produits --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200">

        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-medium text-gray-900">Détail des produits</h2>

            <form action="{{ route('rapports.export') }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="produits">

                <button type="submit"
                        class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-medium">
                    Exporter
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Prix d'achat</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Prix de vente</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Quantité vendue</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Chiffre d'affaires HT</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Marge</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Marge (%)</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($produits ?? [] as $produit)

                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-3 text-sm font-medium text-gray-900">
                            {{ $produit->nom }}
                        </td>

                        <td class="px-4 py-3 text-sm text-gray-700 text-right">
                            {{ number_format($produit->prix_achat ?? 0, 0, ',', ' ') }} FCFA
                        </td>

                        <td class="px-4 py-3 text-sm text-gray-700 text-right">
                            {{ number_format($produit->prix_vente ?? 0, 0, ',', ' ') }} FCFA
                        </td>

                        <td class="px-4 py-3 text-sm text-gray-700 text-right">
                            {{ number_format($produit->quantite_vendue ?? 0, 0, ',', ' ') }}
                        </td>

                        <td class="px-4 py-3 text-sm text-gray-700 text-right">
                            {{ number_format($produit->ca_ht ?? 0, 0, ',', ' ') }} FCFA
                        </td>

                        <td class="px-4 py-3 text-sm font-medium text-right {{ ($produit->marge_euro ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ number_format($produit->marge_euro ?? 0, 0, ',', ' ') }} FCFA
                        </td>

                        <td class="px-4 py-3 text-sm font-medium text-right {{ ($produit->marge_pourcent ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ number_format($produit->marge_pourcent ?? 0, 2, ',', ' ') }} %
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                            Aucun produit trouvé.
                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="p-4 border-t border-gray-200">
            {{ ($produits ?? collect())->links() }}
        </div>

    </div>

</div>
@endsection
