<header class="sticky top-0 z-30 bg-white border-b border-slate-200 shadow-sm" role="banner">
    <div class="px-4 lg:px-6">
        <div class="flex h-16 items-center justify-between gap-4">

            {{-- Left --}}
            <div class="flex items-center gap-3 min-w-0">
                {{-- Bouton ouverture sidebar (mobile) --}}
                <button type="button"
                        id="sidebar-toggle"
                        class="lg:hidden p-2 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition-colors"
                        aria-label="Ouvrir le menu"
                        aria-expanded="false"
                        aria-controls="sidebar">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                {{-- Titre / Breadcrumb --}}
                <div class="hidden md:block min-w-0">
                    @isset($breadcrumb)
                        <nav class="flex items-center gap-2 text-sm truncate" aria-label="Fil d'Ariane">
                            <a href="{{ route('dashboard') }}" class="text-slate-500 hover:text-slate-700">Accueil</a>
                            @foreach($breadcrumb as $item)
                                <svg class="w-4 h-4 text-slate-300 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                @if(isset($item['url']))
                                    <a href="{{ $item['url'] }}" class="text-slate-500 hover:text-slate-700 truncate">{{ $item['label'] }}</a>
                                @else
                                    <span class="text-slate-900 font-medium truncate">{{ $item['label'] }}</span>
                                @endif
                            @endforeach
                        </nav>
                    @else
                        <h1 class="text-lg font-semibold text-slate-900 truncate">{{ $pageTitle ?? 'Tableau de bord' }}</h1>
                    @endisset
                </div>
            </div>

            {{-- Center Search (desktop) --}}
            <div class="hidden lg:block w-full max-w-md">
                <div class="relative">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="search"
                           id="global-search"
                           placeholder="Rechercher produits, clients, ventes... (Ctrl+K)"
                           class="w-full pl-10 pr-12 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm
                                  focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <kbd class="absolute right-3 top-1/2 -translate-y-1/2 px-1.5 py-0.5 text-xs text-slate-400 bg-slate-100 rounded">Ctrl+K</kbd>
                </div>
            </div>

            {{-- Right --}}
            <div class="flex items-center gap-2 lg:gap-3">
                {{-- Notifications --}}
                <div class="relative" id="notifications-dropdown">
                    <button type="button"
                            id="notifications-btn"
                            class="relative p-2 rounded-lg text-slate-500 hover:text-slate-700 hover:bg-slate-100 transition-colors"
                            aria-label="Notifications"
                            aria-expanded="false"
                            aria-haspopup="true">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        <span id="notifications-badge"
                              class="absolute top-1 right-1 w-4 h-4 bg-red-500 text-white text-xs font-medium rounded-full flex items-center justify-center hidden">3</span>
                    </button>
                    {{-- Menu notifications (tu peux le garder tel quel) --}}
                </div>

                {{-- Sélecteur de boutique --}}
                <div class="relative hidden sm:block" id="boutique-selector">
                    <button type="button"
                            id="boutique-btn"
                            class="flex items-center gap-2 px-3 py-2 bg-slate-50 border border-slate-200 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-100 transition-colors">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span class="max-w-[140px] truncate">{{ session('boutique_nom', 'Toutes les boutiques') }}</span>
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>

                {{-- User menu --}}
                <div class="relative" id="user-dropdown">
                    <button type="button"
                            id="user-btn"
                            class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-slate-100 transition-colors">
                        <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center">
                            <span class="text-sm font-semibold text-blue-700">{{ Auth::user()->name[0] ?? 'U' }}</span>
                        </div>
                        <span class="hidden md:block text-sm font-medium text-slate-700 max-w-[120px] truncate">
                            {{ Auth::user()->name }}
                        </span>
                        <svg class="w-4 h-4 text-slate-500 hidden md:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</header>