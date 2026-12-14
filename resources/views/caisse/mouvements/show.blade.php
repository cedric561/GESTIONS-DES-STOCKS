@extends('layouts.app')

@section('title', 'Mouvement de caisse')

@section('content')
<div class="p-6 lg:p-8 max-w-2xl">
    <h1 class="text-2xl font-semibold text-gray-900 mb-6">{{ $mouvement->libelle }}</h1>

    <dl class="bg-white rounded-lg shadow p-6 space-y-3 text-sm">
        <div class="flex justify-between"><dt class="text-gray-500">Date</dt><dd>{{ $mouvement->date_mouvement->format('d/m/Y H:i') }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-500">Caisse</dt><dd>{{ $mouvement->session?->caisse->nom ?? '—' }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-500">Type</dt><dd>{{ \App\Models\MouvementCaisse::TYPES[$mouvement->type] ?? $mouvement->type }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-500">Montant</dt><dd>{{ number_format($mouvement->montant, 0, ',', ' ') }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-500">Référence</dt><dd>{{ $mouvement->reference ?: '—' }}</dd></div>
        <div class="flex justify-between"><dt class="text-gray-500">Saisi par</dt><dd>{{ $mouvement->user?->name ?? '—' }}</dd></div>
    </dl>

    <div class="mt-6 flex flex-wrap gap-3">
        <a href="{{ route('caisse.mouvements.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700">Retour</a>
        @if($mouvement->session->statut === 'ouverte')
            <a href="{{ route('caisse.mouvements.edit', $mouvement) }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Modifier</a>
            <form method="POST" action="{{ route('caisse.mouvements.destroy', $mouvement) }}" onsubmit="return confirm('Supprimer ce mouvement ?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg">Supprimer</button>
            </form>
        @endif
    </div>
</div>
@endsection
