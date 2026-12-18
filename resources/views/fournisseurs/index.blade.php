@extends('layouts.app')

@section('title', 'Fournisseurs')

@section('content')
<div class="p-6 lg:p-8">

    {{-- Messages flash --}}
    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Fournisseurs</h1>
            <p class="mt-1 text-sm text-gray-600">Gestion des fournisseurs</p>
        </div>
        <a href="{{ route('fournisseurs.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Nouveau fournisseur
        </a>
    </div>

    {{-- Filtres --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6">
        <div class="p-4">
            <form method="GET" action="{{ route('fournisseurs.index') }}" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                    <input type="text" id="search" name="search" value="{{ request('search') }}"
                           placeholder="Nom, contact, téléphone, email..."
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                </div>
                <div>
                    <label for="statut" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                    <select id="statut" name="statut"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                        <option value="">Tous</option>
                        <option value="actif" {{ request('statut') === 'actif' ? 'selected' : '' }}>Actif</option>
                        <option value="inactif" {{ request('statut') === 'inactif' ? 'selected' : '' }}>Inactif</option>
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

    {{-- Tableau des fournisseurs --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Téléphone</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Boutique</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Commandes</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($fournisseurs as $fournisseur)
                        <tr>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                {{ $fournisseur->nom }}
                                @if($fournisseur->ville)
                                    <span class="block text-xs font-normal text-gray-500">{{ $fournisseur->ville }}</span>
                                @endif
                            </td>

                           

                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ $fournisseur->telephone ?: '-' }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ $fournisseur->email ?: '-' }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ $fournisseur->boutique->nom ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ $fournisseur->bons_commande_count ?? 0 }}
                            </td>

                            <td class="px-4 py-3">
                                @if(($fournisseur->statut ?? 'actif') === 'actif')
                                    <span class="text-green-600 font-medium text-sm">Actif</span>
                                @else
                                    <span class="text-red-500 font-medium text-sm">Inactif</span>
                                @endif
                            </td>

                            <td class="px-4 py-3 text-right whitespace-nowrap text-sm">
                                <a href="{{ route('fournisseurs.show', $fournisseur) }}"
                                   class="text-blue-600 hover:underline">Voir</a>

                                <a href="{{ route('fournisseurs.edit', $fournisseur) }}"
                                   class="ml-2 text-indigo-600 hover:underline">Modifier</a>

                                <form action="{{ route('fournisseurs.destroy', $fournisseur) }}"
                                      method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            onclick="return confirm('Supprimer ce fournisseur ?')"
                                            class="ml-2 text-red-500 hover:underline">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-gray-500">
                                Aucun fournisseur trouvé.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($fournisseurs->hasPages())
            <div class="p-4 border-t border-gray-200">
                {{ $fournisseurs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection