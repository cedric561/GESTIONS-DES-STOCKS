@extends('layouts.app')

@section('title', 'Dépenses')
@section('page', 'depenses.index')

@section('content')
<div class="p-6 lg:p-8">

    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Dépenses</h1>
            <p class="mt-1 text-sm text-gray-600">Gestion des dépenses et charges</p>
        </div>

        <a href="{{ route('depenses.create') }}"
           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
            Nouvelle dépense
        </a>
    </div>

    {{-- Filtres --}}
    <div class="bg-white rounded-lg border border-gray-200 p-4 mb-6 shadow-sm">
        <form method="GET" action="{{ route('depenses.index') }}"
              class="grid grid-cols-1 sm:grid-cols-3 gap-4">

            <div>
                <label for="filter-date-debut" class="block text-sm font-medium text-gray-700 mb-1">
                    Date début
                </label>
                <input type="date" id="filter-date-debut" name="date_debut"
                       value="{{ request('date_debut') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

            <div>
                <label for="filter-date-fin" class="block text-sm font-medium text-gray-700 mb-1">
                    Date fin
                </label>
                <input type="date" id="filter-date-fin" name="date_fin"
                       value="{{ request('date_fin') }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
            </div>

            <div class="flex items-end">
                <button type="submit"
                        class="w-full px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    Filtrer
                </button>
            </div>
        </form>
    </div>

    {{-- Statistiques --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">

        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-600">Total dépenses</p>
            <p class="text-2xl font-bold text-red-600">
                {{ number_format((float) $statTotal, 0, ',', ' ') }} FCFA
            </p>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-600">Ce mois</p>
            <p class="text-2xl font-bold text-gray-900">
                {{ number_format((float) $statMois, 0, ',', ' ') }} FCFA
            </p>
        </div>

        <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
            <p class="text-sm text-gray-600">Nombre de dépenses</p>
            <p class="text-2xl font-bold text-gray-900">
                {{ $statCount }}
            </p>
        </div>

    </div>

    {{-- Tableau --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">

            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Libellé</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Boutique</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Montant</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mode paiement</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse ($depenses as $depense)
                        <tr class="hover:bg-gray-50 transition-colors">

                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $depense->date_depense->format('d/m/Y') }}
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $depense->libelle }}
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-700">
                                {{ $depense->boutique->nom ?? 'Non renseignée' }}
                            </td>

                            <td class="px-6 py-4 text-sm font-semibold text-right text-red-600">
                                {{ number_format((float) $depense->montant, 0, ',', ' ') }} FCFA
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-700">
                                @switch($depense->mode_paiement)
                                    @case('especes')
                                        Espèces
                                        @break
                                    @case('mobile_money')
                                        Mobile Money
                                        @break
                                    @case('carte_bancaire')
                                        Carte bancaire
                                        @break
                                    @case('virement')
                                        Virement
                                        @break
                                    @case('cheque')
                                        Chèque
                                        @break
                                    @default
                                        {{ $depense->mode_paiement }}
                                @endswitch
                            </td>

                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('depenses.edit', $depense->id) }}"
                                   data-edit-depense="{{ $depense->id }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm mr-3">
                                    Modifier
                                </a>

                                <button type="button"
                                        data-delete-depense="{{ $depense->id }}"
                                        class="text-red-600 hover:text-red-800 text-sm">
                                    Supprimer
                                </button>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                Aucune dépense enregistrée.
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-gray-200">
            {{ $depenses->links() }}
        </div>
    </div>

</div>
@endsection

@push('scripts')
    @vite('resources/js/pages/depenses.js')
@endpush