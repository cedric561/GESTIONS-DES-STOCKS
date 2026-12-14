@extends('layouts.app')

@section('title', 'Paramètres Entreprise')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Informations Entreprise</h1>
            <p class="text-gray-600 mt-1">Informations légales et identifiants de l'entreprise</p>
        </div>
        <a href="{{ route('parametres.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium">
            Retour
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
        <form method="POST" action="{{ route('parametres.entreprise.update') }}" class="space-y-6" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b border-gray-200">Identité</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Raison sociale <span class="text-red-500">*</span></label>
                        <input type="text" name="raison_sociale" value="{{ $entreprise->raison_sociale ?? '' }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nom commercial</label>
                        <input type="text" name="nom_commercial" value="{{ $entreprise->nom_commercial ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">SIRET <span class="text-red-500">*</span></label>
                        <input type="text" name="siret" value="{{ $entreprise->siret ?? '' }}" placeholder="123 456 789 00012" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">TVA Intracommunautaire</label>
                        <input type="text" name="tva_intra" value="{{ $entreprise->tva_intra ?? '' }}" placeholder="FR12 345 678 901" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Code APE / NAF</label>
                        <input type="text" name="code_ape" value="{{ $entreprise->code_ape ?? '' }}" placeholder="4711Z" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Forme juridique</label>
                        <select name="forme_juridique" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Sélectionner</option>
                            <option value="SARL" {{ ($entreprise->forme_juridique ?? '') == 'SARL' ? 'selected' : '' }}>SARL</option>
                            <option value="EURL" {{ ($entreprise->forme_juridique ?? '') == 'EURL' ? 'selected' : '' }}>EURL</option>
                            <option value="SAS" {{ ($entreprise->forme_juridique ?? '') == 'SAS' ? 'selected' : '' }}>SAS</option>
                            <option value="SASU" {{ ($entreprise->forme_juridique ?? '') == 'SASU' ? 'selected' : '' }}>SASU</option>
                            <option value="SA" {{ ($entreprise->forme_juridique ?? '') == 'SA' ? 'selected' : '' }}>SA</option>
                            <option value="EI" {{ ($entreprise->forme_juridique ?? '') == 'EI' ? 'selected' : '' }}>Entreprise Individuelle</option>
                            <option value="AUTO" {{ ($entreprise->forme_juridique ?? '') == 'AUTO' ? 'selected' : '' }}>Auto-entrepreneur</option>
                        </select>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b border-gray-200">Adresse</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Adresse <span class="text-red-500">*</span></label>
                        <input type="text" name="adresse" value="{{ $entreprise->adresse ?? '' }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Code postal <span class="text-red-500">*</span></label>
                        <input type="text" name="code_postal" value="{{ $entreprise->code_postal ?? '' }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ville <span class="text-red-500">*</span></label>
                        <input type="text" name="ville" value="{{ $entreprise->ville ?? '' }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pays</label>
                        <input type="text" name="pays" value="{{ $entreprise->pays ?? 'France' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b border-gray-200">Contact</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                        <input type="tel" name="telephone" value="{{ $entreprise->telephone ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" name="email" value="{{ $entreprise->email ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Site web</label>
                        <input type="url" name="site_web" value="{{ $entreprise->site_web ?? '' }}" placeholder="https://www.monentreprise.fr" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b border-gray-200">Logo & Documents</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Logo</label>
                        <input type="file" name="logo" accept="image/*" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        @if($entreprise->logo ?? false)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $entreprise->logo) }}" alt="Logo" class="h-16 w-auto border border-gray-200 rounded">
                            </div>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cachet / Signature</label>
                        <input type="file" name="cachet" accept="image/*" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        @if($entreprise->cachet ?? false)
                            <div class="mt-2">
                                <img src="{{ asset('storage/' . $entreprise->cachet) }}" alt="Cachet" class="h-16 w-auto border border-gray-200 rounded">
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-medium text-gray-900 mb-4 pb-2 border-b border-gray-200">Banque</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Établissement</label>
                        <input type="text" name="banque_nom" value="{{ $entreprise->banque_nom ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">IBAN</label>
                        <input type="text" name="iban" value="{{ $entreprise->iban ?? '' }}" placeholder="FR76 1234 5678 9012 3456 7890 123" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">BIC</label>
                        <input type="text" name="bic" value="{{ $entreprise->bic ?? '' }}" placeholder="BANKFRPP" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Domiciliation</label>
                        <input type="text" name="banque_domiciliation" value="{{ $entreprise->banque_domiciliation ?? '' }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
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