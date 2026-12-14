@extends('layouts.app')

@section('title', 'Fermer session #' . $sessionCaisse->id)

@section('content')
<div class="p-6 lg:p-8">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Fermer la session de caisse</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $sessionCaisse->caisse->nom }} ({{ $sessionCaisse->caisse->code }})</p>
        </div>
        <a href="{{ route('sessions-caisse.show', $sessionCaisse) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour
        </a>
    </div>

    <div class="max-w-2xl">
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">Résumé de la session</h2>
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <dt class="text-sm text-gray-500">Ouverture</dt>
                    <dd class="mt-1 text-sm text-gray-900">{{ $sessionCaisse->date_ouverture->format('d/m/Y H:i') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Utilisateur</dt>
                    <dd class="mt-1 text-sm font-medium text-gray-900">{{ $sessionCaisse->utilisateur->name ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Montant d'ouverture</dt>
                    <dd class="mt-1 text-sm font-semibold text-blue-600">{{ number_format($sessionCaisse->montant_ouverture, 0, ',', ' ') }} FCFA</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Total encaissements</dt>
                    <dd class="mt-1 text-sm font-semibold text-green-600">{{ number_format($totalEncaissements, 0, ',', ' ') }} FCFA</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Total décaissements</dt>
                    <dd class="mt-1 text-sm font-semibold text-red-600">{{ number_format($totalDecaissements, 0, ',', ' ') }} FCFA</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Théorique en caisse</dt>
                    <dd class="mt-1 text-sm font-semibold text-blue-600">{{ number_format($montantTheorique, 0, ',', ' ') }} FCFA</dd>
                </div>
            </dl>
        </div>

        <form method="POST" action="{{ route('sessions-caisse.force-fermer', $sessionCaisse) }}" class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            @csrf
            @method('PUT')

            <h2 class="text-lg font-semibold text-gray-900 mb-4">Fermeture de la session</h2>

            <div class="mb-6">
                <label for="montant_fermeture" class="block text-sm font-medium text-gray-700 mb-1">Montant réel en caisse <span class="text-red-500">*</span></label>
                <input type="number" name="montant_fermeture" id="montant_fermeture" value="{{ old('montant_fermeture', $montantTheorique) }}" required step="1" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                @error('montant_fermeture')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-1 text-sm text-gray-500">Montant théorique : {{ number_format($montantTheorique, 0, ',', ' ') }} FCFA</p>
            </div>

            <div class="mb-6">
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes (optionnel)</label>
                <textarea name="notes" id="notes" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Notes sur l'écart, explications..."></textarea>
            </div>

            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <dl class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm text-gray-500">Écart calculé</dt>
                        <dd class="mt-1 font-semibold {{ ($sessionCaisse->montant_fermeture ?? 0) >= $montantTheorique ? 'text-green-600' : 'text-red-600' }}" id="ecart-display">
                            {{ ($sessionCaisse->montant_fermeture ?? $montantTheorique) >= $montantTheorique ? '+' : '' }}{{ number_format(($sessionCaisse->montant_fermeture ?? $montantTheorique) - $montantTheorique, 0, ',', ' ') }} FCFA
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Écart saisi</dt>
                        <dd class="mt-1 font-semibold text-gray-900" id="ecart-saisi">0 FCFA</dd>
                    </div>
                </dl>
            </div>

            <script>
                document.getElementById('montant_fermeture').addEventListener('input', function() {
                    const theorique = {{ $montantTheorique }};
                    const saisi = parseInt(this.value) || 0;
                    const ecart = saisi - theorique;
                    const sign = ecart >= 0 ? '+' : '';
                    document.getElementById('ecart-saisi').textContent = sign + ecart.toLocaleString('fr-FR') + ' FCFA';
                    document.getElementById('ecart-saisi').className = 'mt-1 font-semibold ' + (ecart >= 0 ? 'text-green-600' : 'text-red-600');
                });
            </script>

            <div class="flex justify-end gap-3">
                <a href="{{ route('sessions-caisse.show', $sessionCaisse) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
                    Annuler
                </a>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-lg hover:bg-red-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Fermer la session
                </button>
            </div>
        </form>
    </div>
</div>
@endsection