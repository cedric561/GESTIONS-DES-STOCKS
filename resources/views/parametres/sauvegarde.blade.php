@extends('layouts.app')

@section('title', 'Sauvegarde & Restauration')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Sauvegarde & Restauration</h1>
            <p class="text-gray-600 mt-1">Gérer les sauvegardes de la base de données</p>
        </div>
        <a href="{{ route('parametres.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
            Retour
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="font-medium text-gray-900 mb-4">Créer une sauvegarde</h2>
            <p class="text-gray-500 text-sm mb-4">Générer une archive complète de la base de données (structure + données)</p>
            <form method="POST" action="{{ route('parametres.sauvegarde.create') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom de la sauvegarde</label>
                    <input type="text" name="nom" value="sauvegarde_{{ date('Y-m-d_H-i-s') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 font-mono">
                </div>
                <div class="flex items-center">
                    <input type="checkbox" name="compresser" id="compresser" checked class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <label for="compresser" class="ml-2 text-sm text-gray-700">Compresser (ZIP)</label>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" name="inclure_fichiers" id="inclure_fichiers" class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <label for="inclure_fichiers" class="ml-2 text-sm text-gray-700">Inclure les fichiers uploadés (logos, documents)</label>
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium w-full">
                    Créer la sauvegarde
                </button>
            </form>
        </div>

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="font-medium text-gray-900 mb-4">Restaurer une sauvegarde</h2>
            <p class="text-gray-500 text-sm mb-4 text-red-600"><strong>Attention :</strong> Cette action écrase toutes les données actuelles. Irréversible.</p>
            <form method="POST" action="{{ route('parametres.sauvegarde.restaurer') }}" class="space-y-4" enctype="multipart/form-data" onsubmit="return confirm('Êtes-vous sûr de vouloir restaurer ? Toutes les données actuelles seront PERDUES.')">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fichier de sauvegarde (.sql ou .zip)</label>
                    <input type="file" name="fichier" accept=".sql,.zip" required class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>
                <div class="flex items-center">
                    <input type="checkbox" name="confirmation" id="confirmation" required class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    <label for="confirmation" class="ml-2 text-sm text-gray-700">Je confirme vouloir écraser les données actuelles</label>
                </div>
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 font-medium w-full">
                    Restaurer
                </button>
            </form>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <h2 class="font-medium text-gray-900 mb-4">Sauvegardes existantes</h2>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">#</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nom</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Taille</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($sauvegardes ?? [] as $index => $sauvegarde)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 font-mono">{{ $sauvegarde->nom }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900 text-right">{{ $sauvegarde->taille_humaine ?? $sauvegarde->taille }}</td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $sauvegarde->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ str_ends_with($sauvegarde->nom, '.zip') ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                                {{ str_ends_with($sauvegarde->nom, '.zip') ? 'ZIP' : 'SQL' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('parametres.sauvegarde.download', $sauvegarde->nom) }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium mr-3">Télécharger</a>
                            <form action="{{ route('parametres.sauvegarde.delete', $sauvegarde->nom) }}" method="POST" class="inline" onsubmit="return confirm('Supprimer cette sauvegarde ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm font-medium">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">Aucune sauvegarde trouvée</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <h2 class="font-medium text-gray-900 mb-4">Planification automatique</h2>
        <form method="POST" action="{{ route('parametres.sauvegarde.updateAuto') }}" class="space-y-4">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fréquence</label>
                    <select name="frequence" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="none" {{ ($config['sauvegarde_auto_frequence'] ?? 'none') == 'none' ? 'selected' : '' }}>Désactivé</option>
                        <option value="daily" {{ ($config['sauvegarde_auto_frequence'] ?? 'none') == 'daily' ? 'selected' : '' }}>Quotidien</option>
                        <option value="weekly" {{ ($config['sauvegarde_auto_frequence'] ?? 'none') == 'weekly' ? 'selected' : '' }}>Hebdomadaire</option>
                        <option value="monthly" {{ ($config['sauvegarde_auto_frequence'] ?? 'none') == 'monthly' ? 'selected' : '' }}>Mensuel</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Heure (si quotidien)</label>
                    <input type="time" name="heure" value="{{ $config['sauvegarde_auto_heure'] ?? '02:00' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Rétention (jours)</label>
                    <input type="number" name="retention" value="{{ $config['sauvegarde_auto_retention'] ?? 30 }}" min="1" max="365" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
            </div>
            <div class="flex items-center">
                <input type="checkbox" name="compresser_auto" id="compresser_auto" {{ ($config['sauvegarde_auto_compresser'] ?? true) ? 'checked' : '' }} class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                <label for="compresser_auto" class="ml-2 text-sm text-gray-700">Compresser automatiquement</label>
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">Enregistrer la planification</button>
        </form>
    </div>
</div>
@endsection