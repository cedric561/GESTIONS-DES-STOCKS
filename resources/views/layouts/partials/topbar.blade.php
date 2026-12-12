{{-- Topbar with: sidebar toggle, page title, search, notifications, user menu, boutique selector --}}
<header class="topbar fixed top-0 left-0 right-0 z-40 bg-white border-b border-slate-200 shadow-sm" role="banner">
    <div class="max-w-full mx-auto px-4 lg:px-6">
        <div class="flex h-16 items-center justify-between">
            {{-- Left: Sidebar toggle + Page title --}}
            <div class="flex items-center gap-4">
                <button
                    type="button"
                    id="sidebar-toggle"
                    class="lg:hidden p-2 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition-colors"
                    aria-label="Ouvrir le menu"
                    aria-expanded="false"
                    aria-controls="sidebar"
                >
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                {{-- Page Title / Breadcrumb --}}
                <div class="hidden md:block">
                    @isset($breadcrumb)
                        <nav class="flex items-center gap-2 text-sm" aria-label="Fil d'Ariane">
                            <a href="{{ route('dashboard') }}" class="text-slate-500 hover:text-slate-700 transition-colors">Accueil</a>
                            @foreach($breadcrumb as $item)
                                <svg class="w-4 h-4 text-slate-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                @if(isset($item['url']))
                                    <a href="{{ $item['url'] }}" class="text-slate-500 hover:text-slate-700 transition-colors">{{ $item['label'] }}</a>
                                @else
                                    <span class="text-slate-900 font-medium">{{ $item['label'] }}</span>
                                @endif
                            @endforeach
                        </nav>
                    @else
                        <h1 class="text-lg font-semibold text-slate-900">{{ $pageTitle ?? 'Tableau de bord' }}</h1>
                    @endisset
                </div>
            </div>

            {{-- Center: Global Search (optional) --}}
            <div class="hidden lg:block w-full max-w-md mx-8">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    <input
                        type="search"
                        id="global-search"
                        placeholder="Rechercher produits, clients, ventes... (Ctrl+K)"
                        class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                        aria-label="Recherche globale"
                    >
                    <kbd class="hidden sm:inline-flex absolute right-3 top-1/2 -translate-y-1/2 px-2 py-0.5 text-xs text-slate-400 bg-slate-100 rounded" aria-hidden="true">Ctrl+K</kbd>
                </div>
            </div>

            {{-- Right: Notifications, Boutique Selector, User Menu --}}
            <div class="flex items-center gap-2 lg:gap-4">
                {{-- Notifications --}}
                <div class="relative" id="notifications-dropdown">
                    <button
                        type="button"
                        id="notifications-btn"
                        class="relative p-2 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition-colors"
                        aria-label="Notifications"
                        aria-expanded="false"
                        aria-haspopup="true"
                        aria-controls="notifications-menu"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <span id="notifications-badge" class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-xs font-medium rounded-full flex items-center justify-center hidden">3</span>
                    </button>

                    {{-- Notifications Dropdown Menu --}}
                    <div
                        id="notifications-menu"
                        class="absolute right-0 mt-2 w-80 bg-white rounded-lg border border-slate-200 shadow-lg py-2 hidden"
                        role="menu"
                        aria-orientation="vertical"
                        aria-label="Notifications"
                    >
                        <div class="px-4 py-3 border-b border-slate-200 flex items-center justify-between">
                            <h3 class="font-semibold text-slate-900">Notifications</h3>
                            <a href="#" class="text-sm text-blue-600 hover:text-blue-700">Tout voir</a>
                        </div>
                        <div class="max-h-96 overflow-y-auto">
                            <div class="px-4 py-3 hover:bg-slate-50">
                                <p class="text-sm font-medium text-slate-900">Stock faible</p>
                                <p class="text-sm text-slate-500 mt-1">5 produits en dessous du seuil d'alerte</p>
                                <p class="text-xs text-slate-400 mt-1">Il y a 10 min</p>
                            </div>
                            <div class="px-4 py-3 hover:bg-slate-50">
                                <p class="text-sm font-medium text-slate-900">Nouvelle commande</p>
                                <p class="text-sm text-slate-500 mt-1">Commande #CMD-2024-001 reçue</p>
                                <p class="text-xs text-slate-400 mt-1">Il y a 1h</p>
                            </div>
                            <div class="px-4 py-3 hover:bg-slate-50">
                                <p class="text-sm font-medium text-slate-900">Paiement reçu</p>
                                <p class="text-sm text-slate-500 mt-1">Client Dupont - 25 000 FCFA</p>
                                <p class="text-xs text-slate-400 mt-1">Il y a 3h</p>
                            </div>
                        </div>
                        <div class="px-4 py-3 border-t border-slate-200 text-center">
                            <a href="#" class="text-sm text-blue-600 hover:text-blue-700">Voir toutes les notifications</a>
                        </div>
                    </div>
                </div>

                {{-- Boutique Selector --}}
                <div class="relative hidden sm:block" id="boutique-selector">
                    <button
                        type="button"
                        id="boutique-btn"
                        class="flex items-center gap-2 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100 transition-colors"
                        aria-label="Sélectionner une boutique"
                        aria-expanded="false"
                        aria-haspopup="true"
                        aria-controls="boutique-menu"
                    >
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                        <span>{{ session('boutique_nom', 'Toutes les boutiques') }}</span>
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div
                        id="boutique-menu"
                        class="absolute right-0 mt-2 w-56 bg-white rounded-lg border border-slate-200 shadow-lg py-2 hidden"
                        role="menu"
                        aria-orientation="vertical"
                        aria-label="Boutiques"
                    >
                        <a
                            href="{{ route('boutiques.switch', 'all') }}"
                            class="block px-4 py-2 text-sm {{ session('boutique_id') === null ? 'bg-blue-50 text-blue-600' : 'text-slate-700 hover:bg-slate-50' }}"
                            role="menuitem"
                        >
                            <span class="flex items-center gap-2">
                                @if(session('boutique_id') === null)
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                                @endif
                                <span>Toutes les boutiques</span>
                            </span>
                        </a>
                        <hr class="my-2 border-slate-200">
                        {{-- Boutiques list would be populated from session or API --}}
                        <div class="px-4 py-2 text-sm text-slate-500 text-center">
                            Chargement des boutiques...
                        </div>
                    </div>
                </div>

                {{-- User Menu --}}
                <div class="relative" id="user-dropdown">
                    <button
                        type="button"
                        id="user-btn"
                        class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-slate-100 transition-colors"
                        aria-label="Menu utilisateur"
                        aria-expanded="false"
                        aria-haspopup="true"
                        aria-controls="user-menu"
                    >
                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                            <span class="text-sm font-semibold text-blue-700">{{ Auth::user()->name[0] ?? 'U' }}</span>
                        </div>
                        <span class="hidden md:block text-sm font-medium text-slate-700">{{ Auth::user()->name }}</span>
                        <svg class="w-4 h-4 text-slate-500 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <div
                        id="user-menu"
                        class="absolute right-0 mt-2 w-48 bg-white rounded-lg border border-slate-200 shadow-lg py-2 hidden"
                        role="menu"
                        aria-orientation="vertical"
                        aria-label="Menu utilisateur"
                    >
                        <div class="px-4 py-3 border-b border-slate-200">
                            <p class="text-sm font-medium text-slate-900">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-slate-500 truncate">{{ Auth::user()->email }}</p>
                        </div>
                        <a
                            href="{{ route('profile.edit') }}"
                            class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50"
                            role="menuitem"
                        >
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            Mon profil
                        </a>
                        {{-- <a
                            href="{{ route('password.edit') }}"
                            class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50"
                            role="menuitem"
                        > --}}
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                            </svg>
                            Changer mot de passe
                        </a>
                        <hr class="my-2 border-slate-200">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-slate-50"
                                role="menuitem"
                            >
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                </svg>
                                Déconnexion
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Mobile search bar (shown on mobile when search icon clicked) --}}
    <div class="lg:hidden px-4 pb-4 border-b border-slate-200" id="mobile-search" style="display: none;">
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <input
                type="search"
                placeholder="Rechercher... (Ctrl+K)"
                class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                aria-label="Recherche mobile"
            >
        </div>
    </div>
</header>