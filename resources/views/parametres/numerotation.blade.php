@extends('layouts.app')

@section('title', 'Numérotation Documents')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Numérotation Documents</h1>
            <p class="text-gray-600 mt-1">Configurer les préfixes et compteurs pour chaque type de document</p>
        </div>
        <a href="{{ route('parametres.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
            Retour
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <form method="POST" action="{{ route('parametres.numerotation.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            @foreach(['vente' => 'Ventes', 'achat' => 'Achats', 'bon_livraison' => 'Bons de livraison', 'bon_commande' => 'Bons de commande', 'facture' => 'Factures', 'credit_client' => 'Crédits clients', 'credit_fournisseur' => 'Crédits fournisseurs', 'caisse' => 'Mouvements caisse', 'depense' => 'Dépenses'] as $key => $label)
            <div class="border-b border-gray-200 pb-6 last:border-0 last:pb-0">
                <h3 class="text-lg font-medium text-gray-900 mb-3">{{ $label }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Préfixe</label>
                        <input type="text" name="prefixe_{{ $key }}" value="{{ $numerotation[$key]['prefixe'] ?? strtoupper(substr($key, 0, 3)) }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Compteur actuel</label>
                        <input type="number" name="compteur_{{ $key }}" value="{{ $numerotation[$key]['compteur'] ?? 1 }}" min="1" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Longueur (zéros)</label>
                        <input type="number" name="longueur_{{ $key }}" value="{{ $numerotation[$key]['longueur'] ?? 6 }}" min="3" max="10" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div class="flex items-end">
                        <div class="w-full">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Aperçu</label>
                            <div class="bg-gray-50 border border-gray-300 rounded-lg px-3 py-2 font-mono text-gray-900">
                                {{ ($numerotation[$key]['prefixe'] ?? strtoupper(substr($key, 0, 3))) }}-{{ str_pad($numerotation[$key]['compteur'] ?? 1, $numerotation[$key]['longueur'] ?? 6, '0', STR_PAD_LEFT) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            <div class="flex justify-end pt-4 border-t border-gray-200">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>

    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <h3 class="font-medium text-yellow-800 mb-2">Rappels</h3>
        <ul class="text-sm text-yellow-700 space-y-1 list-disc list-inside">
            <li>Le compteur s'incrémente automatiquement à chaque création de document</li>
            <li>La longueur définit le nombre de chiffres (ex: 6 = 000001, 000002...)</li>
            <li>Le préfixe peut contenir l'année : <code class="bg-yellow-100 px-1 rounded">VEN-2024-</code> donnera <code class="bg-yellow-100 px-1 rounded">VEN-2024-000001</code></li>
            <li>Attention : modifier un compteur en cours d'année peut créer des doublons</li>
        </ul>
    </div>
</div>
@endsection