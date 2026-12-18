@extends('layouts.app')

@section('title', 'Paramètres')

@section('content')
<div class="max-w-7xl mx-auto space-y-8">

    {{-- En-tête --}}
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Paramètres</h1>
        <p class="mt-1 text-sm text-gray-500">
            Personnalisez votre application et gérez les préférences de votre compte.
        </p>
    </div>

    {{-- Rubriques --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

        {{-- Général --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 hover:border-blue-300 hover:shadow-sm transition">
            <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-blue-50 text-blue-600 mb-5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 8c-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4-1.79-4-4-4z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06-1.7 2.94-.08-.02a1.65 1.65 0 00-1.68.25l-.07.05h-3.4l-.07-.05a1.65 1.65 0 00-1.68-.25l-.08.02-1.7-2.94.06-.06A1.65 1.65 0 007.4 15l-.02-.08v-3.4l.02-.08a1.65 1.65 0 00-.25-1.68l-.06-.06 1.7-2.94.08.02a1.65 1.65 0 001.68-.25l.07-.05h3.4l.07.05a1.65 1.65 0 001.68.25l.08-.02 1.7 2.94-.06.06a1.65 1.65 0 00-.33 1.82l.02.08v3.4l-.02.08z"/>
                </svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-900">Général</h2>
            <p class="mt-2 text-sm text-gray-500">
                Configurez le nom de l'application et ses informations générales.
            </p>
        </div>

        {{-- Apparence --}}
        <a href="{{ route('parametres.apparence') }}"
           class="block bg-white border border-gray-200 rounded-xl p-6 hover:border-blue-300 hover:shadow-sm transition cursor-pointer">

            <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-purple-50 text-purple-600 mb-5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 3a9 9 0 100 18h1a2 2 0 001.73-3l-.35-.6a1 1 0 01.87-1.5H17a4 4 0 004-4 9 9 0 00-9-9z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M7.5 10h.01M10 6.5h.01M14 6.5h.01M16.5 10h.01"/>
                </svg>
            </div>

            <h2 class="text-lg font-semibold text-gray-900">Apparence et thème</h2>

            <p class="mt-2 text-sm text-gray-500">
                Personnalisez les couleurs de l'interface et choisissez le mode clair ou sombre.
            </p>

            <div class="mt-5">
                <p class="text-xs font-medium text-gray-500 mb-3">
                    Aperçu des couleurs disponibles
                </p>

                <div class="flex flex-wrap gap-2">
                    <span class="w-7 h-7 rounded-full bg-blue-600 border-2 border-white ring-1 ring-gray-200"></span>
                    <span class="w-7 h-7 rounded-full bg-green-600 border-2 border-white ring-1 ring-gray-200"></span>
                    <span class="w-7 h-7 rounded-full bg-purple-600 border-2 border-white ring-1 ring-gray-200"></span>
                    <span class="w-7 h-7 rounded-full bg-red-600 border-2 border-white ring-1 ring-gray-200"></span>
                    <span class="w-7 h-7 rounded-full bg-orange-500 border-2 border-white ring-1 ring-gray-200"></span>
                    <span class="w-7 h-7 rounded-full bg-gray-700 border-2 border-white ring-1 ring-gray-200"></span>
                    <span class="w-7 h-7 rounded-full bg-teal-600 border-2 border-white ring-1 ring-gray-200"></span>
                </div>
            </div>

            <div class="mt-5 flex items-center justify-between text-sm font-medium text-blue-600">
                <span>Personnaliser le thème</span>
                <span>→</span>
            </div>
        </a>

        {{-- Identité visuelle --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 hover:border-blue-300 hover:shadow-sm transition">
            <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 mb-5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M4 5a2 2 0 012-2h12a2 2 0 012 2v14a2 2 0 01-2 2H6a2 2 0 01-2-2V5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M4 15l5-5 4 4 3-3 4 4M9 8h.01"/>
                </svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-900">Identité visuelle</h2>
            <p class="mt-2 text-sm text-gray-500">
                Modifiez le logo, le favicon et les images utilisées dans l'application.
            </p>
        </div>

        {{-- Mon compte --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 hover:border-blue-300 hover:shadow-sm transition">
            <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-green-50 text-green-600 mb-5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M20 21a8 8 0 00-16 0M12 13a4 4 0 100-8 4 4 0 000 8z"/>
                </svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-900">Mon compte</h2>
            <p class="mt-2 text-sm text-gray-500">
                Modifiez votre nom, votre adresse e-mail et vos informations personnelles.
            </p>
        </div>

        {{-- Sécurité --}}
        <div class="bg-white border border-gray-200 rounded-xl p-6 hover:border-blue-300 hover:shadow-sm transition">
            <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-orange-50 text-orange-600 mb-5">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M8 11V7a4 4 0 118 0v4"/>
                </svg>
            </div>
            <h2 class="text-lg font-semibold text-gray-900">Sécurité</h2>
            <p class="mt-2 text-sm text-gray-500">
                Changez votre mot de passe et protégez l'accès à votre compte.
            </p>
        </div>

    </div>
</div>
@endsection