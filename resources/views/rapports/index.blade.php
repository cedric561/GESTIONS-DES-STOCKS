@extends('layouts.app')

@section('title', 'Tableau de Bord Rapports')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Rapports & Analyses</h1>
        <p class="text-gray-600 mt-1">Visualisez et exportez vos données commerciales</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <a href="{{ route('rapports.ventes') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:border-blue-300 hover:shadow-md transition">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="font-medium text-gray-900">Ventes</h3>
                    <p class="text-sm text-gray-500">Chiffre d'affaires, tickets, panier moyen</p>
                </div>
            </div>
        </a>

        <a href="{{ route('rapports.stock') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:border-green-300 hover:shadow-md transition">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="font-medium text-gray-900">Stock</h3>
                    <p class="text-sm text-gray-500">État des stocks, alertes, valorisation</p>
                </div>
            </div>
        </a>

        <a href="{{ route('rapports.caisse') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:border-yellow-300 hover:shadow-md transition">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="font-medium text-gray-900">Caisse</h3>
                    <p class="text-sm text-gray-500">Sessions, dépôts, retraits, écarts</p>
                </div>
            </div>
        </a>

        <a href="{{ route('rapports.depenses') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:border-red-300 hover:shadow-md transition">
            <div class="flex items-center">
                <div class="p-3 bg-red-100 rounded-lg">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="font-medium text-gray-900">Dépenses</h3>
                    <p class="text-sm text-gray-500">Par catégorie, période, fournisseur</p>
                </div>
            </div>
        </a>

        <a href="{{ route('rapports.credits-client') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:border-purple-300 hover:shadow-md transition">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="font-medium text-gray-900">Crédits Clients</h3>
                    <p class="text-sm text-gray-500">Encours, échéances, relances</p>
                </div>
            </div>
        </a>

        <a href="{{ route('rapports.credits-fournisseur') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:border-indigo-300 hover:shadow-md transition">
            <div class="flex items-center">
                <div class="p-3 bg-indigo-100 rounded-lg">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="font-medium text-gray-900">Crédits Fournisseurs</h3>
                    <p class="text-sm text-gray-500">Dettes, échéances, lettrés</p>
                </div>
            </div>
        </a>

        <a href="{{ route('rapports.clients') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:border-teal-300 hover:shadow-md transition">
            <div class="flex items-center">
                <div class="p-3 bg-teal-100 rounded-lg">
                    <svg class="w-6 h-6 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="font-medium text-gray-900">Clients</h3>
                    <p class="text-sm text-gray-500">Top clients, fréquence, CA</p>
                </div>
            </div>
        </a>

        <a href="{{ route('rapports.fournisseurs') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:border-orange-300 hover:shadow-md transition">
            <div class="flex items-center">
                <div class="p-3 bg-orange-100 rounded-lg">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="font-medium text-gray-900">Fournisseurs</h3>
                    <p class="text-sm text-gray-500">Achats, délais, performance</p>
                </div>
            </div>
        </a>

        <a href="{{ route('rapports.produits') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:border-pink-300 hover:shadow-md transition">
            <div class="flex items-center">
                <div class="p-3 bg-pink-100 rounded-lg">
                    <svg class="w-6 h-6 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="font-medium text-gray-900">Produits</h3>
                    <p class="text-sm text-gray-500">Ventes, marges, rotation</p>
                </div>
            </div>
        </a>

        <a href="{{ route('rapports.marges') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:border-emerald-300 hover:shadow-md transition">
            <div class="flex items-center">
                <div class="p-3 bg-emerald-100 rounded-lg">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="font-medium text-gray-900">Marges</h3>
                    <p class="text-sm text-gray-500">Analyse de rentabilité détaillée</p>
                </div>
            </div>
        </a>

        <a href="{{ route('rapports.top-produits') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:border-cyan-300 hover:shadow-md transition">
            <div class="flex items-center">
                <div class="p-3 bg-cyan-100 rounded-lg">
                    <svg class="w-6 h-6 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="font-medium text-gray-900">Top Produits</h3>
                    <p class="text-sm text-gray-500">Meilleures ventes, rotation</p>
                </div>
            </div>
        </a>

        <a href="{{ route('rapports.top-clients') }}" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:border-violet-300 hover:shadow-md transition">
            <div class="flex items-center">
                <div class="p-3 bg-violet-100 rounded-lg">
                    <svg class="w-6 h-6 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h3 class="font-medium text-gray-900">Top Clients</h3>
                    <p class="text-sm text-gray-500">Plus gros acheteurs, fidélité</p>
                </div>
            </div>
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="text-lg font-medium text-gray-900 mb-4">Actions rapides</h2>
        <div class="flex flex-wrap gap-4">
            <form action="{{ route('rapports.generate') }}" method="POST" class="inline">
                @csrf
                <select name="type" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="ventes">Rapport des ventes</option>
                    <option value="stock">Rapport de stock</option>
                    <option value="caisse">Rapport de caisse</option>
                    <option value="depenses">Rapport des dépenses</option>
                    <option value="credits-client">Rapport crédits clients</option>
                    <option value="credits-fournisseur">Rapport crédits fournisseurs</option>
                </select>
                <button type="submit" class="ml-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm">Générer</button>
            </form>
        </div>
    </div>
</div>
@endsection