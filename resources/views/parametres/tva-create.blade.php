@extends('layouts.app')

@section('title', 'Nouveau Taux TVA')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Nouveau Taux TVA</h1>
            <p class="text-gray-600 mt-1">Créer un nouveau taux de TVA</p>
        </div>
        <a href="{{ route('parametres.tva') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
            Retour
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <form method="POST" action="{{ route('parametres.tva.store') }}" class="space-y-6">
            @csrf

            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b border-gray-200">Informations du taux</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Code <span class="text-red-500">*</span></label>
                        <input type="text" name="code" value="{{ old('code') }}" placeholder="TVA20" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono uppercase">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Libellé <span class="text-red-500">*</span></label>
                        <input type="text" name="libelle" value="{{ old('libelle') }}" placeholder="TVA 20%" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Taux (%) <span class="text-red-500">*</span></label>
                        <input type="number" name="taux" value="{{ old('taux', 20) }}" step="0.01" min="0" max="100" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                        <select name="type" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="normal" {{ old('type') == 'normal' ? 'selected' : '' }}>Normal</option>
                            <option value="reduit" {{ old('type') == 'reduit' ? 'selected' : '' }}>Réduit</option>
                            <option value="particulier" {{ old('type') == 'particulier' ? 'selected' : '' }}>Particulier</option>
                        </select>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="actif" id="actif" {{ old('actif', true) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <label for="actif" class="ml-2 text-sm text-gray-700">Actif</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="est_defaut_vente" id="est_defaut_vente" {{ old('est_defaut_vente') ? 'checked' : '' }} class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <label for="est_defaut_vente" class="ml-2 text-sm text-gray-700">TVA par défaut (ventes)</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="est_defaut_achat" id="est_defaut_achat" {{ old('est_defaut_achat') ? 'checked' : '' }} class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <label for="est_defaut_achat" class="ml-2 text-sm text-gray-700">TVA par défaut (achats)</label>
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-200">
                <a href="{{ route('parametres.tva') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium mr-3">
                    Annuler
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    Créer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection