@extends('layouts.app')

@section('title', 'Nouveau produit')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 lg:py-8">

    {{-- Header de page --}}
    <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Nouveau produit</h1>
            <p class="mt-1 text-sm text-gray-600">Ajouter un produit au catalogue</p>
        </div>

        <a href="{{ route('produits.index') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors shadow-sm">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Retour à la liste
        </a>
    </div>

    {{-- Formulaire --}}
    <form id="produit-form"
          action="{{ route('produits.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-6">
        @csrf
        @if ($errors->any())
            <div class="rounded-lg bg-red-50 border border-red-200 p-4 text-sm text-red-700">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">

            {{-- Section 1 : Informations principales --}}
            <div class="p-6 sm:p-8">
                <div class="mb-6">
                    <h2 class="text-base font-semibold text-gray-900">Informations principales</h2>
                    <p class="mt-1 text-sm text-gray-500">Champs obligatoires marqués d’un astérisque</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-5">
                    {{-- Nom --}}
                    {{-- Sélection de la boutique --}}
                    <div class="sm:col-span-2">
                        <label for="boutique_id"
                            class="block text-sm font-medium text-gray-700 mb-1.5">
                            Boutique
                            <span class="text-red-500">*</span>
                        </label>

                        <select
                            id="boutique_id"
                            name="boutique_id"
                            required
                            class="block w-full rounded-lg border border-gray-300
                                px-3.5 py-2.5 text-sm text-gray-900
                                focus:outline-none focus:ring-2 focus:ring-blue-500
                                @error('boutique_id') border-red-500 @enderror">

                            <option value="">-- Sélectionner une boutique --</option>

                            @foreach($boutiques as $boutique)
                                <option value="{{ $boutique->id }}"
                                    {{ old('boutique_id') == $boutique->id ? 'selected' : '' }}>
                                    {{ $boutique->nom }}
                                </option>
                            @endforeach

                        </select>

                        @error('boutique_id')
                            <p class="mt-1.5 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    <div>
                        <label for="nom" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Nom du produit <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               id="nom"
                               name="nom"
                               value="{{ old('nom') }}"
                               required
                               class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow
                                      @error('nom') border-red-500 @enderror"
                               placeholder="Ex : Riz 25kg">
                        @error('nom')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Référence --}}
                    <div>
                        <label for="reference" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Référence
                        </label>
                        <input type="text"
                               id="reference"
                               name="reference"
                               value="{{ old('reference') }}"
                               class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow
                                      @error('reference') border-red-500 @enderror"
                               placeholder="Ex : RIZ-25KG">
                        @error('reference')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Unité de mesure --}}
                    <div class="sm:col-span-2">
                        <label for="unite" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Unité de mesure <span class="text-red-500">*</span>
                        </label>

                        <select id="unite"
                                name="unite"
                                required
                                class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                            <option value="">Sélectionner une unité</option>

                            <option value="kg" {{ old('unite') == 'kg' ? 'selected' : '' }}>Kilogramme (kg)</option>
                            <option value="g" {{ old('unite') == 'g' ? 'selected' : '' }}>Gramme (g)</option>
                            <option value="L" {{ old('unite') == 'L' ? 'selected' : '' }}>Litre (L)</option>
                            <option value="mL" {{ old('unite') == 'mL' ? 'selected' : '' }}>Millilitre (mL)</option>
                            <option value="pc" {{ old('unite') == 'pc' ? 'selected' : '' }}>Pièce (pc)</option>
                            <option value="carton" {{ old('unite') == 'carton' ? 'selected' : '' }}>Carton</option>
                            <option value="sac" {{ old('unite') == 'sac' ? 'selected' : '' }}>Sac</option>
                            <option value="boite" {{ old('unite') == 'boite' ? 'selected' : '' }}>Boîte</option>
                            <option value="paquet" {{ old('unite') == 'paquet' ? 'selected' : '' }}>Paquet</option>
                            <option value="m" {{ old('unite') == 'm' ? 'selected' : '' }}>Mètre (m)</option>

                        </select>

                        @error('unite')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Section 2 : Description & Image --}}
            <div class="p-6 sm:p-8 border-t border-gray-100 bg-gray-50/40">
                <div class="mb-6">
                    <h2 class="text-base font-semibold text-gray-900">Description et image</h2>
                    <p class="mt-1 text-sm text-gray-500">Informations complémentaires et visuel du produit</p>
                </div>

                <div class="grid grid-cols-1 gap-y-5">
                    {{-- Description --}}
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Description
                        </label>
                        <textarea id="description"
                                  name="description"
                                  rows="3"
                                  class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900
                                         focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow resize-none
                                         @error('description') border-red-500 @enderror"
                                  placeholder="Description courte du produit...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Image --}}
                    <div>
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Image du produit
                        </label>
                        <input type="file"
                               id="image"
                               name="image"
                               accept="image/*"
                               class="block w-full text-sm text-gray-600
                                      file:mr-4 file:py-2.5 file:px-4
                                      file:rounded-lg file:border-0
                                      file:text-sm file:font-medium
                                      file:bg-blue-50 file:text-blue-700
                                      hover:file:bg-blue-100
                                      border border-gray-300 rounded-lg
                                      focus:outline-none focus:ring-2 focus:ring-blue-500
                                      @error('image') border-red-500 @enderror">
                        @error('image')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Section 3 : Prix et stocks --}}
            <div class="p-6 sm:p-8 border-t border-gray-100">
                <div class="mb-6">
                    <h2 class="text-base font-semibold text-gray-900">Prix et stocks</h2>
                    <p class="mt-1 text-sm text-gray-500">Tarification et gestion des quantités</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-6 gap-y-5">
                    {{-- Prix d'achat --}}
                    <div>
                        <label for="prix_achat" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Prix d'achat (FCFA)
                        </label>
                        <input type="number"
                               id="prix_achat"
                               name="prix_achat"
                               step="1"
                               min="0"
                               value="{{ old('prix_achat', 0) }}"
                               class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow
                                      @error('prix_achat') border-red-500 @enderror">
                        @error('prix_achat')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                        <div>
                            <label for="tva_taux" class="block text-sm font-medium text-gray-700 mb-1.5">TVA (%)</label>
                            <input type="number" id="tva_taux" name="tva_taux" step="0.01" min="0" max="100"
                                value="{{ old('tva_taux', 18) }}"
                                class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('tva_taux') border-red-500 @enderror">
                            @error('tva_taux')
                                <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    {{-- Prix de vente --}}
                    <div>
                        <label for="prix_vente" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Prix de vente (FCFA) <span class="text-red-500">*</span>
                        </label>
                        <input type="number"
                               id="prix_vente"
                               name="prix_vente"
                               step="1"
                               min="1"
                               value="{{ old('prix_vente') }}"
                               required
                               class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow
                                      @error('prix_vente') border-red-500 @enderror">
                        @error('prix_vente')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Stock initial --}}
                    <div>
                        <label for="stock_disponible" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Stock initial
                        </label>
                        <input type="number"
                               id="stock_disponible"
                               name="stock_disponible"
                               step="1"
                               min="0"
                               value="{{ old('stock_disponible', 0) }}"
                               class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow
                                      @error('stock_disponible') border-red-500 @enderror">
                        @error('stock_disponible')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Seuil d'alerte --}}
                    <div>
                        <label for="seuil_alerte" class="block text-sm font-medium text-gray-700 mb-1.5">
                            Seuil d'alerte
                        </label>
                        <input type="number"
                               id="seuil_alerte"
                               name="seuil_alerte"
                               step="1"
                               min="0"
                               value="{{ old('seuil_alerte', 5) }}"
                               class="block w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900
                                      focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-shadow
                                      @error('seuil_alerte') border-red-500 @enderror">
                        @error('seuil_alerte')
                            <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Section 4 : Options --}}
            <div class="p-6 sm:p-8 border-t border-gray-100 bg-gray-50/40">
                <div class="mb-5">
                    <h2 class="text-base font-semibold text-gray-900">Options</h2>
                    <p class="mt-1 text-sm text-gray-500">Comportement du produit dans le système</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <label class="relative flex items-start gap-3 p-4 rounded-lg border border-gray-200 bg-white cursor-pointer hover:border-blue-300 transition-colors">
                       <input type="hidden" name="gerez_stock" value="0">
                        <input type="checkbox" id="gerez_stock" name="gerez_stock" value="1"
                            {{ old('gerez_stock', true) ? 'checked' : '' }} ...>
                        <div>
                            <span class="block text-sm font-medium text-gray-900">Gérer le stock</span>
                            <span class="block text-xs text-gray-500 mt-0.5">Suivre les quantités disponibles</span>
                        </div>
                    </label>

                    <label class="relative flex items-start gap-3 p-4 rounded-lg border border-gray-200 bg-white cursor-pointer hover:border-blue-300 transition-colors">
                        <input type="hidden" name="est_service" value="0">
                        <input type="checkbox" id="est_service" name="est_service" value="1"
                            {{ old('est_service', false) ? 'checked' : '' }} ...>

                        <div>
                            <span class="block text-sm font-medium text-gray-900">Est un service</span>
                            <span class="block text-xs text-gray-500 mt-0.5">Pas de gestion de stock physique</span>
                        </div>
                    </label>

                    <label class="relative flex items-start gap-3 p-4 rounded-lg border border-gray-200 bg-white cursor-pointer hover:border-blue-300 transition-colors">
                       <input type="hidden" name="actif" value="0">
                        <input type="checkbox" id="actif" name="actif" value="1"
                            {{ old('actif', true) ? 'checked' : '' }} ...>
                        <div>
                            <span class="block text-sm font-medium text-gray-900">Produit actif</span>
                            <span class="block text-xs text-gray-500 mt-0.5">Visible et vendable</span>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Actions --}}
            <div class="px-6 sm:px-8 py-5 bg-white border-t border-gray-200 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                <a href="{{ route('produits.index') }}"
                   class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                    Annuler
                </a>

                <button type="submit"
                        class="inline-flex items-center justify-center px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors shadow-sm">
                    Enregistrer le produit
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
