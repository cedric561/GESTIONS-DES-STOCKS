@extends('layouts.app')

@section('title', 'Ouvrir session - ' . $caisse->nom)

@section('content')
<div class="p-6 lg:p-8">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Ouvrir une session de caisse</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $caisse->nom }} ({{ $caisse->code }}) - {{ $caisse->boutique->nom }}</p>
        </div>
        <a href="{{ route('caisse.show', $caisse) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour
        </a>
    </div>

    <div class="max-w-2xl">
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <form method="POST" action="{{ route('caisse.storeOuverture', $caisse) }}" class="space-y-6">
                @csrf

                <div>
                    <label for="montant_ouverture" class="block text-sm font-medium text-gray-700">Montant d'ouverture <span class="text-red-500">*</span></label>
                    <div class="mt-1 relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-500">FCFA</span>
                        <input type="number" name="montant_ouverture" id="montant_ouverture" value="{{ old('montant_ouverture', 0) }}" step="1" min="0" class="mt-1 block w-full pl-10 pr-4 py-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" required>
                    </div>
                    @error('montant_ouverture')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="observations" class="block text-sm font-medium text-gray-700">Observations</label>
                    <textarea name="observations" id="observations" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ old('observations') }}</textarea>
                    @error('observations')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-sm text-gray-600">
                        <strong>Note :</strong> Le montant d'ouverture correspond à la somme d'argent physiquement présente dans la caisse au moment de l'ouverture. Ce montant servira de base pour le calcul de l'écart lors de la clôture.
                    </p>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('caisse.show', $caisse) }}" class="px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">Annuler</a>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Ouvrir la session
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection