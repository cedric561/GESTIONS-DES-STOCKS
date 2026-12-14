@extends('layouts.app')

@section('title', $mouvement->exists ? 'Modifier le mouvement' : 'Nouveau mouvement')

@section('content')
<div class="p-6 lg:p-8 max-w-2xl">
    <h1 class="text-2xl font-semibold text-gray-900 mb-6">{{ $mouvement->exists ? 'Modifier le mouvement' : 'Nouveau mouvement de caisse' }}</h1>

    @if($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 p-4 text-sm text-red-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if(! $mouvement->exists && $caisses->isEmpty())
        <div class="rounded-lg bg-yellow-50 p-4 text-yellow-800">
            Aucune caisse n'a de session ouverte.
            <a href="{{ route('caisse.sessions.create') }}" class="underline">Ouvrir une session</a>
        </div>
    @else
        <form method="POST" action="{{ $mouvement->exists ? route('caisse.mouvements.update', $mouvement) : route('caisse.mouvements.store') }}" class="space-y-4 bg-white rounded-lg shadow p-6">
            @csrf
            @if($mouvement->exists)
                @method('PUT')
            @else
                <div>
                    <label for="caisse_id" class="block text-sm font-medium text-gray-700">Caisse</label>
                    <select id="caisse_id" name="caisse_id" required class="mt-1 w-full rounded-lg border-gray-300">
                        @foreach($caisses as $caisse)
                            <option value="{{ $caisse->id }}" @selected(old('caisse_id') == $caisse->id)>{{ $caisse->nom }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div>
                <label for="type" class="block text-sm font-medium text-gray-700">Type</label>
                <select id="type" name="type" required class="mt-1 w-full rounded-lg border-gray-300">
                    @foreach(\App\Models\MouvementCaisse::TYPES as $valeur => $nom)
                        <option value="{{ $valeur }}" @selected(old('type', $mouvement->type) === $valeur)>{{ $nom }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="montant" class="block text-sm font-medium text-gray-700">Montant</label>
                <input id="montant" name="montant" type="number" min="1" step="any" required value="{{ old('montant', $mouvement->montant) }}" class="mt-1 w-full rounded-lg border-gray-300">
            </div>

            <div>
                <label for="libelle" class="block text-sm font-medium text-gray-700">Libellé</label>
                <input id="libelle" name="libelle" type="text" maxlength="255" required value="{{ old('libelle', $mouvement->libelle) }}" class="mt-1 w-full rounded-lg border-gray-300">
            </div>

            <div>
                <label for="reference" class="block text-sm font-medium text-gray-700">Référence (facultatif)</label>
                <input id="reference" name="reference" type="text" maxlength="255" value="{{ old('reference', $mouvement->reference) }}" class="mt-1 w-full rounded-lg border-gray-300">
            </div>

            <div>
                <label for="date_mouvement" class="block text-sm font-medium text-gray-700">Date</label>
                <input id="date_mouvement" name="date_mouvement" type="datetime-local" required value="{{ old('date_mouvement', $mouvement->date_mouvement?->format('Y-m-d\TH:i')) }}" class="mt-1 w-full rounded-lg border-gray-300">
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('caisse.mouvements.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700">Annuler</a>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Enregistrer</button>
            </div>
        </form>
    @endif
</div>
@endsection
