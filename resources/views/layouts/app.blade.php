<!DOCTYPE html>
<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    data-theme-color="{{ auth()->user()->theme_color ?? 'blue' }}"
    data-theme-mode="{{ auth()->user()->theme_mode ?? 'light' }}"
>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'StockSaaS') }}</title>

    @php
        $themeColors = [
            'blue' => ['primary' => '#2563eb', 'hover' => '#1d4ed8', 'light' => '#eff6ff'],
            'green' => ['primary' => '#16a34a', 'hover' => '#15803d', 'light' => '#f0fdf4'],
            'violet' => ['primary' => '#7c3aed', 'hover' => '#6d28d9', 'light' => '#f5f3ff'],
            'red' => ['primary' => '#dc2626', 'hover' => '#b91c1c', 'light' => '#fef2f2'],
            'orange' => ['primary' => '#ea580c', 'hover' => '#c2410c', 'light' => '#fff7ed'],
            'gray' => ['primary' => '#475569', 'hover' => '#334155', 'light' => '#f1f5f9'],
            'turquoise' => ['primary' => '#0d9488', 'hover' => '#0f766e', 'light' => '#f0fdfa'],
        ];

        $selectedTheme = $themeColors[auth()->user()->theme_color ?? 'blue'] ?? $themeColors['blue'];
    @endphp

    <style>
        :root {
            --theme-primary: {{ $selectedTheme['primary'] }};
            --theme-primary-hover: {{ $selectedTheme['hover'] }};
            --theme-primary-light: {{ $selectedTheme['light'] }};
            --theme-primary-text: #ffffff;
        }
    </style>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    data-page="@yield('page')"
    data-session-id="{{ $session->id ?? '' }}"
    data-montant-ouverture="{{ $montantOuverture ?? 0 }}"
    data-total-encaissements="{{ $totalEncaissements ?? 0 }}"
    data-total-decaissements="{{ $totalDecaissements ?? 0 }}"
    data-montant-theorique="{{ $montantTheorique ?? 0 }}"
    data-nombre-encaissements="{{ $nombreEncaissements ?? 0 }}"
    data-nombre-decaissements="{{ $nombreDecaissements ?? 0 }}"
    class="font-sans antialiased bg-slate-50 text-slate-900"
>
    <div class="flex h-screen overflow-hidden">

        {{-- Sidebar --}}
        @include('layouts.partials.sidebar')

        {{-- Contenu principal --}}
        <div id="main-content" class="flex-1 flex flex-col min-w-0 transition-all duration-300 ease-in-out lg:pl-72">

            {{-- Topbar --}}
            @include('layouts.partials.topbar')

            {{-- Flash --}}
            @include('layouts.partials.flash')

            {{-- Page Content --}}
            <main class="flex-1 overflow-y-auto">
                <div class="p-4 sm:p-6 lg:p-8">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @stack('scripts')
</body>
</html>