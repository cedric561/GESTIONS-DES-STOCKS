@extends('layouts.app')

@section('title', 'Import Produits')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Import de Produits</h1>
        <p class="text-gray-600 mt-1">Importez des produits depuis un fichier Excel ou CSV</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
            <h3 class="font-medium text-blue-900 mb-2">Formats supportés</h3>
            <ul class="text-sm text-blue-800 space-y-1">
                <li>• <strong>Excel (.xlsx, .xls)</strong> - Recommandé</li>
                <li>• <strong>CSV (.csv)</strong> - Séparateur virgule ou point-virgule</li>
                <li>• Taille maximale : 10 MB</li>
            </ul>
        </div>

        <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
            <h3 class="font-medium text-yellow-900 mb-2">Colonnes attendues</h3>
            <div class="text-sm text-yellow-800">
                <code class="bg-white px-2 py-1 rounded">nom</code> (requis),
                <code class="bg-white px-2 py-1 rounded">code</code>,
                <code class="bg-white px-2 py-1 rounded">code_barre</code>,
                <code class="bg-white px-2 py-1 rounded">prix_achat</code>,
                <code class="bg-white px-2 py-1 rounded">prix_vente</code>,
                <code class="bg-white px-2 py-1 rounded">tva_taux</code>,
                <code class="bg-white px-2 py-1 rounded">categorie</code>,
                <code class="bg-white px-2 py-1 rounded">marque</code>,
                <code class="bg-white px-2 py-1 rounded">unite</code>,
                <code class="bg-white px-2 py-1 rounded">seuil_alerte</code>,
                <code class="bg-white px-2 py-1 rounded">description</code>
            </div>
        </div>

        <form action="{{ route('produits.import.process') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label for="file" class="block text-sm font-medium text-gray-700 mb-2">Fichier à importer</label>
                <div class="relative">
                    <input type="file" name="file" id="file" accept=".xlsx,.xls,.csv" required
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-300 rounded-lg p-2">
                </div>
                @error('file')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center space-x-4">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    Importer
                </button>
                <a href="{{ route('produits.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
                    Annuler
                </a>
            </div>
        </form>

        <div class="mt-8 pt-6 border-t border-gray-200">
            <h3 class="font-medium text-gray-900 mb-3">Télécharger un modèle</h3>
            <a href="{{ route('produits.export') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium text-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Télécharger le modèle Excel
            </a>
        </div>
    </div>
</div>
@endsection