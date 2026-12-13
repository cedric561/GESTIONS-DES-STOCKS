@extends('layouts.app')

@section('title', 'Catégories')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Catégories</h1>
            <p class="mt-1 text-sm text-gray-600">Gestion des catégories de produits</p>
        </div>
        <a href="{{ route('categories.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Nouvelle catégorie
        </a>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6">
        <div class="p-4 border-b border-gray-200">
            <form id="categories-filters" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                    <input type="text" id="search" name="search" placeholder="Nom, description..." class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                </div>
                <div>
                    <label for="statut" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                    <select id="statut" name="statut" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                        <option value="">Tous</option>
                        <option value="actif">Actif</option>
                        <option value="inactif">Inactif</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                        Filtrer
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Categories Table --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table id="categories-table" class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produits</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @if($categories->isEmpty())
                    <tr>
                        <td class="px-4 py-3 text-center" colspan="5">
                            <p class="text-sm text-gray-500">Aucune catégorie trouvée</p>
                        </td>
                    </tr>
                    @else
                    @foreach($categories as $categorie)
                    <tr>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $categorie->nom }}</td>
                        <td class="px-4 py-3 text-xs text-gray-500">{{ $categorie->description ?? '' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $categorie->produits_count ?? 0 }}</td>
                        <td class="px-4 py-3 text-sm">
                            @if($categorie->actif)
                            <span class="text-green-600 font-medium">Actif</span>
                            @else
                            <span class="text-red-500 font-medium">Inactif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('categories.show', $categorie) }}" class="text-blue-600 underline text-sm hover:underline">Voir</a>
                            <a href="{{ route('categories.edit', $categorie) }}" class="text-indigo-600 underline text-sm hover:underline">Modifier</a>
                            <form action="{{ route('categories.destroy', $categorie) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 underline text-sm hover:underline" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-200" id="categories-pagination">
            {{-- Pagination loaded via JS --}}
        </div>
    </div>
</div>
@endsection

