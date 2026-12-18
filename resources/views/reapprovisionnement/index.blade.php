@extends('layouts.app')

@section('title', 'Réapprovisionnement')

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
            <h1 class="text-2xl font-semibold text-gray-900">Réapprovisionnement</h1>
            <p class="mt-1 text-sm text-gray-600">Gestion des bons de commande fournisseurs</p>
        </div>
        <a href="{{ route('reapprovisionnement.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Nouveau bon de commande
        </a>
    </div>

    {{-- Filtres --}}
    <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6 shadow-sm">
        <form method="GET" action="{{ route('reapprovisionnement.index') }}"
              class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label for="filter-fournisseur" class="block text-sm font-medium text-gray-700 mb-1">Fournisseur</label>
                <select id="filter-fournisseur" name="fournisseur_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                    <option value="">Tous les fournisseurs</option>
                    @foreach($fournisseurs as $fournisseur)
                        <option value="{{ $fournisseur->id }}"
                            {{ (string) request('fournisseur_id') === (string) $fournisseur->id ? 'selected' : '' }}>
                            {{ $fournisseur->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="filter-statut" class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                <select id="filter-statut" name="statut" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                    <option value="">Tous les statuts</option>
                    @foreach(['brouillon' => 'Brouillon', 'envoye' => 'Envoyé', 'recu_partiel' => 'Reçu partiel', 'recu_total' => 'Reçu total', 'annule' => 'Annulé'] as $valeur => $libelle)
                        <option value="{{ $valeur }}" {{ request('statut') === $valeur ? 'selected' : '' }}>{{ $libelle }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="filter-date-debut" class="block text-sm font-medium text-gray-700 mb-1">Date début</label>
                <input type="date" id="filter-date-debut" name="date_debut" value="{{ request('date_debut') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
            </div>
            <div>
                <label for="filter-date-fin" class="block text-sm font-medium text-gray-700 mb-1">Date fin</label>
                <input type="date" id="filter-date-fin" name="date_fin" value="{{ request('date_fin') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    Filtrer
                </button>
            </div>
        </form>
    </div>

    {{-- Tableau --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Référence</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fournisseur</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Montant HT</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date réception prévue</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($bons as $bon)
                        @php
                            $badges = [
                                'brouillon'    => ['Brouillon', 'bg-gray-100 text-gray-700'],
                                'envoye'       => ['Envoyé', 'bg-blue-100 text-blue-700'],
                                'recu_partiel' => ['Reçu partiel', 'bg-yellow-100 text-yellow-700'],
                                'recu_total'   => ['Reçu total', 'bg-green-100 text-green-700'],
                                'annule'       => ['Annulé', 'bg-red-100 text-red-700'],
                            ];
                            [$libelleStatut, $classeStatut] = $badges[$bon->statut] ?? [$bon->statut, 'bg-gray-100 text-gray-700'];
                        @endphp
                        <tr>
                            <td class="px-6 py-4 text-sm font-medium text-gray-900 whitespace-nowrap">
                                {{ $bon->numero }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                                {{ $bon->date_commande ? \Carbon\Carbon::parse($bon->date_commande)->format('d/m/Y') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900">
                                {{ $bon->fournisseur->nom ?? '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 text-right whitespace-nowrap">
                                {{ number_format((float) $bon->total_ht, 0, ',', ' ') }} FCFA
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $classeStatut }}">
                                    {{ $libelleStatut }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-900 whitespace-nowrap">
                                {{ $bon->date_prevue_livraison
                                ? \Carbon\Carbon::parse($bon->date_prevue_livraison)->format('d/m/Y'): '-' 
                                }}
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap text-sm">
                                <a href="{{ route('reapprovisionnement.bons-commande.show', $bon) }}"
                                   class="text-blue-600 hover:underline">Voir</a>

                                @if($bon->statut === 'brouillon' && Route::has('reapprovisionnement.bons-commande.envoyer'))
                                    <form action="{{ route('reapprovisionnement.bons-commande.envoyer', $bon) }}"
                                          method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="ml-2 text-indigo-600 hover:underline">Envoyer</button>
                                    </form>
                                @endif

                                @if($bon->statut === 'brouillon' && Route::has('reapprovisionnement.bons-commande.destroy'))
                                    <form action="{{ route('reapprovisionnement.bons-commande.destroy', $bon) }}"
                                          method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Supprimer ce bon de commande ?')"
                                                class="ml-2 text-red-500 hover:underline">
                                            Supprimer
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <p class="mt-2">Aucun bon de commande</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bons->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $bons->links() }}
            </div>
        @endif
    </div>
</div>
@endsection