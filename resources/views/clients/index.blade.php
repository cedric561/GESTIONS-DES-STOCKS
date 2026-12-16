@extends('layouts.app')

@section('title', 'Clients')

@section('content')

<div class="p-6 lg:p-8">

    {{-- En-tête --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-semibold text-gray-900">
                Clients
            </h1>

            <p class="mt-1 text-sm text-gray-600">
                Gestion de la clientèle
            </p>
        </div>

        <a href="{{ route('clients.create') }}"
           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">

            + Nouveau client

        </a>

    </div>


    {{-- Message de succès --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif


    {{-- Filtres --}}
    <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6 shadow-sm">

        <form method="GET"
              action="{{ route('clients.index') }}"
              class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Recherche
                </label>

                <input
                    type="text"
                    name="recherche"
                    value="{{ request('recherche') }}"
                    placeholder="Nom, téléphone, email..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                >
            </div>


            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Statut
                </label>

                <select
                    name="statut"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">

                    <option value="">Tous</option>

                    <option value="actif" {{ request('statut') == 'actif' ? 'selected' : '' }}>
                        Actif
                    </option>

                    <option value="inactif" {{ request('statut') == 'inactif' ? 'selected' : '' }}>
                        Inactif
                    </option>

                    <option value="bloque" {{ request('statut') == 'bloque' ? 'selected' : '' }}>
                        Bloqué
                    </option>

                </select>
            </div>


            <div class="flex items-end gap-2">

                <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                    Filtrer
                </button>

                <a href="{{ route('clients.index') }}"
                   class="px-4 py-2 border border-gray-300 text-gray-700 text-sm rounded-lg">
                    Réinitialiser
                </a>

            </div>

        </form>

    </div>


    {{-- Tableau des clients --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gray-50 border-b border-gray-200">

                    <tr>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Client
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Téléphone
                        </th>

                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Email
                        </th>

                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                            Encours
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

                    @forelse($clients as $client)

                        <tr class="hover:bg-gray-50">

                            {{-- Client --}}
                            <td class="px-6 py-4">

                                <div class="font-medium text-gray-900">
                                    {{ $client->nom }} {{ $client->prenom }}
                                </div>

                                <div class="text-xs text-gray-500">
                                    {{ $client->ville ?? 'Ville non renseignée' }}
                                </div>

                            </td>


                            {{-- Téléphone --}}
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $client->telephone ?? 'Non renseigné' }}
                            </td>


                            {{-- Email --}}
                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $client->email ?? 'Non renseigné' }}
                            </td>


                            {{-- Encours --}}
                            <td class="px-6 py-4 text-right text-sm text-gray-700">
                                {{ number_format((float) ($client->encours ?? 0), 0, ',', ' ') }} FCFA
                            </td>


                            {{-- Statut --}}
                            <td class="px-6 py-4">

                                @if($client->statut === 'actif')

                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                        Actif
                                    </span>

                                @elseif($client->statut === 'inactif')

                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700">
                                        Inactif
                                    </span>

                                @else

                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-700">
                                        Bloqué
                                    </span>

                                @endif

                            </td>


                            {{-- Actions --}}
                            <td class="px-6 py-4 text-right whitespace-nowrap">

                                <a href="{{ route('clients.show', $client->id) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm mr-3">
                                    Voir
                                </a>

                                <a href="{{ route('clients.edit', $client->id) }}"
                                   class="text-indigo-600 hover:text-indigo-800 text-sm mr-3">
                                    Modifier
                                </a>

                                <form action="{{ route('clients.destroy', $client->id) }}"
                                      method="POST"
                                      class="inline"
                                      onsubmit="return confirm('Voulez-vous vraiment supprimer ce client ?')">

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

                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">

                                <p class="font-medium">
                                    Aucun client trouvé.
                                </p>

                                <p class="text-sm mt-1">
                                    Aucun client ne correspond aux critères de recherche.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        <div class="px-6 py-4 border-t border-gray-200">

            {{ $clients->links() }}

        </div>

    </div>

</div>

@endsection