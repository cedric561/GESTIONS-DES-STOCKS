@extends('layouts.app')

@section('title', 'Gestion TVA')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Taux de TVA</h1>
            <p class="text-gray-600 mt-1">Configurer les taux de TVA applicables</p>
        </div>
        <a href="{{ route('parametres.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
            Retour
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-medium text-gray-900">Taux existants</h2>
            <a href="{{ route('parametres.tva.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                + Nouveau taux
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Libellé</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Taux (%)</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Défaut</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Actif</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($tvas ?? [] as $index => $tva)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 font-mono">{{ $tva->code }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $tva->libelle }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ number_format($tva->taux, 2, ',', ' ') }}%</td>
                        <td class="px-4 py-3 text-sm">
                            @php
                                $type = $tva->type ?? 'normal';
                            @endphp
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $type == 'normal' ? 'bg-blue-100 text-blue-800' : ($type == 'reduit' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ ucfirst($type) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($tva->est_defaut)
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Oui</span>
                            @else
                                <span class="text-gray-400">Non</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @php
                                $actif = $tva->actif ?? true;
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $actif ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $actif ? 'Oui' : 'Non' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('parametres.tva.edit', $tva) }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium mr-3">Modifier</a>
                            @if(!$tva->est_defaut)
                                <form action="{{ route('parametres.tva.destroy', $tva) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer ce taux ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium">Supprimer</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">Aucun taux de TVA configuré</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="font-medium text-gray-900 mb-4">Configuration TVA par défaut</h2>
        <form method="POST" action="{{ route('parametres.tva.update') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">TVA par défaut (ventes)</label>
                    <select name="tva_defaut_vente_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @foreach($tvas ?? [] as $tva)
                            <option value="{{ $tva->id }}" {{ ($tva->est_defaut_vente ?? false) ? 'selected' : '' }}>{{ $tva->code }} - {{ $tva->libelle }} ({{ number_format($tva->taux, 2, ',', ' ') }}%)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">TVA par défaut (achats)</label>
                    <select name="tva_defaut_achat_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @foreach($tvas ?? [] as $tva)
                            <option value="{{ $tva->id }}" {{ ($tva->est_defaut_achat ?? false) ? 'selected' : '' }}>{{ $tva->code }} - {{ $tva->libelle }} ({{ number_format($tva->taux, 2, ',', ' ') }}%)</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Régime TVA</label>
                    <select name="regime_tva" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="reel_normal" {{ ($entreprise->regime_tva ?? '') == 'reel_normal' ? 'selected' : '' }}>Réel normal</option>
                        <option value="reel_simplifie" {{ ($entreprise->regime_tva ?? '') == 'reel_simplifie' ? 'selected' : '' }}>Réel simplifié</option>
                        <option value="franchise" {{ ($entreprise->regime_tva ?? '') == 'franchise' ? 'selected' : '' }}>Franchise en base</option>
                    </select>
                </div>
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium mt-4">Enregistrer</button>
        </form>
    </div>
</div>
@endsection