@extends('layouts.app')

@section('title', 'Mouvements de caisse')

@section('content')
<div class="p-6 lg:p-8">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <h1 class="text-2xl font-semibold text-gray-900">Mouvements de caisse</h1>
        <div class="flex gap-3">
            <a href="{{ route('caisse.index') }}" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700">Caisses</a>
            <a href="{{ route('caisse.mouvements.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg">Nouveau mouvement</a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Caisse</th>
                    <th class="px-4 py-3">Type</th>
                    <th class="px-4 py-3">Libellé</th>
                    <th class="px-4 py-3 text-right">Montant</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($mouvements as $mouvement)
                    <tr>
                        <td class="px-4 py-3">{{ $mouvement->date_mouvement->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">{{ $mouvement->session->caisse->nom }}</td>
                        <td class="px-4 py-3">{{ \App\Models\MouvementCaisse::TYPES[$mouvement->type] ?? $mouvement->type }}</td>
                        <td class="px-4 py-3">{{ $mouvement->libelle }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format($mouvement->montant, 0, ',', ' ') }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('caisse.mouvements.show', $mouvement) }}" class="text-indigo-600">Voir</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">Aucun mouvement enregistré.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $mouvements->links() }}</div>
</div>
@endsection
