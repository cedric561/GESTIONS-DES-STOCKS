@extends('layouts.app')

@section('title', 'Logs & Audit')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Logs & Audit</h1>
            <p class="text-gray-600 mt-1">Historique des actions, erreurs et événements système</p>
        </div>
        <a href="{{ route('parametres.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
            Retour
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Niveau</label>
                <select name="level" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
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
                <label class="block text-sm font-medium text-gray-700 mb-1">Date début</label>
                <input type="date" name="date_debut" value="{{ request('date_debut') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date fin</label>
                <input type="date" name="date_fin" value="{{ request('date_fin') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Utilisateur</label>
                <select name="user_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Tous</option>
                    @foreach($users ?? [] as $user)
                        <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">Filtrer</button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
        <div class="p-4 border-b border-gray-200 flex items-center justify-between">
            <h2 class="font-medium text-gray-900">Journal d'audit</h2>
            <form action="{{ route('parametres.logs.export') }}" method="POST" class="inline">
                @csrf
                <input type="hidden" name="level" value="{{ request('level') }}">
                <input type="hidden" name="date_debut" value="{{ request('date_debut') }}">
                <input type="hidden" name="date_fin" value="{{ request('date_fin') }}">
                <input type="hidden" name="user_id" value="{{ request('user_id') }}">
                <button type="submit" class="px-3 py-1 bg-gray-100 text-gray-700 rounded hover:bg-gray-200 text-sm">Exporter CSV</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Niveau</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Utilisateur</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">IP</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Détails</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($logs ?? [] as $log)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm text-gray-900 whitespace-nowrap">{{ $log->created_at?->format('d/m/Y H:i:s') ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm">
                            @php
                                $level = $log->level ?? 'info';
                                $colors = [
                                    'emergency' => 'bg-purple-100 text-purple-800',
                                    'alert' => 'bg-red-100 text-red-800',
                                    'critical' => 'bg-red-100 text-red-800',
                                    'error' => 'bg-red-100 text-red-800',
                                    'warning' => 'bg-yellow-100 text-yellow-800',
                                    'notice' => 'bg-blue-100 text-blue-800',
                                    'info' => 'bg-green-100 text-green-800',
                                    'debug' => 'bg-gray-100 text-gray-800',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $colors[$level] ?? 'bg-gray-100 text-gray-800' }}">
                                {{ strtoupper($level) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $log->user?->name ?? 'Système' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 font-medium">{{ $log->action ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600 max-w-xs truncate">{{ $log->description ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-500 font-mono">{{ $log->ip ?? '-' }}</td>
                        <td class="px-4 py-3 text-right">
                            <button onclick="showLogDetails({{ $log->id }})" class="text-blue-600 hover:text-blue-900 text-sm font-medium">Voir</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">Aucun log trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-200">
            {{ ($logs ?? collect())->links() }}
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mt-6">
        <h2 class="font-medium text-gray-900 mb-4">Nettoyage des logs</h2>
        <p class="text-gray-500 text-sm mb-4">Supprimer les anciens logs pour libérer de l'espace</p>
        <form method="POST" action="{{ route('parametres.logs.clean') }}" class="space-y-4" onsubmit="return confirm('Supprimer les logs sélectionnés ? Cette action est irréversible.')">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Supprimer les logs antérieurs à</label>
                    <input type="date" name="avant_date" value="{{ now()->subDays(90)->format('Y-m-d') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Niveau minimum à conserver</label>
                    <select name="min_level" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="debug">Tout conserver</option>
                        <option value="info">Info et +</option>
                        <option value="notice">Notice et +</option>
                        <option value="warning" selected>Warning et +</option>
                        <option value="error">Error et +</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium w-full">Nettoyer</button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function showLogDetails(logId) {
    fetch(`/parametres/logs/${logId}/details`)
        .then(response => response.json())
        .then(data => {
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50';
            modal.innerHTML = `
                <div class="bg-white rounded-lg p-6 max-w-2xl w-full mx-4 max-h-[80vh] overflow-auto">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium">Détails du log #${logId}</h3>
                        <button onclick="this.closest('.fixed').remove()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
                    </div>
                    <div class="space-y-3 text-sm">
                        <div><strong>Niveau :</strong> <span class="ml-2">${data.level}</span></div>
                        <div><strong>Action :</strong> <span class="ml-2">${data.action}</span></div>
                        <div><strong>Description :</strong> <span class="ml-2">${data.description}</span></div>
                        <div><strong>Utilisateur :</strong> <span class="ml-2">${data.user_name}</span></div>
                        <div><strong>IP :</strong> <span class="ml-2 font-mono">${data.ip}</span></div>
                        <div><strong>User Agent :</strong> <span class="ml-2 font-mono text-xs">${data.user_agent}</span></div>
                        <div><strong>URL :</strong> <span class="ml-2 font-mono text-xs">${data.url}</span></div>
                        <div><strong>Méthode :</strong> <span class="ml-2">${data.method}</span></div>
                        <div><strong>Données :</strong></div>
                        <pre class="bg-gray-100 p-3 rounded text-xs overflow-auto">${JSON.stringify(data.context, null, 2)}</pre>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        });
}
</script>
@endpush