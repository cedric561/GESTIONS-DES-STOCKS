@extends('layouts.app')

@section('title', 'Fermer session - ' . $caisse->nom)

@section('content')
<div class="p-6 lg:p-8">
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Fermer la session de caisse</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $caisse->nom }} ({{ $caisse->code }}) - Session du {{ $session->date_ouverture->format('d/m/Y H:i') }}</p>
        </div>
        <a href="{{ route('caisse.show', $caisse) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour
        </a>
    </div>

    <div class="max-w-3xl">
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
            <form method="POST" action="{{ route('caisse.storeFermeture', $caisse) }}" class="space-y-6">
                @csrf

                <div class="bg-gray-50 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Récapitulatif de la session</h3>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <dt class="text-sm text-gray-500">Montant d'ouverture</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">{{ number_format($session->montant_ouverture, 0, ',', ' ') }} FCFA</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Total encaissements</dt>
                            <dd class="mt-1 text-lg font-semibold text-green-600">{{ number_format($session->paiements->sum('montant') ?? 0, 0, ',', ' ') }} FCFA</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Total décaissements</dt>
                            <dd class="mt-1 text-lg font-semibold text-red-600">{{ number_format($session->depenses->sum('montant') ?? 0, 0, ',', ' ') }} FCFA</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500">Montant théorique</dt>
                            <dd class="mt-1 text-lg font-semibold text-blue-600">{{ number_format($montantTheorique, 0, ',', ' ') }} FCFA</dd>
                        </div>
                    </dl>
                </div>

                <div>
                    <label for="montant_fermeture" class="block text-sm font-medium text-gray-700">Montant réel compté <span class="text-red-500">*</span></label>
                    <div class="mt-1 relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-500">FCFA</span>
                        <input type="number" name="montant_fermeture" id="montant_fermeture" value="{{ old('montant_fermeture', $montantTheorique) }}" step="1" min="0" class="mt-1 block w-full pl-10 pr-4 py-2 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm" required>
                    </div>
                    <p class="mt-1 text-sm text-gray-500">Montant théorique suggéré : {{ number_format($montantTheorique, 0, ',', ' ') }} FCFA</p>
                    @error('montant_fermeture')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div id="ecart-display" class="bg-gray-50 rounded-lg p-4">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-medium text-gray-700">Écart</span>
                        <span id="ecart-value" class="text-xl font-bold {{ $montantTheorique >= (old('montant_fermeture', $montantTheorique)) ? 'text-red-600' : (old('montant_fermeture', $montantTheorique) > $montantTheorique ? 'text-green-600' : 'text-gray-900') }}">
                            {{ number_format((old('montant_fermeture', $montantTheorique) - $montantTheorique), 0, ',', ' ') }} FCFA
                        </span>
                    </div>
                </div>

                <div>
                    <label for="observations" class="block text-sm font-medium text-gray-700">Observations</label>
                    <textarea name="observations" id="observations" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">{{ old('observations', $session->observations) }}</textarea>
                    @error('observations')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <a href="{{ route('caisse.show', $caisse) }}" class="px-4 py-2 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 transition-colors">Annuler</a>
                    <button type="submit" class="px-4 py-2 bg-orange-600 text-white text-sm font-medium rounded-lg hover:bg-orange-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        Fermer la session
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.getElementById('montant_fermeture').addEventListener('input', function() {
    const montantReel = parseFloat(this.value) || 0;
    const montantTheorique = {{ $montantTheorique }};
    const ecart = montantReel - montantTheorique;

    const ecartEl = document.getElementById('ecart-value');
    ecartEl.textContent = ecart.toLocaleString('fr-FR') + ' FCFA';
    ecartEl.className = 'text-xl font-bold ' + (ecart < 0 ? 'text-red-600' : (ecart > 0 ? 'text-green-600' : 'text-gray-900'));
});
</script>
@endpush