<aside id="sidebar"
       class="fixed inset-y-0 left-0 z-40 flex flex-col bg-slate-900 text-slate-300 border-r border-slate-800
              transform transition-all duration-300 ease-in-out
              -translate-x-full lg:translate-x-0
              w-72"
       data-collapsed="false">

    {{-- Brand + Collapse button --}}
    <div class="h-16 flex items-center justify-between px-4 border-b border-slate-800 flex-shrink-0">
        <div class="flex items-center gap-3 overflow-hidden">
            <div class="w-9 h-9 rounded-lg bg-blue-600 flex items-center justify-center text-white font-bold text-lg shadow-sm flex-shrink-0">
                S
            </div>
            <span class="sidebar-text font-bold text-white text-lg tracking-tight whitespace-nowrap">
                StockSaaS
            </span>
        </div>

        {{-- Bouton Collapse (desktop) --}}
        <button type="button"
                id="sidebar-collapse"
                class="hidden lg:flex items-center justify-center w-8 h-8 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition-colors"
                aria-label="Réduire la sidebar"
                title="Réduire / Agrandir">
            <svg class="w-5 h-5 transition-transform duration-300" id="collapse-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
            </svg>
        </button>

        {{-- Bouton Close (mobile) --}}
        <button type="button"
                id="sidebar-close"
                class="lg:hidden text-slate-400 hover:text-white focus:outline-none"
                aria-label="Fermer le menu">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 px-3 py-6 space-y-8 overflow-y-auto text-sm font-medium">

        {{-- Général --}}
        <div>
            <p class="sidebar-text px-3 text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">
                Général
            </p>
            <div class="space-y-1">
                <a href="{{ route('dashboard') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ request()->routeIs('dashboard*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                   title="Dashboard">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    <span class="sidebar-text whitespace-nowrap">Dashboard</span>
                </a>
            </div>
        </div>

        {{-- Commercial --}}
        <div>
            <p class="sidebar-text px-3 text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">
                Commercial
            </p>
            <div class="space-y-1">
                <a href="{{ route('ventes.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ request()->routeIs('ventes*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                   title="Ventes & Factures">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span class="sidebar-text whitespace-nowrap">Ventes & Factures</span>
                </a>

                <a href="{{ route('clients.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ request()->routeIs('clients*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                   title="Clients">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="sidebar-text whitespace-nowrap">Clients</span>
                </a>

                <a href="{{ route('credits-client.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ request()->routeIs('credits-client*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                   title="Crédits Clients">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    <span class="sidebar-text whitespace-nowrap">Crédits Clients</span>
                </a>

                <a href="{{ route('caisse.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ request()->routeIs('caisse*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                   title="Caisse">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span class="sidebar-text whitespace-nowrap">Caisse</span>
                </a>

                <a href="{{ route('depenses.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ request()->routeIs('depenses*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                   title="Dépenses">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="sidebar-text whitespace-nowrap">Dépenses</span>
                </a>
            </div>
        </div>

        {{-- Stocks & Catalogue --}}
        <div>
            <p class="sidebar-text px-3 text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">
                Stocks & Catalogue
            </p>
            <div class="space-y-1">
                <a href="{{ route('produits.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ request()->routeIs('produits*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                   title="Produits">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <span class="sidebar-text whitespace-nowrap">Produits</span>
                </a>

                <a href="{{ route('stock.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ request()->routeIs('stock*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                   title="Mouvements de stock">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                    <span class="sidebar-text whitespace-nowrap">Mouvements de stock</span>
                </a>

                <a href="{{ route('reapprovisionnement.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ request()->routeIs('reapprovisionnement*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                   title="Réapprovisionnement">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    <span class="sidebar-text whitespace-nowrap">Réapprovisionnement</span>
                </a>

                <a href="{{ route('categories.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ request()->routeIs('categories*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                   title="Catégories & Marques">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <span class="sidebar-text whitespace-nowrap">Catégories & Marques</span>
                </a>
            </div>
        </div>

        {{-- Fournisseurs --}}
        <div>
            <p class="sidebar-text px-3 text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">
                Fournisseurs
            </p>
            <div class="space-y-1">
                <a href="{{ route('fournisseurs.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ request()->routeIs('fournisseurs*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                   title="Fournisseurs">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="sidebar-text whitespace-nowrap">Fournisseurs</span>
                </a>
            </div>
        </div>

        {{-- Administration --}}
        <div>
            <p class="sidebar-text px-3 text-xs font-semibold uppercase tracking-wider text-slate-500 mb-3">
                Administration
            </p>
            <div class="space-y-1">
                <a href="{{ route('boutiques.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ request()->routeIs('boutiques*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                   title="Boutiques">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span class="sidebar-text whitespace-nowrap">Boutiques</span>
                </a>

                <a href="{{ route('entreprises.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ request()->routeIs('entreprises*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                   title="Entreprise">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/>
                    </svg>
                    <span class="sidebar-text whitespace-nowrap">Entreprise</span>
                </a>

                <a href="{{ route('rapports.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ request()->routeIs('rapports*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                   title="Rapports & Stats">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span class="sidebar-text whitespace-nowrap">Rapports & Stats</span>
                </a>

                <a href="{{ route('parametres.index') }}"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-lg transition-colors
                          {{ request()->routeIs('parametres*') ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
                   title="Paramètres">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="sidebar-text whitespace-nowrap">Paramètres</span>
                </a>
            </div>
        </div>
    </nav>

    {{-- User footer --}}
    <div class="p-3 border-t border-slate-800 flex items-center justify-between flex-shrink-0">
        <div class="flex items-center gap-3 min-w-0 overflow-hidden">
            <div class="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center text-white font-semibold flex-shrink-0">
                {{ substr(Auth::user()->name ?? 'U', 0, 1) }}
            </div>
            <div class="sidebar-text overflow-hidden min-w-0">
                <p class="text-sm font-medium text-white truncate">{{ Auth::user()->name ?? 'Utilisateur' }}</p>
                <p class="text-xs text-slate-400 truncate">{{ Auth::user()->email ?? '' }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="flex-shrink-0">
            @csrf
            <button type="submit"
                    class="text-slate-400 hover:text-red-400 transition-colors p-1.5 rounded-lg hover:bg-slate-800"
                    title="Déconnexion">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
            </button>
        </form>
    </div>
</aside>

{{-- Overlay mobile --}}
<div id="sidebar-overlay"
     class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden"
     aria-hidden="true"></div>