<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Facture {{ $vente->numero }}</title>
    @vite('resources/css/app.css')
    <style>
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; padding: 20px; }
            .page-break { page-break-after: always; }
        }
    </style>
</head>
<body class="font-sans text-gray-900" style="font-size: 12px;">
    <div class="max-w-3xl mx-auto p-6">
        {{-- En-tête entreprise --}}
        <div class="mb-8 border-b-2 border-gray-900 pb-6">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $vente->boutique?->entreprise?->nom ?? 'Mon Entreprise' }}</h1>
                    <p class="text-gray-600">{{ $vente->boutique?->entreprise?->adresse ?? '' }}</p>
                    <p class="text-gray-600">{{ $vente->boutique?->entreprise?->ville ?? '' }} {{ $vente->boutique?->entreprise?->pays ?? '' }}</p>
                    <p class="text-gray-600">Tél : {{ $vente->boutique?->entreprise?->telephone ?? '' }}</p>
                    <p class="text-gray-600">Email : {{ $vente->boutique?->entreprise?->email ?? '' }}</p>
                    @if($vente->boutique?->entreprise?->rcs)
                    <p class="text-gray-600">RCS : {{ $vente->boutique?->entreprise?->rcs }}</p>
                    @endif
                    @if($vente->boutique?->entreprise?->nif)
                    <p class="text-gray-600">NIF : {{ $vente->boutique?->entreprise?->nif }}</p>
                    @endif
                </div>
                <div class="text-right">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">FACTURE</h2>
                    <p class="text-lg font-medium">N° {{ $vente->numero }}</p>
                    <p class="text-gray-600">Du {{ $vente->date_vente?->format('d/m/Y') }}</p>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-300 flex justify-between">
                <div class="w-1/2 pr-4">
                    <p class="font-semibold text-gray-900">{{ $vente->boutique?->nom ?? '' }}</p>
                    <p class="text-gray-600">{{ $vente->boutique?->adresse ?? '' }}</p>
                    <p class="text-gray-600">{{ $vente->boutique?->ville ?? '' }}</p>
                    <p class="text-gray-600">Tél : {{ $vente->boutique?->telephone ?? '' }}</p>
                </div>
                <div class="w-1/2 pl-4 text-right">
                    <p class="font-semibold text-gray-900">Facturer à :</p>
                    <p class="font-medium">{{ $vente->client?->nom ?? 'Client comptoir' }}</p>
                    @if($vente->client?->adresse)
                    <p class="text-gray-600">{{ $vente->client?->adresse }}</p>
                    @endif
                    @if($vente->client?->ville)
                    <p class="text-gray-600">{{ $vente->client?->ville }}</p>
                    @endif
                    @if($vente->client?->telephone)
                    <p class="text-gray-600">Tél : {{ $vente->client?->telephone }}</p>
                    @endif
                    @if($vente->client?->email)
                    <p class="text-gray-600">Email : {{ $vente->client?->email }}</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Informations de la facture --}}
        <div class="mb-6 grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-600">Mode de paiement</p>
                <p class="font-medium">{{ $vente->paiements->first()?->modePaiement?->nom ?? 'Non spécifié' }}</p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600">Statut paiement</p>
                <p class="font-medium capitalize">{{ $vente->statut_paiement ?? $vente->statut }}</p>
            </div>
        </div>

        {{-- Tableau des lignes --}}
        <div class="mb-6">
            <table class="w-full border-collapse border border-gray-400">
                <thead>
                    <tr class="bg-gray-100 border-b-2 border-gray-400">
                        <th class="border border-gray-400 px-3 py-2 text-left text-xs font-semibold uppercase tracking-wider">Produit</th>
                        <th class="border border-gray-400 px-3 py-2 text-right text-xs font-semibold uppercase tracking-wider">Prix unitaire</th>
                        <th class="border border-gray-400 px-3 py-2 text-center text-xs font-semibold uppercase tracking-wider">Qté</th>
                        <th class="border border-gray-400 px-3 py-2 text-center text-xs font-semibold uppercase tracking-wider">Remise %</th>
                        <th class="border border-gray-400 px-3 py-2 text-center text-xs font-semibold uppercase tracking-wider">TVA %</th>
                        <th class="border border-gray-400 px-3 py-2 text-right text-xs font-semibold uppercase tracking-wider">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vente->lignes as $ligne)
                    <tr class="border-b border-gray-300">
                        <td class="border border-gray-300 px-3 py-2">
                            <p class="font-medium">{{ $ligne->produit?->nom ?? 'Produit indisponible' }}</p>
                            @if($ligne->notes)
                            <p class="text-xs text-gray-500">{{ $ligne->notes }}</p>
                            @endif
                        </td>
                        <td class="border border-gray-300 px-3 py-2 text-right">{{ number_format($ligne->prix_unitaire_ht, 0, ',', ' ') }} FCFA</td>
                        <td class="border border-gray-300 px-3 py-2 text-center">{{ number_format($ligne->quantite, fmod((float) $ligne->quantite, 1) ? 2 : 0, ',', ' ') }}</td>
                        <td class="border border-gray-300 px-3 py-2 text-center">{{ number_format($ligne->remise, 2, ',', ' ') }}%</td>
                        <td class="border border-gray-300 px-3 py-2 text-center">{{ number_format($ligne->tva_taux, 2, ',', ' ') }}%</td>
                        <td class="border border-gray-300 px-3 py-2 text-right font-medium">{{ number_format($ligne->total_ligne, 0, ',', ' ') }} FCFA</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Totaux --}}
        <div class="mb-8">
            <table class="w-full max-w-xs ml-auto border-collapse">
                <tr>
                    <td class="border border-gray-300 px-3 py-2 text-left text-sm text-gray-600">Sous-total HT</td>
                    <td class="border border-gray-300 px-3 py-2 text-right font-medium">{{ number_format($vente->subtotal ?? $vente->lignes->sum('total_ht'), 0, ',', ' ') }} FCFA</td>
                </tr>
                <tr>
                    <td class="border border-gray-300 px-3 py-2 text-left text-sm text-gray-600">Total remise</td>
                    <td class="border border-gray-300 px-3 py-2 text-right text-red-600 font-medium">- {{ number_format($vente->total_discount ?? $vente->lignes->sum(function($l) { return $l->quantite * $l->prix_unitaire_ht * $l->remise / 100; }), 0, ',', ' ') }} FCFA</td>
                </tr>
                <tr>
                    <td class="border border-gray-300 px-3 py-2 text-left text-sm text-gray-600">Total TVA</td>
                    <td class="border border-gray-300 px-3 py-2 text-right font-medium">{{ number_format($vente->tax_amount ?? $vente->lignes->sum('total_tva'), 0, ',', ' ') }} FCFA</td>
                </tr>
                <tr class="bg-gray-100 border-t-2 border-gray-400">
                    <td class="border border-gray-300 px-3 py-2 text-left text-lg font-bold">Total TTC</td>
                    <td class="border border-gray-300 px-3 py-2 text-right text-lg font-bold text-blue-900">{{ number_format($vente->grand_total ?? $vente->lignes->sum('total_ligne'), 0, ',', ' ') }} FCFA</td>
                </tr>
            </table>
        </div>

        {{-- Paiements --}}
        @if($vente->paiements->count() > 0)
        <div class="mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-3 border-b border-gray-300 pb-1">Paiements effectués</h3>
            <table class="w-full border-collapse border border-gray-400">
                <thead>
                    <tr class="bg-gray-100 border-b border-gray-400">
                        <th class="border border-gray-400 px-3 py-2 text-left text-xs font-semibold uppercase tracking-wider">Date</th>
                        <th class="border border-gray-400 px-3 py-2 text-left text-xs font-semibold uppercase tracking-wider">Mode</th>
                        <th class="border border-gray-400 px-3 py-2 text-right text-xs font-semibold uppercase tracking-wider">Montant</th>
                        <th class="border border-gray-400 px-3 py-2 text-left text-xs font-semibold uppercase tracking-wider">Référence</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($vente->paiements as $paiement)
                    <tr class="border-b border-gray-300">
                        <td class="border border-gray-300 px-3 py-2">{{ $paiement->created_at?->format('d/m/Y H:i') }}</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $paiement->modePaiement?->nom ?? '—' }}</td>
                        <td class="border border-gray-300 px-3 py-2 text-right">{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</td>
                        <td class="border border-gray-300 px-3 py-2">{{ $paiement->reference ?? '—' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif

        {{-- Notes --}}
        @if($vente->notes)
        <div class="mb-6 p-4 bg-gray-50 border border-gray-300 rounded">
            <p class="font-semibold text-gray-900 mb-1">Notes :</p>
            <p class="text-gray-700">{{ $vente->notes }}</p>
        </div>
        @endif

        {{-- Pied de page --}}
        <div class="mt-10 pt-4 border-t border-gray-400 text-center text-sm text-gray-600">
            <p>Merci pour votre confiance</p>
            <p class="mt-2">Document généré le {{ now()->format('d/m/Y à H:i') }}</p>
        </div>

        {{-- Bouton impression (masqué à l'impression) --}}
        <div class="no-print mt-6 text-center">
            <button onclick="window.print()" class="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Imprimer la facture
            </button>
        </div>
    </div>
</body>
</html>
