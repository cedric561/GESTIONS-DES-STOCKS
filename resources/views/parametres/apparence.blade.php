@extends('layouts.app')

@section('title', 'Apparence et thème')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div>
        <a href="{{ route('parametres.index') }}"
           class="text-sm text-slate-500 hover:text-slate-800">
            ← Retour aux paramètres
        </a>

        <h1 class="text-2xl font-bold text-slate-900 mt-3">
            Apparence et thème
        </h1>

        <p class="text-sm text-slate-500 mt-1">
            Personnalisez les couleurs et l'affichage de votre application.
        </p>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-lg bg-green-50 text-green-700 border border-green-200">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="p-4 rounded-lg bg-red-50 text-red-700 border border-red-200">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('parametres.apparence.update') }}"
          method="POST"
          class="space-y-6">

        @csrf
        @method('PUT')

        <section class="bg-white border border-slate-200 rounded-xl p-6">
            <h2 class="text-lg font-semibold text-slate-900">
                Couleur principale
            </h2>

            <p class="text-sm text-slate-500 mt-1 mb-5">
                Choisissez la couleur dominante de votre application.
            </p>

            @php
                $colors = [
                    'blue' => ['name' => 'Bleu', 'hex' => '#2563eb'],
                    'green' => ['name' => 'Vert', 'hex' => '#16a34a'],
                    'violet' => ['name' => 'Violet', 'hex' => '#7c3aed'],
                    'red' => ['name' => 'Rouge', 'hex' => '#dc2626'],
                    'orange' => ['name' => 'Orange', 'hex' => '#ea580c'],
                    'gray' => ['name' => 'Anthracite', 'hex' => '#475569'],
                    'turquoise' => ['name' => 'Turquoise', 'hex' => '#0891b2'],
                ];

                $selectedColor = old('theme_color', $user->theme_color ?? 'blue');
            @endphp

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($colors as $key => $color)
                    <label class="cursor-pointer">
                        <input
                            type="radio"
                            name="theme_color"
                            value="{{ $key }}"
                            class="sr-only peer"
                            {{ $selectedColor === $key ? 'checked' : '' }}
                        >

                        <div class="border-2 border-slate-200 rounded-lg p-3 peer-checked:border-slate-900 peer-checked:bg-slate-50 transition">
                            <div class="w-full h-12 rounded-md mb-3"
                                 style="background-color: {{ $color['hex'] }}"></div>

                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-slate-700">
                                    {{ $color['name'] }}
                                </span>

                                <span class="text-blue-600 text-sm peer-checked:block hidden">
                                    ✓
                                </span>
                            </div>
                        </div>
                    </label>
                @endforeach
            </div>
        </section>

        <section class="bg-white border border-slate-200 rounded-xl p-6">
            <h2 class="text-lg font-semibold text-slate-900">
                Mode d'affichage
            </h2>

            <p class="text-sm text-slate-500 mt-1 mb-5">
                Choisissez entre un affichage clair ou sombre.
            </p>

            @php
                $selectedMode = old('theme_mode', $user->theme_mode ?? 'light');
            @endphp

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <label class="cursor-pointer">
                    <input type="radio"
                           name="theme_mode"
                           value="light"
                           class="sr-only peer"
                           {{ $selectedMode === 'light' ? 'checked' : '' }}>

                    <div class="border-2 border-slate-200 rounded-lg p-5 peer-checked:border-blue-600 peer-checked:bg-blue-50">
                        <div class="h-24 bg-white border border-slate-200 rounded-lg p-3 mb-3">
                            <div class="h-3 w-1/3 bg-slate-200 rounded mb-2"></div>
                            <div class="h-3 w-full bg-slate-100 rounded mb-2"></div>
                            <div class="h-3 w-2/3 bg-slate-100 rounded"></div>
                        </div>
                        <span class="font-medium text-slate-800">Mode clair</span>
                        <p class="text-xs text-slate-500 mt-1">Interface lumineuse classique.</p>
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio"
                           name="theme_mode"
                           value="dark"
                           class="sr-only peer"
                           {{ $selectedMode === 'dark' ? 'checked' : '' }}>

                    <div class="border-2 border-slate-200 rounded-lg p-5 peer-checked:border-blue-600 peer-checked:bg-blue-50">
                        <div class="h-24 bg-slate-900 border border-slate-700 rounded-lg p-3 mb-3">
                            <div class="h-3 w-1/3 bg-slate-600 rounded mb-2"></div>
                            <div class="h-3 w-full bg-slate-700 rounded mb-2"></div>
                            <div class="h-3 w-2/3 bg-slate-700 rounded"></div>
                        </div>
                        <span class="font-medium text-slate-800">Mode sombre</span>
                        <p class="text-xs text-slate-500 mt-1">Interface aux tons foncés.</p>
                    </div>
                </label>

            </div>
        </section>

        <div class="flex justify-end gap-3">
            <a href="{{ route('parametres.index') }}"
               class="px-5 py-2.5 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 hover:bg-slate-50">
                Annuler
            </a>

            <button type="submit"
                    class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">
                Enregistrer les préférences
            </button>
        </div>

    </form>
</div>
@endsection