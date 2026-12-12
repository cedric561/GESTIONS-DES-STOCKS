@extends('layouts.app')

@section('title', 'Détails du client')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Page Header --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Détails du client</h1>
            <p class="mt-1 text-sm text-gray-600">Informations complètes du client</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('clients.edit', $client->id) }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Modifier
            </a>
            <a href="{{ route('clients.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Retour
            </a>
        </div>
    </div>

    {{-- Client Info Card --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm mb-6">
        <div class="p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div>
                    <h3 class="text-sm font-medium text-gray-900 mb-2">Informations personnelles</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Nom</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $client->nom }} {{ $client->prenom }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Téléphone</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $client->telephone }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Email</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $client->email ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-900 mb-2">Adresse</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Adresse</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $client->adresse ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Ville</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $client->ville ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Code postal</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $client->code_postal ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-900 mb-2">Paramètres commerciaux</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Boutique préférée</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $client->boutiquePreferee->nom ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Plafond crédit</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ number_format($client->plafond_credit, 0, ',', ' ') }} FCFA</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Délai paiement</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $client->delai_paiement }} jours</dd>
                        </div>
                    </dl>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-900 mb-2">Statut</h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $client->statut === 'actif' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ ucfirst($client->statut) }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Crédit utilisé</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ number_format($client->credits()->where('statut', '!=', 'solde')->sum('montant_restant'), 0, ',', ' ') }} FCFA</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Disponible</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ number_format($client->plafond_credit - $client->credits()->where('statut', '!=', 'solde')->sum('montant_restant'), 0, ',', ' ') }} FCFA</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    {{-- Historique des crédits --}}
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm">
        <div class="p-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Historique des crédits</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Restant</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Échéance</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($client->credits()->latest()->get() as $credit)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $credit->created_at->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ number_format($credit->montant_initial, 0, ',', ' ') }} FCFA</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ number_format($credit->montant_restant, 0, ',', ' ') }} FCFA</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                {{ match($credit->statut) {
                                    'en_cours' => 'bg-yellow-100 text-yellow-800',
                                    'solde' => 'bg-green-100 text-green-800',
                                    'en_retard' => 'bg-red-100 text-red-800',
                                    default => 'bg-gray-100 text-gray-800'
                                }} }}">
                                {{ ucfirst(str_replace('_', ' ', $credit->statut)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $credit->date_echeance ? $credit->date_echeance->format('d/m/Y') : '—' }}</td>
                        <td class="px-4 py-3 text-sm">
                            <a href="{{ route('credits-client.show', $credit->id) }}" class="text-blue-600 hover:text-blue-900">Voir</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">Aucun crédit trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection