@extends('layouts.app')

@section('title', 'Crédits clients')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

    {{-- Header --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Crédits clients</h1>
            <p class="mt-1 text-sm text-gray-600">Suivi des comptes clients et échéances</p>
        </div>

        <a href="{{ route('credits-client.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nouveau crédit
        </a>
    </div>

    {{-- Tableau --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200">
            <h2 class="text-base font-semibold text-gray-900">Liste des crédits</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Client</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Boutique</th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Montant</th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Reste à payer</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Échéance</th>
                        <th class="px-5 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-5 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse ($credits as $credit)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-4 text-sm text-gray-500">
                                #{{ $credit->id }}
                            </td>

                            <td class="px-5 py-4 text-sm font-medium text-gray-900">
                                {{ $credit->client->nom ?? '-' }}
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600">
                                {{ $credit->boutique->nom ?? '-' }}
                            </td>

                           <td class="px-5 py-4 text-sm text-gray-900 text-right whitespace-nowrap">
                                {{ number_format($credit->montant_initial, 0, ',', ' ') }} FCFA
                            </td>

                           <td class="px-5 py-4 text-sm font-medium text-right whitespace-nowrap
                                {{ $credit->montant_restant > 0 ? 'text-red-600' : 'text-green-600' }}">
                                {{ number_format($credit->montant_restant, 0, ',', ' ') }} FCFA
                            </td>

                            <td class="px-5 py-4 text-sm text-gray-600 whitespace-nowrap">
                                {{ $credit->date_echeance ? $credit->date_echeance->format('d/m/Y') : '-' }}
                            </td>

                            <td class="px-5 py-4">
                                @php
                                    $statusClasses = match($credit->statut) {
                                        'solde'     => 'bg-green-100 text-green-800',
                                        'en_retard' => 'bg-red-100 text-red-800',
                                        'partiel'   => 'bg-amber-100 text-amber-800',
                                        'en_cours'  => 'bg-blue-100 text-blue-800',
                                        default     => 'bg-gray-100 text-gray-800',
                                    };
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $statusClasses }}">
                                    {{ ucfirst(str_replace('_', ' ', $credit->statut)) }}
                                </span>
                            </td>

                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('credits-client.show', $credit) }}"
                                       class="inline-flex items-center justify-center w-8 h-8 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors"
                                       title="Voir">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    <a href="{{ route('credits-client.edit', $credit) }}"
                                       class="inline-flex items-center justify-center w-8 h-8 text-amber-600 hover:bg-amber-50 rounded-lg transition-colors"
                                       title="Modifier">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <p class="mt-3 text-sm font-medium text-gray-900">Aucun crédit client trouvé</p>
                                    <p class="mt-1 text-sm text-gray-500">Commencez par créer un nouveau crédit.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($credits->hasPages())
            <div class="px-5 py-4 border-t border-gray-200 bg-gray-50/50">
                {{ $credits->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
