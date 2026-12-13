@extends('layouts.app')

@section('title', 'Modifier le mode de paiement')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Modifier le mode de paiement</h1>
            <p class="mt-1 text-sm text-gray-600">Mettez à jour les informations du mode de paiement</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('modes-paiement.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
        </div>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <form method="POST" action="{{ route('modes-paiement.update', $modePaiement->id) }}">
            @method('PUT')
            @csrf

            <div class="p-6 border-b border-gray-200">
                <h2 class="text-lg font-semibold text-gray-900">Informations générales</h2>
            </div>

            <div class="p-6 space-y-6">
                {{-- Nom --}}
                <div>
                    <label for="nom" class="block text-sm font-medium text-gray-700 mb-1">Nom <span class="text-red-500">*</span></label>
                    <input type="text"
                           id="nom"
                           name="nom"
                           value="{{ old('nom', $modePaiement->nom) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 sm:text-sm {{ $errors->has('nom') ? 'border-red-500 focus:ring-red-500 focus:border-red-500' : '' }}"
                           required>
                    @error('nom')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea id="description"
                              name="description"
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500 sm:text-sm">{{ old('description', $modePaiement->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Statut --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                    <div class="flex items-center">
                        <input type="checkbox"
                               id="actif"
                               name="actif"
                               value="1"
                               {{ old('actif', $modePaiement->actif) ? 'checked' : '' }}
                               class="h-4 w-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500 focus:ring-2">
                        <label for="actif" class="ml-2 block text-sm text-gray-900">Actif</label>
                    </div>
                </div>
            </div>

            <div class="p-6 bg-gray-50 border-t border-gray-200 rounded-b-lg flex flex-wrap gap-3 justify-end">
                <a href="{{ route('modes-paiement.index') }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-100 transition-colors">
                    Annuler
                </a>
                <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-primary-600 text-white text-sm font-medium rounded-lg hover:bg-primary-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection