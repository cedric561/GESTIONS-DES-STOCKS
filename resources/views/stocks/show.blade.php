@extends('layouts.app')
@section('title', 'Détail du Stock')
@section('content')
<div class="p-6 lg:p-8 max-w-3xl mx-auto">
    <h1 class="text-2xl font-semibold text-gray-900 mb-6">Détail du stock</h1>
    <div class="bg-white rounded-lg border border-gray-200 p-6 shadow-sm space-y-4">
        <p><strong>Boutique :</strong> {{ $stock->boutique?->nom }}</p>
        <p><strong>Produit :</strong> {{ $stock->produit?->nom }}</p>
        <p><strong>Quantité disponible :</strong> {{ $stock->quantite }}</p>
        <p><strong>Quantité réservée :</strong> {{ $stock->quantite_reservee }}</p>
        <p><strong>Prix moyen d'achat :</strong> {{ number_format($stock->prix_moyen_achat, 0, ',', ' ') }} FCFA</p>
        <div class="pt-4">
            <a href="{{ route('stocks.index') }}" class="px-4 py-2 bg-gray-800 text-white rounded-lg text-sm">Retour</a>
        </div>
    </div>
</div>
@endsection