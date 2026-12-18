@extends('layouts.app')

@section('title', 'Rapport des Ventes')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Rapport des Ventes</h1>
            <p class="text-gray-600 mt-1">Analyse du chiffre d'affaires et des performances commerciales</p>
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
                <label class="block text-sm font-medium text-gray-700 mb-1">Boutique</label>
                <select name="boutique_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Toutes</option>
                    @foreach($boutiques ?? [] as $boutique)
                        <option value="{{ $boutique->id }}" {{ request('boutique_id') == $boutique->id ? 'selected' : '' }}>{{ $boutique->nom }}</option>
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
            <p class="text-sm text-gray-500">Chiffre d'affaires HT</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($ca_ht ?? 0, 2, ',', ' ') }} FCFA</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Chiffre d'affaires TTC</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($ca_ttc ?? 0, 2, ',', ' ') }} FCFA</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Nombre de ventes</p>
            <p class="text-2xl font-bold text-gray-900">{{ $nb_ventes ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Panier moyen</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($panier_moyen ?? 0, 2, ',', ' ') }} FCFA</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-medium text-gray-900">Détail des ventes</h2>
            <form action="{{ route('rapports.export') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="type" value="ventes">
                <button type="submit" class="px-3 py-1 bg-gray-100 text-gray-700 rounded hover:bg-gray-200 text-sm">Exporter</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Numéro</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Boutique</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total HT</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Total TTC</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($ventes ?? [] as $vente)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $vente->date_vente->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $vente->numero }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $vente->client->nom ?? 'Client divers' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $vente->boutique->nom ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($vente->total_ht, 2, ',', ' ') }} fcfa</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($vente->total_ttc, 2, ',', ' ') }} fcfa</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full {{ $vente->statut === 'validee' ? 'bg-green-100 text-green-800' : ($vente->statut === 'annulee' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ ucfirst($vente->statut) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">Aucune vente trouvée</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-200">
            {{ ($ventes ?? collect())->links() }}
        </div>
    </div>
</div>
@endsection