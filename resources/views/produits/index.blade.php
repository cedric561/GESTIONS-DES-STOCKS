@extends('layouts.app')

@section('title', 'Produits')

@section('content')

<div class="p-6 lg:p-8">

    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Produits</h1>
            <p class="mt-1 text-sm text-gray-600">
                Gestion du catalogue produits
            </p>
        </div>

        <a href="{{ route('produits.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
            Nouveau produit
        </a>
    </div>

    {{-- Filtres --}}
    <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6">

        <form method="GET"
              action="{{ route('produits.index') }}"
              class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Recherche
                </label>

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Nom, code, référence..."
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Statut
                </label>

                <select name="statut"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg">

                    <option value="">Tous</option>

                    <option value="actif"
                        {{ request('statut') === 'actif' ? 'selected' : '' }}>
                        Actif
                    </option>

                    <option value="inactif"
                        {{ request('statut') === 'inactif' ? 'selected' : '' }}>
                        Inactif
                    </option>

                </select>
            </div>

            <div class="flex items-end">
                <button type="submit"
                        class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Filtrer
                </button>
            </div>

        </form>
    </div>

    {{-- Tableau --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="min-w-full divide-y divide-gray-200">

                <thead class="bg-gray-50">

                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Produit
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Prix vente
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Unité
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Stock
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Seuil
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Statut
                        </th>

                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                            Actions
                        </th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($produits as $produit)

                        <tr>

                            <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                {{ $produit->nom }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ number_format($produit->prix_vente, 0, ',', ' ') }} FCFA
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ $produit->unite?->symbole ?? $produit->unite ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ $produit->stock_actuel ?? 0 }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-500">
                                {{ $produit->seuil_alerte ?? 0 }}
                            </td>

                            <td class="px-4 py-3">

                                @if($produit->actif)
                                    <span class="text-green-600 font-medium">
                                        Actif
                                    </span>
                                @else
                                    <span class="text-red-500 font-medium">
                                        Inactif
                                    </span>
                                @endif

                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap">

                                <a href="{{ route('produits.show', $produit) }}"
                                   class="text-blue-600 hover:underline">
                                    Voir
                                </a>

                                <a href="{{ route('produits.edit', $produit) }}"
                                   class="ml-2 text-indigo-600 hover:underline">
                                    Modifier
                                </a>

                                <form action="{{ route('produits.destroy', $produit) }}"
                                      method="POST"
                                      class="inline">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Supprimer ce produit ?')"
                                            class="ml-2 text-red-500 hover:underline">
                                        Supprimer
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7"
                                class="px-4 py-12 text-center text-gray-500">
                                Aucun produit trouvé.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="p-4 border-t border-gray-200">

            {{ $produits->links() }}

        </div>

    </div>

</div>

@endsection