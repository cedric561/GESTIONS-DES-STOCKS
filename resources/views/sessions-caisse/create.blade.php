@extends('layouts.app')

@section('title', 'Créer une session de caisse')

@section('content')
<div class="p-6 lg:p-8">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Créer une session de caisse</h1>
            <p class="mt-1 text-sm text-gray-600">Sélectionnez une caisse ouverte et le montant de départ</p>
        </div>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 mb-6">
        <form method="POST" action="{{ route('caisse.sessions.store') }}">
            @csrf

            <div class="mb-4">
                <label for="caisse_id" class="block text-sm font-medium text-gray-700 mb-1">Caisse</label>
                <select name="caisse_id" id="caisse_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Sélectionnez une caisse</option>
                    @foreach($caisses as $caisse)
                        <option value="{{ $caisse->id }}" {{ request('caisse_id') == $caisse->id ? 'selected' : '' }}>{{ $caisse->nom }} ({{ $caisse->code }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="montant_ouverture" class="block text-sm font-medium text-gray-700 mb-1">Montant d'ouverture <span class="text-red-500">*</span></label>
                <input type="number" name="montant_ouverture" id="montant_ouverture" required step="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>

            <div class="mb-4">
                <label for="observations" class="block text-sm font-medium text-gray-700 mb-1">Notes (optionnel)</label>
                <textarea name="observations" id="observations" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Notes sur l'ouverture..."></textarea>
            </div>

            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <p class="text-sm text-gray-600">Seule une caisse <strong>fermée</strong> peut avoir une session ouverte. Assurez-vous que la caisse sélectionnée n'a pas déjà une session ouverte.</p>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('caisse.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    Annuler
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Créer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection