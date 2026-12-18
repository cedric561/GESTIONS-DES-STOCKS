@extends('layouts.app')

@section('title', 'Nouveau bon de commande')

@section('content')
<div class="p-6 lg:p-8">

    {{-- En-tête --}}
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">
                Nouveau bon de commande
            </h1>
            <p class="mt-1 text-sm text-gray-600">
                Créer un bon de commande fournisseur
            </p>
        </div>

        <a href="{{ route('reapprovisionnement.index') }}"
           class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
            Retour
        </a>
    </div>

    {{-- Erreurs --}}
    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="reappro-form"
          method="POST"
          action="{{ route('reapprovisionnement.bons-commande.store') }}"
          class="bg-white rounded-lg border border-gray-200 shadow-sm">

        @csrf

        <input type="hidden" name="statut" id="statut" value="brouillon">

        {{-- Informations générales --}}
        <div class="p-6 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900 mb-4">
                Informations générales
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                {{-- Boutique --}}
                <div>
                    <label for="boutique_id"
                           class="block text-sm font-medium text-gray-700 mb-1">
                        Boutique destination <span class="text-red-500">*</span>
                    </label>

                    <select id="boutique_id"
                            name="boutique_id"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">

                        <option value="">Sélectionner une boutique</option>

                        @foreach($boutiques as $boutique)
                            <option value="{{ $boutique->id }}"
                                {{ old('boutique_id', session('boutique_id')) == $boutique->id ? 'selected' : '' }}>
                                {{ $boutique->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Fournisseur --}}
                <div>
                    <label for="fournisseur_id"
                           class="block text-sm font-medium text-gray-700 mb-1">
                        Fournisseur <span class="text-red-500">*</span>
                    </label>

                    <select id="fournisseur_id"
                            name="fournisseur_id"
                            required
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">

                        <option value="">Sélectionner un fournisseur</option>

                        @foreach($fournisseurs as $fournisseur)
                            <option value="{{ $fournisseur->id }}"
                                    {{ old('fournisseur_id') == $fournisseur->id ? 'selected' : '' }}>
                                {{ $fournisseur->nom }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- Date commande --}}
                <div>
                    <label for="date_commande"
                           class="block text-sm font-medium text-gray-700 mb-1">
                        Date commande <span class="text-red-500">*</span>
                    </label>

                    <input type="date"
                           id="date_commande"
                           name="date_commande"
                           value="{{ old('date_commande', date('Y-m-d')) }}"
                           required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                </div>

                {{-- Date réception --}}
                <div>
                    <label for="date_prevue_livraison"
                           class="block text-sm font-medium text-gray-700 mb-1">
                        Réception prévue
                    </label>

                    <input type="date"
                           id="date_prevue_livraison"
                           name="date_prevue_livraison"
                           value="{{ old('date_prevue_livraison') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
        </div>

        {{-- Lignes de commande --}}
        <div class="p-6 border-b border-gray-200">

            <div class="flex items-center justify-between gap-3 mb-4">
                <h2 class="text-lg font-semibold text-gray-900">
                    Lignes de commande
                </h2>

                <button type="button"
                        id="add-line-btn"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-blue-600 hover:text-blue-700 bg-blue-50 rounded-lg">
                    + Ajouter un produit
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full" id="lines-table">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Produit
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Prix achat
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Quantité
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                Total HT
                            </th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody id="lines-tbody" class="divide-y divide-gray-200"></tbody>
                </table>
            </div>

            <div id="lines-empty" class="text-center py-8 text-gray-500">
                Aucun produit ajouté. Cliquez sur « Ajouter un produit ».
            </div>

            {{-- Modèle de ligne --}}
            <template id="line-template">
                <tr class="commande-line">

                    <td class="px-4 py-3 min-w-52">
                        <select name="lignes[INDEX][produit_id]"
                                required
                                class="produit-select w-full px-3 py-2 border border-gray-300 rounded-lg text-sm">
                            <option value="">Sélectionner un produit</option>

                            @foreach($produits as $produit)
                                <option value="{{ $produit->id }}"
                                        data-boutique="{{ $produit->boutique_id }}"
                                        data-prix="{{ $produit->prix_achat }}"
                                        data-tva="{{ $produit->tva_taux }}">
                                    {{ $produit->nom }}
                                </option>
                            @endforeach
                        </select>
                    </td>

                    <td class="px-4 py-3">
                        <input type="number"
                               name="lignes[INDEX][prix_unitaire_ht]"
                               class="prix-input w-32 px-3 py-2 border border-gray-300 rounded-lg text-sm"
                               min="0"
                               step="0.01"
                               value="0"
                               required>
                    </td>

                    <td class="px-4 py-3">
                        <input type="number"
                               name="lignes[INDEX][quantite]"
                               class="quantite-input w-24 px-3 py-2 border border-gray-300 rounded-lg text-sm"
                               min="0.001"
                               step="0.001"
                               value="1"
                               required>
                    </td>

                    <td class="px-4 py-3 text-sm font-semibold text-gray-900 whitespace-nowrap">
                        <span class="ligne-total">0 FCFA</span>
                    </td>

                    <td class="px-4 py-3 text-right">
                        <button type="button"
                                class="remove-line text-red-600 hover:text-red-800 text-sm font-medium">
                            Supprimer
                        </button>
                    </td>
                </tr>
            </template>
        </div>

        {{-- Totaux --}}
        <div class="p-6 bg-gray-50 border-t border-gray-200">

            <div class="max-w-md ml-auto space-y-3">

                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Total HT</span>
                    <span class="font-medium text-gray-900" id="total-ht">
                        0 FCFA
                    </span>
                </div>

                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Total TVA</span>
                    <span class="font-medium text-gray-900" id="total-tva">
                        0 FCFA
                    </span>
                </div>

                <div class="border-t border-gray-300 pt-3 flex justify-between text-lg font-semibold">
                    <span class="text-gray-900">Total TTC</span>
                    <span class="text-blue-600" id="total-ttc">
                        0 FCFA
                    </span>
                </div>

            </div>
        </div>

        {{-- Actions --}}
        <div class="p-6 border-t border-gray-200 flex flex-wrap items-center justify-end gap-3">

            <button type="button"
                    id="btn-brouillon"
                    class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50">
                Enregistrer brouillon
            </button>

            <button type="button"
                    id="btn-envoyer"
                    class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">
                Envoyer au fournisseur
            </button>

        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('reappro-form');
    const boutiqueSelect = document.getElementById('boutique_id');
    const fournisseurSelect = document.getElementById('fournisseur_id');
    const tbody = document.getElementById('lines-tbody');
    const template = document.getElementById('line-template');
    const empty = document.getElementById('lines-empty');

    let index = 0;

    const fournisseurOptions = [...fournisseurSelect.options]
        .map(option => option.cloneNode(true));

    const produitOptions = [...template.content.querySelector('.produit-select').options]
        .map(option => option.cloneNode(true));
// Tous les fournisseurs sont accessibles depuis toutes les boutiques.
    function afficherTousLesFournisseurs(keepValue = false) {
        const oldValue = keepValue ? fournisseurSelect.value : '';

        fournisseurSelect.replaceChildren();

        fournisseurOptions.forEach(option => {
            fournisseurSelect.appendChild(option.cloneNode(true));
        });

        fournisseurSelect.value = oldValue;

        if (fournisseurSelect.selectedIndex === -1) {
            fournisseurSelect.selectedIndex = 0;
        }
    }

// Les produits restent filtrés selon la boutique sélectionnée.
    function filtrerProduits(select) {
        const oldValue = select.value;

        select.replaceChildren();

        produitOptions.forEach(option => {
            if (
                !option.value ||
                option.dataset.boutique === boutiqueSelect.value
            ) {
                select.appendChild(option.cloneNode(true));
            }
        });

        select.value = oldValue;

        if (select.selectedIndex === -1) {
            select.selectedIndex = 0;
        }
    }

    function updateTotals() {
        let ht = 0;
        let tva = 0;

        tbody.querySelectorAll('.commande-line').forEach(row => {
            const select = row.querySelector('.produit-select');
            const prix = parseFloat(row.querySelector('.prix-input').value) || 0;
            const quantite = parseFloat(row.querySelector('.quantite-input').value) || 0;

            const selected = select.selectedOptions[0];
            const taux = parseFloat(selected?.dataset.tva) || 0;

            const total = select.value ? prix * quantite : 0;

            row.querySelector('.ligne-total').textContent =
                total.toLocaleString('fr-FR', {maximumFractionDigits: 2}) + ' FCFA';

            ht += total;
            tva += total * taux / 100;
        });

        document.getElementById('total-ht').textContent =
            ht.toLocaleString('fr-FR', {maximumFractionDigits: 2}) + ' FCFA';

        document.getElementById('total-tva').textContent =
            tva.toLocaleString('fr-FR', {maximumFractionDigits: 2}) + ' FCFA';

        document.getElementById('total-ttc').textContent =
            (ht + tva).toLocaleString('fr-FR', {maximumFractionDigits: 2}) + ' FCFA';

        empty.classList.toggle('hidden', tbody.children.length > 0);
    }

    function addLine() {

    // Vérifier qu'une boutique est sélectionnée
    if (!boutiqueSelect.value) {
        boutiqueSelect.reportValidity();
        return;
    }

    // Cloner le modèle
    const clone = template.content.cloneNode(true);

    const row = clone.querySelector('.commande-line');

    // Générer les noms des champs
    row.querySelectorAll('[name]').forEach(input => {
        input.name = input.name.replace('INDEX', index);
    });

    index++;

    const select = row.querySelector('.produit-select');
    const prix = row.querySelector('.prix-input');
    const quantite = row.querySelector('.quantite-input');

    // Filtrer les produits selon la boutique
    filtrerProduits(select);

    // Sélectionner un produit
    select.addEventListener('change', function () {

        const option = select.selectedOptions[0];

        prix.value = option?.dataset.prix || 0;

        updateTotals();
    });

    // Modifier le prix
    prix.addEventListener('input', updateTotals);

    // Modifier la quantité
    quantite.addEventListener('input', updateTotals);

    // Supprimer une ligne
    row.querySelector('.remove-line').addEventListener('click', function () {

        row.remove();

        updateTotals();
    });

    // Ajouter la ligne au tableau
    tbody.appendChild(row);

    updateTotals();
}

    boutiqueSelect.addEventListener('change', function () {
        afficherTousLesFournisseurs();
        tbody.replaceChildren();
        updateTotals();
    });

    document.getElementById('add-line-btn')
        .addEventListener('click', addLine);

    function submitCommande(statut) {
        if (!form.reportValidity()) return;

        if (tbody.querySelectorAll('.commande-line').length === 0) {
            alert('Veuillez ajouter au moins un produit.');
            return;
        }

        for (const row of tbody.querySelectorAll('.commande-line')) {
            if (!row.querySelector('.produit-select').value) {
                alert('Veuillez sélectionner un produit dans chaque ligne.');
                return;
            }
        }

        document.getElementById('statut').value = statut;
        form.requestSubmit();
    }

    document.getElementById('btn-brouillon')
        .addEventListener('click', () => submitCommande('brouillon'));

    document.getElementById('btn-envoyer')
        .addEventListener('click', () => submitCommande('envoye'));

    // Filtrer les fournisseurs au chargement.
    afficherTousLesFournisseurs(true);
    updateTotals();
});
</script>
@endpush