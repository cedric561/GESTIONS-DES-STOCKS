@extends('layouts.app')

@section('title', 'Rapport des Dépenses')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Rapport des Dépenses</h1>
            <p class="text-gray-600 mt-1">Analyse des dépenses par catégorie et période</p>
        </div>
        <a href="{{ route('rapports.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
            Retour
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date début</label>
                <input type="date" name="date_debut" value="{{ request('date_debut') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date fin</label>
                <input type="date" name="date_fin" value="{{ request('date_fin') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Catégorie</label>
                <select name="categorie_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Toutes</option>
                    @foreach($categories ?? [] as $cat)
                        <option value="{{ $cat->id }}" {{ request('categorie_id') == $cat->id ? 'selected' : '' }}>{{ $cat->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">Filtrer</button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Total dépenses</p>
            <p class="text-2xl font-bold text-red-600">{{ number_format($total_depenses ?? 0, 2, ',', ' ') }} €</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Nombre de dépenses</p>
            <p class="text-2xl font-bold text-gray-900">{{ $nb_depenses ?? 0 }}</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Moyenne par dépense</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($moyenne_depense ?? 0, 2, ',', ' ') }} €</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-medium text-gray-900">Détail des dépenses</h2>
            <form action="{{ route('rapports.export') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="type" value="depenses">
                <button type="submit" class="px-3 py-1 bg-gray-100 text-gray-700 rounded hover:bg-gray-200 text-sm">Exporter</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Référence</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Catégorie</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fournisseur</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Mode paiement</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Montant HT</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">TVA</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Montant TTC</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($depenses ?? [] as $depense)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $depense->date_depense->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $depense->reference }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $depense->categorie->nom ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $depense->fournisseur->nom ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $depense->modePaiement->nom ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($depense->montant_ht, 2, ',', ' ') }} €</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($depense->montant_tva, 2, ',', ' ') }} €</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900 text-right">{{ number_format($depense->montant_ttc, 2, ',', ' ') }} €</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">Aucune dépense trouvée</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-200">
            {{ ($depenses ?? collect())->links() }}
        </div>
    </div>
</div>
@endsection