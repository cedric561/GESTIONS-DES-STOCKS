@extends('layouts.app')

@section('title', 'Nouveau mouvement de caisse')

@section('content')
<div class="p-6 lg:p-8">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Nouveau mouvement de caisse</h1>
            @if($caisse)
                <p class="mt-1 text-sm text-gray-600">{{ $caisse->nom }} ({{ $caisse->code }})</p>
            @else
                <p class="mt-1 text-sm text-gray-600">Aucune caisse sélectionnée</p>
            @endif
        </div>
        @if($caisse)
            <a href="{{ route('caisse.mouvements', $caisse) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
        @else
            <a href="{{ route('caisse.mouvements') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
        @endif
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour
        </a>
    </div>

    @if(!$session)
        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-6 w-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-yellow-800">Aucune session ouverte</h3>
                    <div class="mt-2 text-sm text-yellow-700">
                        <p>Vous devez ouvrir une session de caisse avant d'enregistrer un mouvement.</p>
                        @if(count($caissesOuvertes) > 0)
                        <div class="mt-2">
                            <p class="text-sm text-yellow-700">Voici les caisses qui ont une session ouverte :</p>
                            <ul class="list-disc pl-5 space-y-1 text-sm text-yellow-700">
                                @foreach($caissesOuvertes as $c)
                                    <li><a href="{{ route('caisse.mouvements.create', $c) }}" class="hover text-yellow-300">{{ $c->nom }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        @endif
                        @if(count($caissesOuvertes) === 0)
                        <p class="mt-2 text-sm text-yellow-700">Aucune caisse n'a de session ouverte pour le moment.</p>
                        @endif
                        <a href="{{ route('caisse.mouvements.create') }}" class="mt-2 inline-flex items-center px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-lg hover:bg-yellow-700 transition-colors">
                            Retour au formulaire
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <form method="POST" action="{{ route('caisse.mouvements.store', $caisse) }}" class="max-w-2xl">
            @csrf

            <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 mb-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Informations du mouvement</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type de mouvement <span class="text-red-500">*</span></label>
                        <select name="type" id="type" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Sélectionner...</option>
                            <option value="Vente" @if(old('type') === 'Vente') selected @endif>Vente (Encaissement)</option>
                            <option value="Paiement" @if(old('type') === 'Paiement') selected @endif>Paiement fournisseur (Décaissement)</option>
                            <option value="Retrait" @if(old('type') === 'Retrait') selected @endif>Retrait espèces (Décaissement)</option>
                            <option value="Depot" @if(old('type') === 'Depot') selected @endif>Dépôt espèces (Encaissement)</option>
                            <option value="Autre" @if(old('type') === 'Autre') selected @endif>Autre</option>
                        </select>
                        @error('type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="mode_paiement" class="block text-sm font-medium text-gray-700 mb-1">Mode de paiement</label>
                        <select name="mode_paiement" id="mode_paiement" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Sélectionner...</option>
                            <option value="Especes" @if(old('mode_paiement') === 'Especes') selected @endif>Espèces</option>
                            <option value="Cheque" @if(old('mode_paiement') === 'Cheque') selected @endif>Chèque</option>
                            <option value="Virement" @if(old('mode_paiement') === 'Virement') selected @endif>Virement</option>
                            <option value="Mobile" @if(old('mode_paiement') === 'Mobile') selected @endif>Mobile Money</option>
                            <option value="Carte" @if(old('mode_paiement') === 'Carte') selected @endif>Carte bancaire</option>
                        </select>
                        @error('mode_paiement')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="libelle" class="block text-sm font-medium text-gray-700 mb-1">Libellé <span class="text-red-500">*</span></label>
                        <input type="text" name="libelle" id="libelle" value="{{ old('libelle') }}" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Ex: Vente n°001, Paiement facture F-2024-001, Retrait pour achat fournitures...">
                        @error('libelle')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="reference" class="block text-sm font-medium text-gray-700 mb-1">Référence</label>
                        <input type="text" name="reference" id="reference" value="{{ old('reference') }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Numéro de facture, bon de commande, référence interne...">
                        @error('reference')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="montant" class="block text-sm font-medium text-gray-700 mb-1">Montant <span class="text-red-500">*</span></label>
                        <input type="number" name="montant" id="montant" value="{{ old('montant') }}" required step="1" min="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Montant en FCFA">
                        @error('montant')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="date_mouvement" class="block text-sm font-medium text-gray-700 mb-1">Date du mouvement</label>
                        <input type="datetime-local" name="date_mouvement" id="date_mouvement" value="{{ old('date_mouvement', now()->format('Y-m-d\TH:i')) }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('date_mouvement')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('caisse.mouvements', $caisse) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    Annuler
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Enregistrer
                </button>
            </div>
        </form>
    @endif
</div>
@endsection