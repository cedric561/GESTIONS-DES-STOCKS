@extends('layouts.app')

@section('title', 'Détails de la dépense')
@section('page', 'depenses.show')

@section('content')
<div class="p-6 lg:p-8">

    {{-- En-tête --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Détails de la dépense</h1>
            <p class="mt-1 text-sm text-gray-500">
                Dépense {{ $depense->numero ?? '#' . $depense->id }}
            </p>
        </div>

        <a href="{{ route('depenses.edit', $depense->id) }}"
           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">
            Modifier
        </a>
    </div>

    {{-- Message de succès --}}
    @if(session('success'))
        <div class="mb-4 p-3 rounded-lg border border-green-200 bg-green-50 text-green-700 text-sm">
            {{ session('success') }}
        </div>
    @endif

    {{-- Informations --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">

        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-base font-semibold text-gray-900">Informations de la dépense</h2>
        </div>

        <div class="p-6">
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">

                <div>
                    <dt class="text-sm text-gray-500">Numéro</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">
                        {{ $depense->numero ?? '-' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Date de la dépense</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">
                        {{ $depense->date_depense ? $depense->date_depense->format('d/m/Y') : '-' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Libellé</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">
                        {{ $depense->libelle ?? '-' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Boutique</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">
                        {{ $depense->boutique->nom ?? '-' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Montant</dt>
                    <dd class="mt-1 text-lg font-semibold text-red-600">
                        {{ number_format((float) $depense->montant, 0, ',', ' ') }} FCFA
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Mode de paiement</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">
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
                                {{ $depense->mode_paiement ?? '-' }}
                        @endswitch
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Référence</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">
                        {{ $depense->reference ?: '-' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Statut</dt>
                    <dd class="mt-1">
                        @php
                            $statutCouleur = match($depense->statut) {
                                'validee' => 'bg-green-100 text-green-700',
                                'en_attente' => 'bg-yellow-100 text-yellow-700',
                                'rejetee' => 'bg-red-100 text-red-700',
                                default => 'bg-gray-100 text-gray-700',
                            };
                        @endphp

                        <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $statutCouleur }}">
                            {{ ucfirst($depense->statut ?? 'Inconnu') }}
                        </span>
                    </dd>
                </div>

                <div class="md:col-span-2">
                    <dt class="text-sm text-gray-500">Notes</dt>
                    <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line">
                        {{ $depense->notes ?: 'Aucune note' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Enregistrée par</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">
                        {{ $depense->utilisateur->name ?? '-' }}
                    </dd>
                </div>

                <div>
                    <dt class="text-sm text-gray-500">Date de création</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">
                        {{ $depense->created_at ? $depense->created_at->format('d/m/Y à H:i') : '-' }}
                    </dd>
                </div>

            </dl>
        </div>
    </div>

    {{-- Retour --}}
    <div class="mt-6">
        <a href="{{ route('depenses.index') }}"
           class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
            Retour à la liste
        </a>
    </div>

</div>
@endsection