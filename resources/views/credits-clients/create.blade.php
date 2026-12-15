@extends('layouts.app')

@section('title', 'Nouveau crédit client')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

    {{-- Header --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Nouveau crédit client</h1>
            <p class="mt-1 text-sm text-gray-600">Enregistrer un crédit accordé à un client</p>
        </div>

        <a href="{{ route('credits-client.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour
        </a>
    </div>

    {{-- Formulaire --}}
    <form action="{{ route('credits-client.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">

            {{-- Section principale --}}
            <div class="p-6 sm:p-8">
                <div class="mb-6">
                    <h2 class="text-base font-semibold text-gray-900">Informations du crédit</h2>
                    <p class="mt-1 text-sm text-gray-500">Champs obligatoires marqués d’un astérisque</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">

                    {{-- Client --}}
                    <div class="sm:col-span-1">
                        <label for="client_id" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Client <span class="text-red-500">*</span>
                        </label>
                        <select id="client_id"
                                name="client_id"
                                required
                                class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900
                                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow
                                       @error('client_id') border-red-500 @enderror">
                            <option value="">Sélectionner un client</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                    {{ $client->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Boutique --}}
                    <div class="sm:col-span-1">
                        <label for="boutique_id" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Boutique <span class="text-red-500">*</span>
                        </label>
                        <select id="boutique_id"
                                name="boutique_id"
                                required
                                class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900
                                       focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow
                                       @error('boutique_id') border-red-500 @enderror">
                            <option value="">Sélectionner une boutique</option>
                            @foreach($boutiques as $boutique)
                                <option value="{{ $boutique->id }}" {{ old('boutique_id') == $boutique->id ? 'selected' : '' }}>
                                    {{ $boutique->nom }}
                                </option>
                            @endforeach
                        </select>
                        @error('boutique_id')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Montant --}}
                    <div class="sm:col-span-1">
                        <label for="montant" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Montant (FCFA) <span class="text-red-500">*</span>
                        </label>
                        <input type="number"
                               id="montant"
                               name="montant"
                               step="1"
                               min="1"
                               value="{{ old('montant') }}"
                               required
                               class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow
                                      @error('montant') border-red-500 @enderror"
                               placeholder="Ex : 50000">
                        @error('montant')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Date d'échéance --}}
                    <div class="sm:col-span-1">
                        <label for="date_echeance" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Date d'échéance <span class="text-red-500">*</span>
                        </label>
                        <input type="date"
                               id="date_echeance"
                               name="date_echeance"
                               value="{{ old('date_echeance') }}"
                               required
                               class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow
                                      @error('date_echeance') border-red-500 @enderror">
                        @error('date_echeance')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="sm:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Description
                        </label>
                        <textarea id="description"
                                  name="description"
                                  rows="3"
                                  class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900
                                         focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow resize-none
                                         @error('description') border-red-500 @enderror"
                                  placeholder="Motif du crédit, notes éventuelles...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Actions --}}
            <div class="px-6 sm:px-8 py-5 bg-gray-50 border-t border-gray-200 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                <a href="{{ route('credits-client.index') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Annuler
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors shadow-sm">
                    Enregistrer le crédit
                </button>
            </div>
        </div>
    </form>
</div>
@endsection