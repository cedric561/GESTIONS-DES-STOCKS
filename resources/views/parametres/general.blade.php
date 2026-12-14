@extends('layouts.app')

@section('title', 'Paramètres généraux')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Paramètres généraux</h1>
            <p class="text-gray-600 mt-1">Configuration globale de l'application</p>
        </div>
        <a href="{{ route('parametres.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
            Retour
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <form method="POST" action="{{ route('parametres.general.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b border-gray-200">Application</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom de l'application</label>
                        <input type="text" name="app_name" value="{{ config('app.name') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fuseau horaire</label>
                        <select name="timezone" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="Europe/Paris" {{ config('app.timezone') == 'Europe/Paris' ? 'selected' : '' }}>Europe/Paris</option>
                            <option value="UTC" {{ config('app.timezone') == 'UTC' ? 'selected' : '' }}>UTC</option>
                            <option value="Africa/Abidjan" {{ config('app.timezone') == 'Africa/Abidjan' ? 'selected' : '' }}>Africa/Abidjan</option>
                            <option value="Africa/Dakar" {{ config('app.timezone') == 'Africa/Dakar' ? 'selected' : '' }}>Africa/Dakar</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Langue par défaut</label>
                        <select name="locale" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="fr" {{ config('app.locale') == 'fr' ? 'selected' : '' }}>Français</option>
                            <option value="en" {{ config('app.locale') == 'en' ? 'selected' : '' }}>English</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Devises</label>
                        <select name="currency" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="EUR" {{ config('app.currency') == 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                            <option value="USD" {{ config('app.currency') == 'USD' ? 'selected' : '' }}>USD ($)</option>
                            <option value="XOF" {{ config('app.currency') == 'XOF' ? 'selected' : '' }}>XOF (FCFA)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b border-gray-200">Affichage</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pagination par défaut</label>
                        <input type="number" name="pagination" value="{{ config('app.pagination', 15) }}" min="5" max="100" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Format de date</label>
                        <select name="date_format" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="d/m/Y" {{ config('app.date_format') == 'd/m/Y' ? 'selected' : '' }}>JJ/MM/AAAA</option>
                            <option value="Y-m-d" {{ config('app.date_format') == 'Y-m-d' ? 'selected' : '' }}>AAAA-MM-JJ</option>
                            <option value="d/m/Y H:i" {{ config('app.date_format') == 'd/m/Y H:i' ? 'selected' : '' }}>JJ/MM/AAAA HH:MM</option>
                        </select>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="dark_mode" id="dark_mode" {{ config('app.dark_mode') ? 'checked' : '' }} class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <label for="dark_mode" class="ml-2 text-sm text-gray-700">Mode sombre par défaut</label>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b border-gray-200">Notifications</h3>
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">Email pour les alertes stock bas</p>
                            <p class="text-sm text-gray-500">Recevoir une notification quand un produit passe sous le seuil</p>
                        </div>
                        <input type="checkbox" name="notify_stock_low" {{ config('app.notify_stock_low') ? 'checked' : '' }} class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">Email pour les crédits en retard</p>
                            <p class="text-sm text-gray-500">Relance automatique des clients/fournisseurs en retard</p>
                        </div>
                        <input type="checkbox" name="notify_credit_late" {{ config('app.notify_credit_late') ? 'checked' : '' }} class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    </div>
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-900">Rapport quotidien par email</p>
                            <p class="text-sm text-gray-500">Résumé des ventes, caisses, stocks chaque matin</p>
                        </div>
                        <input type="checkbox" name="daily_report" {{ config('app.daily_report') ? 'checked' : '' }} class="h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                    </div>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-200">
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                    Enregistrer
                </button>
            </div>
        </form>
    </div>
</div>
@endsection