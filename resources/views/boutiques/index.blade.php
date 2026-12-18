@extends('layouts.app')

@section('title', 'Boutiques')

@section('content')

<div class="p-6 lg:p-8">

    {{-- En-tête --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-semibold text-gray-900">
                Boutiques
            </h1>

            <p class="mt-1 text-sm text-gray-600">
                Gestion des boutiques
            </p>
        </div>

        <a href="{{ route('boutiques.create') }}"
           class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
            + Nouvelle boutique
        </a>

    </div>


    {{-- Message de succès --}}
    @if(session('success'))

        <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>

    @endif


    {{-- Filtres --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6 p-4">

        <form method="GET"
              action="{{ route('boutiques.index') }}"
              class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            <div>

                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Recherche
                </label>

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Nom, adresse, ville..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                >

            </div>


            <div>

                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Statut
                </label>

                <select
                    name="statut"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                >

                    <option value="">Tous</option>

                    <option value="actif" {{ request('statut') == 'actif' ? 'selected' : '' }}>
                        Actif
                    </option>

                    <option value="inactif" {{ request('statut') == 'inactif' ? 'selected' : '' }}>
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

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Nom
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Adresse
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Ville
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Statut
                        </th>

                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-200">

                    @forelse($boutiques as $boutique)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4">

                                <div class="font-medium text-gray-900">
                                    {{ $boutique->nom }}
                                </div>

                                @if($boutique->est_principale)
                                    <span class="text-xs text-blue-600">
                                        Boutique principale
                                    </span>
                                @endif

                            </td>


                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $boutique->adresse ?? 'Non renseignée' }}
                            </td>


                            <td class="px-6 py-4 text-sm text-gray-600">
                                {{ $boutique->ville ?? 'Non renseignée' }}
                            </td>


                            <td class="px-6 py-4">

                                @if($boutique->statut === 'actif')

                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                        Actif
                                    </span>

                                @else

                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">
                                        Inactif
                                    </span>

                                @endif

                            </td>


                            <td class="px-6 py-4 text-right whitespace-nowrap">

                                <a href="{{ route('boutiques.show', $boutique) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm">
                                    Voir
                                </a>

                                <a href="{{ route('boutiques.edit', $boutique) }}"
                                   class="ml-3 text-indigo-600 hover:text-indigo-800 text-sm">
                                    Modifier
                                </a>

                                <form
                                    action="{{ route('boutiques.destroy', $boutique) }}"
                                    method="POST"
                                    class="inline ml-3"
                                    onsubmit="return confirm('Supprimer cette boutique ?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800 text-sm">
                                        Supprimer
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="px-6 py-12 text-center text-gray-500">

                                Aucune boutique trouvée.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        <div class="p-4 border-t border-gray-200">

            {{ $boutiques->links() }}

        </div>

    </div>

</div>

@endsection