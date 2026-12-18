@extends('layouts.app')

@section('title', 'Nouvelle boutique')

@section('content')

<div class="p-6 lg:p-8">

    {{-- En-tête --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-semibold text-gray-900">
                Nouvelle boutique
            </h1>

            <p class="mt-1 text-sm text-gray-600">
                Ajouter une boutique
            </p>
        </div>

        <a href="{{ route('boutiques.index') }}"
           class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg">
            Retour
        </a>

    </div>


    {{-- Formulaire --}}
    <form
        id="boutique-form"
        action="{{ route('boutiques.store') }}"
        method="POST"
        class="bg-white rounded-lg border border-gray-200 shadow-sm max-w-xl mx-auto"
    >

        @csrf

        {{-- Erreurs --}}
        @if($errors->any())
            <div class="m-6 p-4 bg-red-50 text-red-700 rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- Informations --}}
        <div class="p-6">

            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                Informations générales
            </h2>

            <div>
                <label for="nom" class="block text-sm font-medium text-gray-700 mb-1">
                    Nom de la boutique <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="nom"
                    name="nom"
                    value="{{ old('nom') }}"
                    required
                    maxlength="255"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                >
            </div>

        </div>


        {{-- Adresse --}}
        <div class="p-6 border-t border-gray-200">

            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                Adresse
            </h2>

            <div class="space-y-4">

                <div>
                    <label for="adresse" class="block text-sm font-medium text-gray-700 mb-1">
                        Adresse
                    </label>

                    <textarea
                        id="adresse"
                        name="adresse"
                        rows="2"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                    >{{ old('adresse') }}</textarea>
                </div>


                <div>
                    <label for="ville" class="block text-sm font-medium text-gray-700 mb-1">
                        Ville
                    </label>

                    <input
                        type="text"
                        id="ville"
                        name="ville"
                        value="{{ old('ville') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                    >
                </div>

            </div>

        </div>


        {{-- Options --}}
        <div class="p-6 border-t border-gray-200">

            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                Horaires & Options
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <label for="statut" class="block text-sm font-medium text-gray-700 mb-1">
                        Statut
                    </label>

                    <select
                        id="statut"
                        name="statut"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                    >

                        <option value="actif" {{ old('statut', 'actif') == 'actif' ? 'selected' : '' }}>
                            Actif
                        </option>

                        <option value="inactif" {{ old('statut') == 'inactif' ? 'selected' : '' }}>
                            Inactif
                        </option>

                    </select>
                </div>


                <div>
                    <label for="est_principale" class="block text-sm font-medium text-gray-700 mb-1">
                        Boutique principale
                    </label>

                    <select
                        id="est_principale"
                        name="est_principale"
                        class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm"
                    >

                        <option value="0" {{ old('est_principale', '0') == '0' ? 'selected' : '' }}>
                            Non
                        </option>

                        <option value="1" {{ old('est_principale') == '1' ? 'selected' : '' }}>
                            Oui
                        </option>

                    </select>
                </div>

            </div>

        </div>


        {{-- Boutons --}}
        <div class="p-6 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">

            <a href="{{ route('boutiques.index') }}"
               class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg">
                Annuler
            </a>

            <button
                type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
            >
                Enregistrer
            </button>

        </div>

    </form>

</div>

@endsection