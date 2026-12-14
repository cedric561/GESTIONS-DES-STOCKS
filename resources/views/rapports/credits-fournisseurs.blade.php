@extends('layouts.app')

@section('title', 'Rapport Crédits Fournisseurs')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Rapport Crédits Fournisseurs</h1>
            <p class="text-gray-600 mt-1">Dettes fournisseurs, échéances et lettrés</p>
        </div>
        <a href="{{ route('rapports.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
            Retour
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Statut</label>
                <select name="statut" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Tous</option>
                    <option value="en_cours" {{ request('statut') === 'en_cours' ? 'selected' : '' }}>En cours</option>
                    <option value="en_retard" {{ request('statut') === 'en_retard' ? 'selected' : '' }}>En retard</option>
                    <option value="solde" {{ request('statut') === 'solde' ? 'selected' : '' }}>Soldé</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Fournisseur</label>
                <select name="fournisseur_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Tous</option>
                    @foreach($fournisseurs ?? [] as $fournisseur)
                        <option value="{{ $fournisseur->id }}" {{ request('fournisseur_id') == $fournisseur->id ? 'selected' : '' }}>{{ $fournisseur->nom }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">Filtrer</button>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Dettes totales</p>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($dettes_totales ?? 0, 2, ',', ' ') }} €</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">En retard</p>
            <p class="text-2xl font-bold text-red-600">{{ number_format($en_retard ?? 0, 2, ',', ' ') }} €</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">À échéance (30j)</p>
            <p class="text-2xl font-bold text-yellow-600">{{ number_format($a_echeance ?? 0, 2, ',', ' ') }} €</p>
        </div>
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <p class="text-sm text-gray-500">Nb crédits actifs</p>
            <p class="text-2xl font-bold text-gray-900">{{ $nb_credits ?? 0 }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-medium text-gray-900">Liste des crédits fournisseurs</h2>
            <form action="{{ route('rapports.export') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="type" value="credits-fournisseur">
                <button type="submit" class="px-3 py-1 bg-gray-100 text-gray-700 rounded hover:bg-gray-200 text-sm">Exporter</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Numéro</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fournisseur</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Échéance</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Montant</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Payé</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Restant</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($credits ?? [] as $credit)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $credit->numero }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $credit->fournisseur->nom }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $credit->date_credit->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $credit->date_echeance->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($credit->montant, 2, ',', ' ') }} €</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($credit->montant_paye, 2, ',', ' ') }} €</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900 text-right">{{ number_format($credit->montant - $credit->montant_paye, 2, ',', ' ') }} €</td>
                        <td class="px-4 py-3">
                            @php
                                $statut = $credit->statut;
                                $class = 'bg-gray-100 text-gray-800';
                                if ($statut === 'en_cours') $class = 'bg-blue-100 text-blue-800';
                                elseif ($statut === 'en_retard') $class = 'bg-red-100 text-red-800';
                                elseif ($statut === 'solde') $class = 'bg-green-100 text-green-800';
                            @endphp
                            <span class="px-2 py-1 text-xs rounded-full {{ $class }}">{{ ucfirst(str_replace('_', ' ', $statut)) }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">Aucun crédit trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-200">
            {{ ($credits ?? collect())->links() }}
        </div>
    </div>
</div>
@endsection