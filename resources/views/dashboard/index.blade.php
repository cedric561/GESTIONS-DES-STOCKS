@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('pageTitle', 'Tableau de bord')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-8">
        <h1 class="text-2xl font-semibold text-slate-900">Tableau de bord</h1>
        <p class="mt-1 text-sm text-slate-600">Vue d'ensemble de votre activité</p>
    </div>

    {{-- Pass chart data to JS --}}
    <script>
        window.dashboardSalesLabels = @json($salesChartLabels);
        window.dashboardSalesData = @json($salesChartData);
    </script>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8" id="stats-cards">
        {{-- CA Jour --}}
        <x-stat-card
            title="Chiffre d'affaires (jour)"
            :value="number_format($stats['ventes_jour'], 0, ',', ' ') . ' FCFA'"
            bgColor="bg-blue-100 dark:bg-blue-900/30"
            iconColor="text-blue-600 dark:text-blue-400"
            :trend="12"
            trendPeriod="vs hier"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </x-stat-card>

        {{-- Ventes du jour --}}
        <x-stat-card
            title="Ventes du jour"
            :value="$stats['nb_ventes_jour'] ?? $stats['ventes_jour']"
            bgColor="bg-green-100 dark:bg-green-900/30"
            iconColor="text-green-600 dark:text-green-400"
            :trend="5"
            trendPeriod="vs hier"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
        </x-stat-card>

        {{-- Stock faible --}}
        <x-stat-card
            title="Produits en alerte"
            :value="$stats['alertes_stock']"
            bgColor="bg-yellow-100 dark:bg-yellow-900/30"
            iconColor="text-yellow-600 dark:text-yellow-400"
            :trend="$stats['alertes_stock'] > 0 ? -1 * $stats['alertes_stock'] : 0"
            trendPeriod="À vérifier"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
            </svg>
        </x-stat-card>

        {{-- Crédits clients --}}
        <x-stat-card
            title="CA du mois"
            :value="number_format($stats['ventes_mois'], 0, ',', ' ') . ' FCFA'"
            bgColor="bg-purple-100 dark:bg-purple-900/30"
            iconColor="text-purple-600 dark:text-purple-400"
            :trend="8"
            trendPeriod="vs mois dernier"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
        </x-stat-card>
    </div>

    {{-- Sales Chart --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        {{-- Chart Area --}}
        <div class="lg:col-span-2 bg-white rounded-lg border border-slate-200 shadow-sm">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Activité des ventes (7 derniers jours)</h2>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-slate-500">Mois actuel</span>
                </div>
            </div>
            <div class="p-6">
                <div id="sales-chart" class="h-72"></div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="space-y-3">
            <a href="{{ route('ventes.create') }}" class="block bg-white rounded-lg border border-slate-200 p-5 shadow-sm hover:border-blue-300 hover:shadow-md transition-all group flex items-center gap-4">
                <div class="p-3 bg-blue-100 rounded-lg group-hover:bg-blue-200 transition-colors">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-900 group-hover:text-blue-600 transition-colors">Nouvelle vente</h3>
                    <p class="text-sm text-slate-500">Créer une facture</p>
                </div>
            </a>

            <a href="{{ route('produits.create') }}" class="block bg-white rounded-lg border border-slate-200 p-5 shadow-sm hover:border-blue-300 hover:shadow-md transition-all group flex items-center gap-4">
                <div class="p-3 bg-green-100 rounded-lg group-hover:bg-green-200 transition-colors">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-900 group-hover:text-blue-600 transition-colors">Nouveau produit</h3>
                    <p class="text-sm text-slate-500">Ajouter au catalogue</p>
                </div>
            </a>

            <a href="{{ route('reapprovisionnement.index') }}" class="block bg-white rounded-lg border border-slate-200 p-5 shadow-sm hover:border-blue-300 hover:shadow-md transition-all group flex items-center gap-4">
                <div class="p-3 bg-yellow-100 rounded-lg group-hover:bg-yellow-200 transition-colors">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-900 group-hover:text-blue-600 transition-colors">Réapprovisionnement</h3>
                    <p class="text-sm text-slate-500">Bon de commande</p>
                </div>
            </a>

            <a href="{{ route('clients.create') }}" class="block bg-white rounded-lg border border-slate-200 p-5 shadow-sm hover:border-blue-300 hover:shadow-md transition-all group flex items-center gap-4">
                <div class="p-3 bg-purple-100 rounded-lg group-hover:bg-purple-200 transition-colors">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-semibold text-slate-900 group-hover:text-blue-600 transition-colors">Nouveau client</h3>
                    <p class="text-sm text-slate-500">Ajouter un client</p>
                </div>
            </a>
        </div>
    </div>

    {{-- Recent Activity & Charts --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- Recent Sales --}}
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Dernières ventes</h2>
                <a href="{{ route('ventes.index') }}" class="text-sm text-blue-600 hover:text-blue-700">Voir tout</a>
            </div>
            <div class="divide-y divide-slate-200" id="recent-ventes">
                @if($recentSales->isEmpty())
                    <div class="px-6 py-8 text-center text-slate-500">
                        <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p class="mt-2">Aucune vente récente</p>
                    </div>
                @else
                    @foreach($recentSales as $vente)
                        <div class="px-6 py-4 hover:bg-slate-50 transition-colors flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="p-2 bg-blue-100 rounded-lg">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-medium text-slate-900">{{ $vente->numero }}</p>
                                    <p class="text-sm text-slate-500">{{ $vente->client_nom ?? 'Client walk-in' }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-slate-900">{{ number_format($vente->total_ttc, 0, ',', ' ') }} FCFA</p>
                                <p class="text-xs text-slate-500">{{ $vente->created_at->format('d/m H:i') }}</p>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        {{-- Stock Alerts --}}
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Alertes stock</h2>
                <a href="{{ route('stock.alertes') }}" class="text-sm text-blue-600 hover:text-blue-700">Voir tout</a>
            </div>
            <div class="divide-y divide-slate-200" id="stock-alertes">
                @if($lowStockProducts->isEmpty())
                    <div class="px-6 py-8 text-center text-slate-500">
                        <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <p class="mt-2">Aucune alerte stock</p>
                    </div>
                @else
                    @foreach($lowStockProducts as $product)
                        <div class="px-6 py-4 hover:bg-slate-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-slate-900">{{ $product->nom }}</p>
                                    <p class="text-sm text-slate-500">Seuil: {{ $product->seuil_alerte }} {{ $product->unite }}</p>
                                </div>
                                <span class="px-2 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">
                                    {{ $product->quantite }} {{ $product->unite }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    {{-- Credit & Cash Overview --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Caisse --}}
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">État de caisse</h2>
                <a href="{{ route('caisse.index') }}" class="text-sm text-blue-600 hover:text-blue-700">Gérer</a>
            </div>
            <div class="p-6" id="caisse-overview">
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 bg-slate-50 rounded-lg">
                        <p class="text-sm text-slate-600">Statut</p>
                        <p class="text-lg font-bold {{ $stats['caisse_ouvert'] ? 'text-green-600' : 'text-red-600' }}">
                            {{ $stats['caisse_ouvert'] ? 'Ouverte' : 'Fermée' }}
                        </p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-lg">
                        <p class="text-sm text-slate-600">Valeur stock</p>
                        <p class="text-lg font-bold text-slate-900">{{ number_format($stats['valeur_stock'], 0, ',', ' ') }} FCFA</p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-lg">
                        <p class="text-sm text-slate-600">CA du mois</p>
                        <p class="text-lg font-bold text-green-600">{{ number_format($stats['ventes_mois'], 0, ',', ' ') }} FCFA</p>
                    </div>
                    <div class="p-4 bg-slate-50 rounded-lg">
                        <p class="text-sm text-slate-600">Factures en attente</p>
                        <p class="text-lg font-bold text-slate-900">{{ $stats['factures_en_attente'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Top Products --}}
        <div class="bg-white rounded-lg border border-slate-200 shadow-sm">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-slate-900">Top produits (mois)</h2>
                <a href="{{ route('ventes.index') }}" class="text-sm text-blue-600 hover:text-blue-700">Voir tout</a>
            </div>
            <div class="divide-y divide-slate-200" id="top-products">
                @if($topProducts->isEmpty())
                    <div class="px-6 py-8 text-center text-slate-500">
                        <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <p class="mt-2">Aucune vente ce mois</p>
                    </div>
                @else
                    @foreach($topProducts as $index => $product)
                        <div class="px-6 py-4 hover:bg-slate-50 transition-colors flex items-center gap-4">
                            <span class="w-8 h-8 rounded-full bg-blue-100 text-blue-600 font-semibold flex items-center justify-center text-sm">
                                {{ $index + 1 }}
                            </span>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-slate-900 truncate">{{ $product->nom }}</p>
                                <p class="text-sm text-slate-500">{{ $product->total_qte }} vendus • {{ number_format($product->total_ca, 0, ',', ' ') }} FCFA</p>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/pages/dashboard.js') }}" defer></script>
@endpush