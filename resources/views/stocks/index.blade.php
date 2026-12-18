@extends('layouts.app')

@section('title', 'Gestion des Stocks')

@section('content')
<div class="p-6 lg:p-8">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Stocks</h1>
            <p class="mt-1 text-sm text-gray-600">Suivi des niveaux de stock par boutique</p>
        </div>
        <a href="{{ route('stocks.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Ajouter un stock
        </a>
    </div>

    {{-- Filtre recherche --}}
    <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6 shadow-sm">
        <form method="GET" action="{{ route('stocks.index') }}" class="flex gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher par nom de produit..." class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-lg hover:bg-gray-700">Rechercher</button>
        </form>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Boutique</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Produit</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Quantité Dispo</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Qté Réservée</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Prix Achat Moyen</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                
                
                    <tbody class="divide-y divide-gray-200">

                        {{-- Stocks enregistrés --}}
                        @foreach($stocks as $stock)
                            <tr>
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $stock->boutique?->nom ?? 'N/A' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ $stock->produit?->nom ?? 'N/A' }}
                                </td>

                                <td class="px-6 py-4 text-sm font-bold text-blue-600">
                                    {{ $stock->quantite }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $stock->quantite_reservee }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ number_format($stock->prix_moyen_achat, 0, ',', ' ') }} FCFA
                                </td>

                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">

                                    <a href="{{ route('stocks.show', $stock) }}"
                                    class="text-gray-600 hover:text-gray-900 mr-3">
                                        Voir
                                    </a>

                                    <a href="{{ route('stocks.edit', $stock) }}"
                                    class="text-blue-600 hover:text-blue-900 mr-3">
                                        Modifier
                                    </a>

                                    <form action="{{ route('stocks.destroy', $stock) }}"
                                        method="POST"
                                        class="inline-block"
                                        onsubmit="return confirm('Êtes-vous sûr ?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:text-red-900">
                                            Supprimer
                                        </button>

                                    </form>

                                </td>
                            </tr>
                        @endforeach

                        {{-- Boutiques sans stock enregistré --}}
                        @foreach($boutiquesSansStock as $boutique)
                            <tr class="bg-gray-50">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    {{ $boutique->nom }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-500">
                                    Aucun stock enregistré
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-500">-</td>
                                <td class="px-6 py-4 text-sm text-gray-500">-</td>
                                <td class="px-6 py-4 text-sm text-gray-500">-</td>

                                <td class="px-6 py-4 text-right text-sm font-medium">
                                    <a href="{{ route('stocks.create') }}"
                                    class="text-blue-600 hover:text-blue-900 whitespace-nowrap">
                                        Ajouter un stock
                                    </a>
                                </td>
                            </tr>
                        @endforeach

                        {{-- Aucun résultat --}}
                        @if($stocks->isEmpty() && $boutiquesSansStock->isEmpty())
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    Aucun stock trouvé.
                                </td>
                            </tr>
                        @endif

                    </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-gray-200">
            {{ $stocks->links() }}
        </div>
    </div>
</div>
@endsection