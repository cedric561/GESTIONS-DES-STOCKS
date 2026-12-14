@extends('layouts.app')

@section('title', 'Gestion des Boutiques')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Gestion des Boutiques</h1>
            <p class="text-gray-600 mt-1">Créer et configurer vos points de vente</p>
        </div>
        <a href="{{ route('parametres.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
            Retour
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-medium text-gray-900">Boutiques existantes</h2>
            <a href="{{ route('boutiques.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                + Nouvelle boutique
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Adresse</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Téléphone</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Responsable</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Statut</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Par défaut</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($boutiques ?? [] as $index => $boutique)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $boutique->nom }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500 font-mono">{{ $boutique->code }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $boutique->adresse ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $boutique->telephone ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $boutique->responsable?->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-center">
                            @php
                                $statut = $boutique->statut ?? 'actif';
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statut == 'actif' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ ucfirst($statut) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($boutique->est_defaut)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Oui</span>
                            @else
                                <span class="text-gray-400">Non</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('boutiques.edit', $boutique) }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium mr-3">Modifier</a>
                            @if(!$boutique->est_defaut)
                                <form action="{{ route('boutiques.destroy', $boutique) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette boutique ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium">Supprimer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-8 text-center text-gray-500">Aucune boutique trouvée</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="font-medium text-gray-900 mb-4">Configuration boutique active</h2>
        <p class="text-gray-500 text-sm mb-4">La boutique active dans votre session : <strong>{{ session('boutique.nom') ?? 'Aucune' }}</strong></p>

        <form method="POST" action="{{ route('parametres.boutique.update') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Boutique active</label>
                <select name="boutique_id" class="w-full md:w-1/2 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @foreach($boutiques ?? [] as $boutique)
                        <option value="{{ $boutique->id }}" {{ session('boutique_id') == $boutique->id ? 'selected' : '' }}>{{ $boutique->nom }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">Activer cette boutique</button>
        </form>
    </div>
</div>
@endsection