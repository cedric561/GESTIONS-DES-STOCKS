@extends('layouts.app')

@section('title', 'Crédit client #' . $creditClient->id)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

    {{-- Header --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Crédit client #{{ $creditClient->id }}</h1>
            <p class="mt-1 text-sm text-gray-600">Détails et historique des paiements</p>
        </div>

        <div class="flex items-center gap-3">
            @if($creditClient->montant_restant > 0)
                <button type="button"
                        onclick="document.getElementById('paiement-modal').classList.remove('hidden')"
                        class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition-colors">
                    + Enregistrer un paiement
                </button>
            @endif

            <a href="{{ route('credits-client.edit', $creditClient) }}"
                   class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-amber-600 rounded-lg hover:bg-amber-700">
                Modifier
            </a>



            <a href="{{ route('credits-client.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                Retour
            </a>
        </div>
    </div>

    {{-- Messages flash --}}
    @if(session('success'))
        <div class="mb-6 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Montant total</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">
                {{ number_format($creditClient->montant_initial, 0, ',', ' ') }} FCFA
            </p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Reste à payer</p>
            <p class="mt-2 text-2xl font-bold {{ $creditClient->montant_restant > 0 ? 'text-red-600' : 'text-green-600' }}">
                {{ number_format($creditClient->montant_restant, 0, ',', ' ') }} FCFA
            </p>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Statut</p>
            <div class="mt-2">
                @php
                    $statusClasses = match($creditClient->statut) {
                        'solde'     => 'bg-green-100 text-green-800',
                        'en_retard' => 'bg-red-100 text-red-800',
                        'partiel'   => 'bg-amber-100 text-amber-800',
                        default     => 'bg-blue-100 text-blue-800',
                    };
                @endphp
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ $statusClasses }}">
                    {{ ucfirst(str_replace('_', ' ', $creditClient->statut)) }}
                </span>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
            <p class="text-sm font-medium text-gray-500">Échéance</p>
            <p class="mt-2 text-2xl font-bold text-gray-900">
                {{ $creditClient->date_echeance?->format('d/m/Y') ?? '-' }}
            </p>
        </div>
    </div>

    {{-- Informations --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm mb-6">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="font-semibold text-gray-900">Informations</h2>
        </div>
        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-500">Client</p>
                <p class="font-medium text-gray-900">{{ $creditClient->client->nom ?? '-' }}</p>
            </div>
            <div>
                <p class="text-gray-500">Boutique</p>
                <p class="font-medium text-gray-900">{{ $creditClient->boutique->nom ?? '-' }}</p>
            </div>
            <div>
                <p class="text-gray-500">Vente liée</p>
                <p class="font-medium text-gray-900">
                    {{ $creditClient->vente ? 'Vente #' . $creditClient->vente->id : '-' }}
                </p>
            </div>
            <div>
                <p class="text-gray-500">Notes</p>
                <p class="font-medium text-gray-900">{{ $creditClient->notes ?? '-' }}</p>
            </div>
        </div>
    </div>

    {{-- Historique des paiements --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="font-semibold text-gray-900">Historique des paiements</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Montant</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Mode</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($creditClient->paiements as $paiement)
                        <tr>
                            <td class="px-5 py-3 text-sm text-gray-900">
                                {{ $paiement->date_paiement ? \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') : '-' }}                            
                            </td>
                            <td class="px-5 py-3 text-sm font-medium text-right text-gray-900">
                                {{ number_format($paiement->montant, 0, ',', ' ') }} FCFA
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-600">
                                {{ $paiement->mode_paiement ?? '-' }}
                            </td>
                            <td class="px-5 py-3 text-sm text-gray-600">
                                {{ $paiement->notes ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-gray-500">
                                Aucun paiement enregistré pour ce crédit.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ========== MODAL PAIEMENT ========== --}}
<div id="paiement-modal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        {{-- Overlay --}}
        <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75"
             onclick="document.getElementById('paiement-modal').classList.add('hidden')"></div>

        {{-- Modal --}}
        <div class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-2xl">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-semibold text-gray-900">Enregistrer un paiement</h3>
                <button type="button"
                        onclick="document.getElementById('paiement-modal').classList.add('hidden')"
                        class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form action="{{ route('credits-client.paiement.store', $creditClient) }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Montant (FCFA) <span class="text-red-500">*</span></label>
                    <input type="number"
                           name="montant"
                           min="1"
                           max="{{ $creditClient->montant_restant }}"
                           step="1"
                           required
                           value="{{ old('montant') }}"
                           class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Max : {{ number_format($creditClient->montant_restant, 0, ',', ' ') }} FCFA">
                    @error('montant')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date du paiement <span class="text-red-500">*</span></label>
                    <input type="date"
                           name="date_paiement"
                           required
                           value="{{ old('date_paiement', now()->format('Y-m-d')) }}"
                           class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mode de paiement</label>
                    <select name="mode_paiement"
                            class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Sélectionner</option>
                        <option value="Espèces">Espèces</option>
                        <option value="Mobile Money">Mobile Money</option>
                        <option value="Virement">Virement</option>
                        <option value="Chèque">Chèque</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Notes</label>
                    <textarea name="notes"
                              rows="2"
                              class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                              placeholder="Référence, commentaire...">{{ old('notes') }}</textarea>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button"
                            onclick="document.getElementById('paiement-modal').classList.add('hidden')"
                            class="px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                        Annuler
                    </button>
                    <button type="submit"
                            class="px-4 py-2.5 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">
                        Enregistrer le paiement
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
