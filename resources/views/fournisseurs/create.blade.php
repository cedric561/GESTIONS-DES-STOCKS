@extends('layouts.app')

@section('title', 'Nouveau fournisseur')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

    {{-- Header de page --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Nouveau fournisseur</h1>
            <p class="mt-1 text-sm text-gray-600">Renseignez les informations du fournisseur à ajouter</p>
        </div>

        <a href="{{ route('fournisseurs.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour à la liste
        </a>
    </div>

    {{-- Formulaire --}}
    <form id="fournisseur-form" method="POST" action="{{ route('fournisseurs.store') }}" class="space-y-6">
        @csrf

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">

            {{-- Section 1 : Informations principales --}}
            <div class="p-6 sm:p-8">
                <div class="mb-6">
                    <h2 class="text-base font-semibold text-gray-900">Informations principales</h2>
                    <p class="mt-1 text-sm text-gray-500">Champs obligatoires marqués d’un astérisque</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">
                    {{-- Nom --}}
                    <div class="sm:col-span-1">
                        <label for="nom" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Nom du fournisseur <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="nom"
                               name="nom"
                               value="{{ old('nom') }}"
                               required
                               autocomplete="organization"
                               class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow"
                               placeholder="Ex : Société ABC">
                        @error('nom')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Téléphone --}}
                    <div class="sm:col-span-1">
                        <label for="telephone" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Téléphone <span class="text-red-500">*</span>
                        </label>
                        <input type="tel"
                               id="telephone"
                               name="telephone"
                               value="{{ old('telephone') }}"
                               required
                               autocomplete="tel"
                               class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow"
                               placeholder="Ex : +225 07 00 00 00 00">
                        @error('telephone')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="sm:col-span-2">
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Adresse e-mail
                        </label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               autocomplete="email"
                               class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow"
                               placeholder="contact@fournisseur.com">
                        @error('email')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Section 2 : Coordonnées --}}
            <div class="p-6 sm:p-8 border-t border-gray-100 bg-gray-50/50">
                <div class="mb-6">
                    <h2 class="text-base font-semibold text-gray-900">Coordonnées</h2>
                    <p class="mt-1 text-sm text-gray-500">Adresse physique du fournisseur</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">
                    {{-- Adresse --}}
                    <div class="sm:col-span-2">
                        <label for="adresse" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Adresse complète
                        </label>
                        <textarea id="adresse"
                                  name="adresse"
                                  rows="3"
                                  class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400
                                         focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow resize-none"
                                  placeholder="Rue, quartier, immeuble...">{{ old('adresse') }}</textarea>
                        @error('adresse')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Ville --}}
                    <div class="sm:col-span-1">
                        <label for="ville" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Ville
                        </label>
                        <input type="text"
                               id="ville"
                               name="ville"
                               value="{{ old('ville') }}"
                               class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 placeholder-gray-400
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow"
                               placeholder="Ex : Abidjan">
                        @error('ville')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="px-6 sm:px-8 py-5 bg-white border-t border-gray-200 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                <a href="{{ route('fournisseurs.index') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Annuler
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors shadow-sm">
                    Enregistrer le fournisseur
                </button>
            </div>
        </div>
    </form>
</div>
@endsection