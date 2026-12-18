@extends('layouts.app')

@section('title', 'Gestion de caisse')
@section('page', 'caisse-dashboard')

@section('content')
<div class="p-6 lg:p-8">

    {{-- En-tête --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Gestion de caisse</h1>
            <p class="mt-1 text-sm text-gray-600">
                Suivi des encaissements et décaissements
            </p>
        </div>

        @if($session)
            <span class="inline-flex items-center px-3 py-2 rounded-lg bg-green-50 text-green-700 text-sm font-medium">
                <span class="w-2 h-2 rounded-full bg-green-500 mr-2"></span>
                Caisse ouverte
            </span>
        @else
            <span class="inline-flex items-center px-3 py-2 rounded-lg bg-gray-100 text-gray-600 text-sm font-medium">
                <span class="w-2 h-2 rounded-full bg-gray-400 mr-2"></span>
                Aucune caisse ouverte
            </span>
        @endif
    </div>

    {{-- Statistiques --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

        {{-- Ouverture --}}
        <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
            <p class="text-sm text-gray-600">Montant d'ouverture</p>

            <p class="text-2xl font-bold text-gray-900 mt-2">
                {{ number_format($montantOuverture, 0, ',', ' ') }} FCFA
            </p>

            <p class="mt-2 text-sm text-gray-500">
                @if($session)
                    Ouverte le {{ $session->date_ouverture?->format('d/m/Y à H:i') }}
                @else
                    Aucune session active
                @endif
            </p>
        </div>

        {{-- Encaissements --}}
        <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
            <p class="text-sm text-gray-600">Encaissements</p>

            <p class="text-2xl font-bold text-green-600 mt-2">
                {{ number_format($totalEncaissements, 0, ',', ' ') }} FCFA
            </p>

            <p class="mt-2 text-sm text-gray-500">
                {{ $nombreEncaissements }}
                {{ $nombreEncaissements > 1 ? 'opérations' : 'opération' }}
            </p>
        </div>

        {{-- Décaissements --}}
        <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
            <p class="text-sm text-gray-600">Décaissements</p>

            <p class="text-2xl font-bold text-red-600 mt-2">
                {{ number_format($totalDecaissements, 0, ',', ' ') }} FCFA
            </p>

            <p class="mt-2 text-sm text-gray-500">
                {{ $nombreDecaissements }}
                {{ $nombreDecaissements > 1 ? 'opérations' : 'opération' }}
            </p>
        </div>

        {{-- Solde théorique --}}
        <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm">
            <p class="text-sm text-gray-600">Théorique en caisse</p>

            <p class="text-2xl font-bold text-blue-600 mt-2">
                {{ number_format($montantTheorique, 0, ',', ' ') }} FCFA
            </p>

            <p class="mt-2 text-sm text-gray-500">
                Solde calculé de la session
            </p>
        </div>

    </div>

    {{-- Contenu principal --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">

        {{-- Onglets --}}
        <div class="border-b border-gray-200" id="caisse-tabs">
            <nav class="flex -mb-px" aria-label="Onglets">

                <button type="button" data-tab="mouvements"
                    class="tab-btn px-6 py-4 text-sm font-medium text-blue-600 border-b-2 border-blue-600">
                    Mouvements
                </button>

                <button type="button" data-tab="cloture"
                    class="tab-btn px-6 py-4 text-sm font-medium text-gray-500 border-b-2 border-transparent">
                    Clôture
                </button>

                <button type="button" data-tab="historique"
                    class="tab-btn px-6 py-4 text-sm font-medium text-gray-500 border-b-2 border-transparent">
                    Historique
                </button>

            </nav>
        </div>

        {{-- ONGLET MOUVEMENTS --}}
        <div class="p-6" id="tab-mouvements">

            <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        Mouvements de la session
                    </h2>

                    @if($session)
                        <p class="text-sm text-gray-500 mt-1">
                            Caisse : {{ $session->caisse?->nom ?? 'Non renseignée' }}
                        </p>
                    @endif
                </div>

                <a href="{{ route('caisse.mouvements.create') }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5
                            bg-green-600 hover:bg-green-700 text-white text-sm font-medium
                            rounded-lg transition-colors">

                        <svg class="w-5 h-5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>

                        Faire un dépôt
                    </a>

            </div>

            <div class="overflow-x-auto">
                <table class="w-full" id="mouvements-table">

                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mode paiement</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Libellé</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Référence</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Montant</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilisateur</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200" id="mouvements-tbody">

                        @forelse($mouvements as $mouvement)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                                    {{ $mouvement['date'] ? \Carbon\Carbon::parse($mouvement['date'])->format('d/m/Y') : '—' }}
                                </td>

                                <td class="px-6 py-4 text-sm">
                                    @if($mouvement['type'] === 'Encaissement')
                                        <span class="px-2 py-1 rounded-full bg-green-50 text-green-700 text-xs font-medium">
                                            Encaissement
                                        </span>
                                    @else
                                        <span class="px-2 py-1 rounded-full bg-red-50 text-red-700 text-xs font-medium">
                                            Décaissement
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ ucfirst($mouvement['mode_paiement'] ?? '—') }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ $mouvement['libelle'] }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $mouvement['reference'] ?? '—' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-right font-semibold whitespace-nowrap
                                    {{ $mouvement['montant'] >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ number_format($mouvement['montant'], 0, ',', ' ') }} FCFA
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $mouvement['utilisateur'] }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-gray-500">
                                    <p class="font-medium">Aucun mouvement enregistré</p>
                                    <p class="text-sm mt-1">
                                        Les paiements et dépenses de la session apparaîtront ici.
                                    </p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        {{-- ONGLET CLÔTURE --}}
        <div class="p-6 hidden" id="tab-cloture">

            <h2 class="text-lg font-semibold text-gray-900 mb-6">
                Clôture de caisse
            </h2>

            @if($session)

                <div class="max-w-2xl">

                    <div class="bg-gray-50 rounded-lg p-6">

                        <h3 class="text-lg font-medium text-gray-900 mb-4">
                            Récapitulatif de la session
                        </h3>

                        <div class="space-y-4">

                            <div class="flex justify-between">
                                <span class="text-gray-600">Montant d'ouverture</span>
                                <span class="font-semibold">
                                    {{ number_format($montantOuverture, 0, ',', ' ') }} FCFA
                                </span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-600">Total des encaissements</span>
                                <span class="font-semibold text-green-600">
                                    + {{ number_format($totalEncaissements, 0, ',', ' ') }} FCFA
                                </span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-600">Total des décaissements</span>
                                <span class="font-semibold text-red-600">
                                    - {{ number_format($totalDecaissements, 0, ',', ' ') }} FCFA
                                </span>
                            </div>

                            <div class="flex justify-between border-t border-gray-300 pt-4">
                                <span class="font-medium text-gray-700">Montant théorique</span>
                                <span class="font-bold text-blue-600 text-lg">
                                    {{ number_format($montantTheorique, 0, ',', ' ') }} FCFA
                                </span>
                            </div>

                        </div>
                    </div>

                    <div class="mt-4 p-4 bg-blue-50 border border-blue-100 rounded-lg">
                        <p class="text-sm text-blue-800">
                            Le montant théorique est calculé à partir de l'ouverture,
                            des paiements enregistrés et des dépenses validées.
                        </p>
                    </div>

                    <p class="mt-4 text-sm text-gray-500">
                        La clôture définitive doit être effectuée depuis la fonctionnalité
                        de clôture de session.
                    </p>

                </div>

            @else

                <div class="py-12 text-center text-gray-500">
                    <p class="font-medium">Aucune session ouverte</p>
                    <p class="text-sm mt-1">
                        Ouvrez une caisse pour accéder au récapitulatif.
                    </p>
                </div>

            @endif

        </div>

        {{-- ONGLET HISTORIQUE --}}
        <div class="p-6 hidden" id="tab-historique">

            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                Historique des sessions
            </h2>

            <div class="overflow-x-auto">
                <table class="w-full" id="historique-table">

                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Caisse</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ouverture</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Clôture</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Montant ouverture</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Montant réel</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Écart</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilisateur</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-200" id="historique-tbody">

                        @forelse($historique as $ancienneSession)

                            <tr class="hover:bg-gray-50">

                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ $ancienneSession->caisse?->nom ?? '—' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                                    {{ $ancienneSession->date_ouverture?->format('d/m/Y H:i') ?? '—' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                                    {{ $ancienneSession->date_fermeture?->format('d/m/Y H:i') ?? 'En cours' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-right">
                                    {{ number_format($ancienneSession->montant_ouverture, 0, ',', ' ') }} FCFA
                                </td>

                                <td class="px-6 py-4 text-sm text-right">
                                    {{ $ancienneSession->montant_fermeture !== null
                                        ? number_format($ancienneSession->montant_fermeture, 0, ',', ' ') . ' FCFA'
                                        : '—' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-right font-medium
                                    {{ ($ancienneSession->ecart ?? 0) < 0 ? 'text-red-600' : 'text-green-600' }}">
                                    {{ $ancienneSession->ecart !== null
                                        ? number_format($ancienneSession->ecart, 0, ',', ' ') . ' FCFA'
                                        : '—' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-gray-600">
                                    {{ $ancienneSession->utilisateur?->name ?? '—' }}
                                </td>

                                <td class="px-6 py-4 text-sm">
                                    @if($ancienneSession->statut === 'ouverte')
                                        <span class="px-2 py-1 rounded-full bg-green-50 text-green-700 text-xs font-medium">
                                            Ouverte
                                        </span>
                                    @elseif($ancienneSession->statut === 'fermee')
                                        <span class="px-2 py-1 rounded-full bg-gray-100 text-gray-700 text-xs font-medium">
                                            Fermée
                                        </span>
                                    @else
                                        <span class="px-2 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-medium">
                                            Clôturée
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                    Aucune session enregistrée.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
@vite('resources/js/pages/caisse.js')
@endpush
