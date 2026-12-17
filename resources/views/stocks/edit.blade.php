@extends('layouts.app')
@section('title', 'Modifier le Stock')
@section('content')
<div class="p-6 lg:p-8 max-w-3xl mx-auto">
    <h1 class="text-2xl font-semibold text-gray-900 mb-6">Modifier le Stock</h1>
    <form action="{{ route('stocks.update', $stock) }}" method="POST" class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Boutique *</label>
            <select name="boutique_id" required class="w-full px-3 py-2 border rounded-lg text-sm">
                @foreach($boutiques as $b)
                    <option value="{{ $b->id }}" {{ $stock->boutique_id == $b->id ? 'selected' : '' }}>{{ $b->nom }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Produit *</label>
            <select name="produit_id" required class="w-full px-3 py-2 border rounded-lg text-sm">
                @foreach($produits as $p)
                    <option value="{{ $p->id }}" {{ $stock->produit_id == $p->id ? 'selected' : '' }}>{{ $p->nom }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Quantité *</label>
            <input type="number" step="0.001" name="quantite" value="{{ $stock->quantite }}" required class="w-full px-3 py-2 border rounded-lg text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Quantité réservée</label>
            <input type="number" step="0.001" name="quantite_reservee" value="{{ $stock->quantite_reservee }}" class="w-full px-3 py-2 border rounded-lg text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Prix moyen d'achat</label>
            <input type="number" step="0.01" name="prix_moyen_achat" value="{{ $stock->prix_moyen_achat }}" class="w-full px-3 py-2 border rounded-lg text-sm">
        </div>
        <div class="flex justify-end gap-3 pt-4">
            <a href="{{ route('stocks.index') }}" class="px-4 py-2 border rounded-lg text-sm text-gray-700">Annuler</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium">Mettre à jour</button>
        </div>
    </form>
</div>
@endsection