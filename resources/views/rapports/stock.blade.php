@extends('layouts.app')

@section('title', 'Rapport de Stock')

@section('content')

<style>
    @media print {
        @page {
            size: landscape;
            margin: 12mm;
        }

        body {
            background: white !important;
            color: #111827 !important;
        }

        .no-print {
            display: none !important;
        }

        .print-container {
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .print-card {
            box-shadow: none !important;
            border: 1px solid #d1d5db !important;
            break-inside: avoid;
        }

        .print-stats {
            display: grid !important;
            grid-template-columns: repeat(4, 1fr) !important;
        }

        table {
            width: 100% !important;
            border-collapse: collapse !important;
        }

        thead {
            display: table-header-group;
        }

        tr {
            break-inside: avoid;
        }

        th, td {
            border: 1px solid #d1d5db !important;
            padding: 8px !important;
            font-size: 10px !important;
            color: #111827 !important;
        }

        th {
            background: #f3f4f6 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .print-title {
            display: block !important;
        }

        .rounded-full {
            border-radius: 4px !important;
        }
    }

    .print-title {
        display: none;
    }
</style>

<div class="max-w-7xl mx-auto print-container">

    {{-- En-tête --}}
    <div class="mb-6 flex items-center justify-between no-print">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Rapport de Stock</h1>
            <p class="text-gray-600 mt-1">État des stocks, alertes et valorisation</p>
        </div>

        <a href="{{ route('rapports.index') }}"
           class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
            Retour
        </a>
    </div>

    {{-- En-tête réservé à l'impression --}}
    <div class="print-title mb-6">
        <h1 class="text-2xl font-bold text-gray-900">RAPPORT DE STOCK</h1>
        <p class="text-sm text-gray-600 mt-1">
            État des stocks, alertes et valorisation
        </p>
        <p class="text-sm text-gray-600 mt-1">
            Date d'impression : {{ now()->format('d/m/Y à H:i') }}
        </p>

        @if(request('filtre') === 'alerte')
            <p class="text-sm mt-1">Filtre appliqué : Produits en alerte</p>
        @elseif(request('filtre') === 'rupture')
            <p class="text-sm mt-1">Filtre appliqué : Produits en rupture</p>
        @endif
    </div>

    {{-- Filtres --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6 no-print">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Boutique
                </label>

                <select name="boutique_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Toutes</option>

                    @foreach($boutiques ?? [] as $boutique)
                        <option value="{{ $boutique->id }}"
                            {{ request('boutique_id') == $boutique->id ? 'selected' : '' }}>
                            {{ $boutique->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Filtre
                </label>

                <select name="filtre"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Tous</option>
                    <option value="alerte" {{ request('filtre') === 'alerte' ? 'selected' : '' }}>
                        Seuil d'alerte
                    </option>
                    <option value="rupture" {{ request('filtre') === 'rupture' ? 'selected' : '' }}>
                        Rupture
                    </option>
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit"
                        class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    Filtrer
                </button>
            </div>

        </form>
    </div>

    {{-- Statistiques --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6 print-stats">

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 print-card">
            <p class="text-sm text-gray-500">Produits en stock</p>
            <p class="text-2xl font-bold text-gray-900">
                {{ $nbProduitsStock ?? 0 }}
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 print-card">
            <p class="text-sm text-gray-500">Valorisation stock (HT)</p>
            <p class="text-2xl font-bold text-gray-900">
                {{ number_format((float) ($valorisationHt ?? 0), 0, ',', ' ') }} FCFA
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 print-card">
            <p class="text-sm text-gray-500">Produits en alerte</p>
            <p class="text-2xl font-bold text-red-600">
                {{ $nbAlerte ?? 0 }}
            </p>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 print-card">
            <p class="text-sm text-gray-500">Produits en rupture</p>
            <p class="text-2xl font-bold text-red-600">
                {{ $nbRupture ?? 0 }}
            </p>
        </div>

    </div>

    {{-- Tableau des stocks --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 print-card">

        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-medium text-gray-900">
                Détail des stocks
            </h2>

            <div class="flex items-center gap-2 no-print">

                <a href="{{ route('rapports.stock.pdf', request()->query()) }}"
                class="inline-flex items-center gap-2 px-3 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-4 h-4"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M12 16V4m0 12l-4-4m4 4l4-4M4 20h16"/>
                    </svg>

                    Télécharger le PDF
                </a>

                <form action="{{ route('rapports.export') }}" method="POST">
                    @csrf
                    <input type="hidden" name="type" value="stock">

                    <button type="submit"
                            class="px-3 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm">
                        Exporter
                    </button>
                </form>

            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">

                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Produit
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Boutique
                        </th>

                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                            Quantité
                        </th>

                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                            Seuil
                        </th>

                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                            Prix achat
                        </th>

                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                            Valorisation
                        </th>

                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                            Statut
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($stocks ?? [] as $stockItem)

                        <tr class="hover:bg-gray-50">

                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ $stockItem->produit->nom ?? 'Produit inconnu' }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ $stockItem->boutique->nom ?? '-' }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-900 text-right">
                                {{ number_format((float) $stockItem->quantite, 2, ',', ' ') }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-900 text-right">
                                {{ $stockItem->produit->seuil_alerte ?? 0 }}
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-900 text-right">
                                {{ number_format((float) ($stockItem->produit->prix_achat ?? 0), 0, ',', ' ') }} FCFA
                            </td>

                            <td class="px-4 py-3 text-sm text-gray-900 text-right">
                                {{ number_format(
                                    (float) $stockItem->quantite * (float) ($stockItem->produit->prix_achat ?? 0),
                                    0,
                                    ',',
                                    ' '
                                ) }} FCFA
                            </td>

                            <td class="px-4 py-3">

                                @php
                                    $seuil = (float) ($stockItem->produit->seuil_alerte ?? 0);
                                    $quantite = (float) $stockItem->quantite;

                                    $statut = 'Normal';
                                    $class = 'bg-green-100 text-green-800';

                                    if ($quantite <= 0) {
                                        $statut = 'Rupture';
                                        $class = 'bg-red-100 text-red-800';
                                    } elseif ($quantite <= $seuil) {
                                        $statut = 'Alerte';
                                        $class = 'bg-yellow-100 text-yellow-800';
                                    }
                                @endphp

                                <span class="px-2 py-1 text-xs rounded-full {{ $class }}">
                                    {{ $statut }}
                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                Aucun stock trouvé.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        <div class="p-4 border-t border-gray-200 no-print">
            @if(isset($stocks) && $stocks instanceof \Illuminate\Contracts\Pagination\Paginator)
                {{ $stocks->links() }}
            @endif
        </div>

    </div>

    {{-- Pied de page réservé à l'impression --}}
    <div class="print-title mt-6 text-center text-xs text-gray-500">
        Document généré par le système de gestion de stock.
    </div>

</div>
@endsection