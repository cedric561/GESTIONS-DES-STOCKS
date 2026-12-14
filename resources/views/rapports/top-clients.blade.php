@extends('layouts.app')

@section('title', 'Top Clients')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Top Clients</h1>
            <p class="text-gray-600 mt-1">Clients les plus rentables, plus fidèles, plus en crédit</p>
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
                <label class="block text-sm font-medium text-gray-700 mb-1">Classement</label>
                <select name="tri" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="ca" {{ request('tri') == 'ca' ? 'selected' : '' }}>Chiffre d'affaires</option>
                    <option value="marge" {{ request('tri') == 'marge' ? 'selected' : '' }}>Marge €</option>
                    <option value="nb_ventes" {{ request('tri') == 'nb_ventes' ? 'selected' : '' }}>Nombre de ventes</option>
                    <option value="credit" {{ request('tri') == 'credit' ? 'selected' : '' }}>Crédit encours</option>
                    <option value="anciennete" {{ request('tri') == 'anciennete' ? 'selected' : '' }}>Ancienneté</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">Filtrer</button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Clients actifs</p>
            <p class="text-2xl font-bold text-gray-900">{{ $clientsActifs ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Top 1 CA</p>
            <p class="text-2xl font-bold text-blue-600">{{ $topCaClient?->nom ?? '-' }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Crédit total encours</p>
            <p class="text-2xl font-bold text-orange-600">{{ number_format($creditTotal ?? 0, 2, ',', ' ') }} €</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
            <p class="text-sm text-gray-500">Panier moyen</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($panierMoyen ?? 0, 2, ',', ' ') }} €</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-medium text-gray-900">Classement par {{ request('tri', 'ca') }}</h2>
            <form action="{{ route('rapports.export') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="type" value="top-clients">
                <button type="submit" class="px-3 py-1 bg-gray-100 text-gray-700 rounded hover:bg-gray-200 text-sm">Exporter</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rang</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Client</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Téléphone</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Nb ventes</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">CA HT</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Marge €</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Marge %</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Crédit</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Dernière visite</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($topClients ?? [] as $index => $client)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-bold text-gray-900">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-green-100 text-green-700 font-bold">{{ $index + 1 }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 font-medium">{{ $client->nom }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $client->telephone ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ $client->nb_ventes ?? 0 }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($client->ca_ht ?? 0, 2, ',', ' ') }} €</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($client->marge_euro ?? 0, 2, ',', ' ') }} €</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">
                            @php
                                $margePct = $client->marge_pourcent ?? 0;
                            @endphp
                            <span class="{{ $margePct >= 30 ? 'text-green-600' : ($margePct >= 15 ? 'text-yellow-600' : 'text-red-600') }} font-medium">
                                {{ number_format($margePct, 1, ',', ' ') }}%
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">
                            @php
                                $credit = $client->credit_encours ?? 0;
                            @endphp
                            <span class="{{ $credit > 0 ? 'text-orange-600' : 'text-gray-900' }} font-medium">
                                {{ number_format($credit, 2, ',', ' ') }} €
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $client->derniere_vente?->format('d/m/Y') ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-4 py-8 text-center text-gray-500">Aucun client trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-200">
            {{ ($topClients ?? collect())->links() }}
        </div>
    </div>
</div>
@endsection