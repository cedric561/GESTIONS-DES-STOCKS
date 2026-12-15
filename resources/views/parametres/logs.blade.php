@extends('layouts.app')

@section('title', 'Logs & Audit')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    {{-- En-tête --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Logs & Audit</h1>
            <p class="text-gray-600 mt-1">Historique des actions, erreurs et événements système</p>
        </div>
        <a href="{{ route('parametres.index') }}"
           class="inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 font-medium transition-colors">
            Retour
        </a>
    </div>

    {{-- Filtres --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Niveau</label>
                <select name="level"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Tous</option>
                    <option value="emergency" {{ request('level') == 'emergency' ? 'selected' : '' }}>Emergency</option>
                    <option value="alert" {{ request('level') == 'alert' ? 'selected' : '' }}>Alert</option>
                    <option value="critical" {{ request('level') == 'critical' ? 'selected' : '' }}>Critical</option>
                    <option value="error" {{ request('level') == 'error' ? 'selected' : '' }}>Error</option>
                    <option value="warning" {{ request('level') == 'warning' ? 'selected' : '' }}>Warning</option>
                    <option value="notice" {{ request('level') == 'notice' ? 'selected' : '' }}>Notice</option>
                    <option value="info" {{ request('level') == 'info' ? 'selected' : '' }}>Info</option>
                    <option value="debug" {{ request('level') == 'debug' ? 'selected' : '' }}>Debug</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Date début</label>
                <input type="date" name="date_debut" value="{{ request('date_debut') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Date fin</label>
                <input type="date" name="date_fin" value="{{ request('date_fin') }}"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Utilisateur</label>
                <select name="user_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Tous</option>
                    @foreach($users ?? [] as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-end">
                <button type="submit"
                        class="w-full px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium text-sm transition-colors">
                    Filtrer
                </button>
            </div>
        </form>
    </div>

    {{-- Tableau des logs --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-6 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <h2 class="font-semibold text-gray-900">Journal d'audit</h2>

            <form action="{{ route('parametres.logs.export') }}" method="POST">
                @csrf
                <input type="hidden" name="level" value="{{ request('level') }}">
                <input type="hidden" name="date_debut" value="{{ request('date_debut') }}">
                <input type="hidden" name="date_fin" value="{{ request('date_fin') }}">
                <input type="hidden" name="user_id" value="{{ request('user_id') }}">
                <button type="submit"
                        class="inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 text-sm font-medium transition-colors">
                    Exporter CSV
                </button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Niveau</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Utilisateur</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Détails</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($logs ?? [] as $log)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-sm text-gray-900 whitespace-nowrap">
                                {{ $log->created_at?->format('d/m/Y H:i:s') ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @php
                                    $level = $log->level ?? 'info';
                                    $colors = [
                                        'emergency' => 'bg-purple-100 text-purple-800',
                                        'alert'     => 'bg-red-100 text-red-800',
                                        'critical'  => 'bg-red-100 text-red-800',
                                        'error'     => 'bg-red-100 text-red-800',
                                        'warning'   => 'bg-yellow-100 text-yellow-800',
                                        'notice'    => 'bg-blue-100 text-blue-800',
                                        'info'      => 'bg-green-100 text-green-800',
                                        'debug'     => 'bg-gray-100 text-gray-800',
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $colors[$level] ?? 'bg-gray-100 text-gray-800' }}">
                                    {{ strtoupper($level) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900">
                                {{ $log->user?->name ?? 'Système' }}
                            </td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                {{ $log->action ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600 max-w-xs truncate" title="{{ $log->description ?? '' }}">
                                {{ $log->description ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500 font-mono text-xs">
                                {{ $log->ip ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button type="button"
                                        onclick="showLogDetails({{ $log->id }})"
                                        class="text-blue-600 hover:text-blue-800 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-blue-500 rounded">
                                    Voir
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-gray-500">
                                Aucun log trouvé
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(isset($logs) && $logs->hasPages())
            <div class="px-5 py-4 border-t border-gray-200">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

    {{-- Nettoyage des logs --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
        <h2 class="font-semibold text-gray-900 mb-1">Nettoyage des logs</h2>
        <p class="text-gray-500 text-sm mb-5">Supprimer les anciens logs pour libérer de l'espace disque</p>

        <form method="POST"
              action="{{ route('parametres.logs.clean') }}"
              class="space-y-4"
              onsubmit="return confirm('Supprimer les logs sélectionnés ? Cette action est irréversible.')">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Supprimer les logs antérieurs à
                    </label>
                    <input type="date"
                           name="avant_date"
                           value="{{ now()->subDays(90)->format('Y-m-d') }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        Niveau minimum à conserver
                    </label>
                    <select name="min_level"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="debug">Tout conserver</option>
                        <option value="info">Info et +</option>
                        <option value="notice">Notice et +</option>
                        <option value="warning" selected>Warning et +</option>
                        <option value="error">Error et +</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button type="submit"
                            class="w-full px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium text-sm transition-colors">
                        Nettoyer
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function showLogDetails(logId) {
    fetch(`/parametres/logs/${logId}/details`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur lors du chargement des détails');
            }
            return response.json();
        })
        .then(data => {
            // Supprime une éventuelle modal déjà ouverte
            document.querySelectorAll('.log-details-modal').forEach(el => el.remove());

            const modal = document.createElement('div');
            modal.className = 'log-details-modal fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4';
            modal.innerHTML = `
                <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full max-h-[85vh] overflow-hidden flex flex-col">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Détails du log #${logId}</h3>
                        <button type="button"
                                onclick="this.closest('.log-details-modal').remove()"
                                class="text-gray-400 hover:text-gray-600 text-2xl leading-none focus:outline-none focus:ring-2 focus:ring-blue-500 rounded p-1">
                            &times;
                        </button>
                    </div>
                    <div class="p-6 overflow-y-auto space-y-4 text-sm">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <span class="font-medium text-gray-500">Niveau</span>
                                <div class="mt-1">${data.level ?? '-'}</div>
                            </div>
                            <div>
                                <span class="font-medium text-gray-500">Action</span>
                                <div class="mt-1 font-medium">${data.action ?? '-'}</div>
                            </div>
                            <div class="sm:col-span-2">
                                <span class="font-medium text-gray-500">Description</span>
                                <div class="mt-1">${data.description ?? '-'}</div>
                            </div>
                            <div>
                                <span class="font-medium text-gray-500">Utilisateur</span>
                                <div class="mt-1">${data.user_name ?? 'Système'}</div>
                            </div>
                            <div>
                                <span class="font-medium text-gray-500">IP</span>
                                <div class="mt-1 font-mono text-xs">${data.ip ?? '-'}</div>
                            </div>
                            <div class="sm:col-span-2">
                                <span class="font-medium text-gray-500">User Agent</span>
                                <div class="mt-1 font-mono text-xs break-all">${data.user_agent ?? '-'}</div>
                            </div>
                            <div class="sm:col-span-2">
                                <span class="font-medium text-gray-500">URL</span>
                                <div class="mt-1 font-mono text-xs break-all">${data.url ?? '-'}</div>
                            </div>
                            <div>
                                <span class="font-medium text-gray-500">Méthode</span>
                                <div class="mt-1">${data.method ?? '-'}</div>
                            </div>
                        </div>
                        <div>
                            <span class="font-medium text-gray-500">Données (context)</span>
                            <pre class="mt-2 bg-gray-50 border border-gray-200 p-4 rounded-lg text-xs overflow-x-auto">${JSON.stringify(data.context ?? {}, null, 2)}</pre>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);

            // Fermeture en cliquant en dehors
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.remove();
                }
            });
        })
        .catch(error => {
            console.error(error);
            alert('Impossible de charger les détails du log.');
        });
}
</script>
@endpush