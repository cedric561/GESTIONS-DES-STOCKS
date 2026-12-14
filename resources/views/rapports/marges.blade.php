@extends('layouts.app')

@section('title', 'Rapport Marges')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Rapport Marges</h1>
            <p class="text-gray-600 mt-1">Analyse détaillée des marges par catégorie, produit, client</p>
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
                <label class="block text-sm font-medium text-gray-700 mb-1">Grouper par</label>
                <select name="group_by" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="categorie" {{ request('group_by') == 'categorie' ? 'selected' : '' }}>Catégorie</option>
                    <option value="produit" {{ request('group_by') == 'produit' ? 'selected' : '' }}>Produit</option>
                    <option value="client" {{ request('group_by') == 'client' ? 'selected' : '' }}>Client</option>
                    <option value="mois" {{ request('group_by') == 'mois' ? 'selected' : '' }}>Mois</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">Filtrer</button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Marge brute globale</p>
            <p class="text-2xl font-bold {{ ($margeGlobale ?? 0) >= 30 ? 'text-green-600' : (($margeGlobale ?? 0) >= 15 ? 'text-yellow-600' : 'text-red-600') }}">
                {{ number_format($margeGlobale ?? 0, 1, ',', ' ') }}%
            </p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">CA HT total</p>
            <p class="text-2xl font-bold text-blue-600">{{ number_format($caTotal ?? 0, 2, ',', ' ') }} €</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Marge € total</p>
            <p class="text-2xl font-bold text-green-600">{{ number_format($margeTotale ?? 0, 2, ',', ' ') }} €</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Nb lignes analysées</p>
            <p class="text-2xl font-bold text-gray-900">{{ $nbLignes ?? 0 }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-medium text-gray-900">Détail des marges par {{ request('group_by', 'categorie') }}</h2>
            <form action="{{ route('rapports.export') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="type" value="marges">
                <button type="submit" class="px-3 py-1 bg-gray-100 text-gray-700 rounded hover:bg-gray-200 text-sm">Exporter</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Groupe</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Nb ventes</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Qté vendue</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">CA HT</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Coût total</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Marge €</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Marge %</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($marges ?? [] as $index => $marge)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $marge->groupe }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ $marge->nb_ventes ?? 0 }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ $marge->quantite_totale ?? 0 }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($marge->ca_ht ?? 0, 2, ',', ' ') }} €</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($marge->cout_total ?? 0, 2, ',', ' ') }} €</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($marge->marge_euro ?? 0, 2, ',', ' ') }} €</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">
                            @php
                                $margePct = $marge->marge_pourcent ?? 0;
                            @endphp
                            <span class="{{ $margePct >= 30 ? 'text-green-600' : ($margePct >= 15 ? 'text-yellow-600' : 'text-red-600') }} font-medium">
                                {{ number_format($margePct, 1, ',', ' ') }}%
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">Aucune donnée trouvée</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-200">
            {{ ($marges ?? collect())->links() }}
        </div>
    </div>
</div>
@endsection