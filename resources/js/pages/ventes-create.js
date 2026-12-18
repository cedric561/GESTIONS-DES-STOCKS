/**
 * Ventes Create Page Module
 * Gestion des lignes, filtrage par boutique et calculs de paiement.
 */

document.addEventListener('DOMContentLoaded', function () {
    const container = document.querySelector('[data-lines-container]');
    const addButton = document.querySelector('[data-add-line]');
    const template = document.querySelector('[data-line-template]');
    const boutiqueSelect = document.getElementById('boutique_id');
    const grandTotalElement = document.getElementById('grand-total');
    const montantRecuInput = document.getElementById('montant_recu');
    const resteAPayerElement = document.getElementById('reste-a-payer');
    const monnaieARendreElement = document.getElementById('monnaie-a-rendre');
    const form = document.getElementById('vente-form');

    if (!container || !addButton || !template || !form || !boutiqueSelect) {
        return;
    }

    let rowIndex = 0;

    const originalSelect = template.content.querySelector('.produit-select');

    const allOptions = originalSelect
        ? Array.from(originalSelect.options).map(option => option.cloneNode(true))
        : [];

    /**
     * Formater un montant en FCFA.
     */
    function formatMoney(amount) {
        return Math.round(amount).toLocaleString('fr-FR') + ' FCFA';
    }

    /**
     * Filtrer les produits selon la boutique sélectionnée.
     */
    function filterProducts(row) {
        const selectProduit = row.querySelector('.produit-select');
        const boutiqueId = boutiqueSelect.value;

        selectProduit.innerHTML = '';

        const defaultOption = document.createElement('option');

        defaultOption.value = '';
        defaultOption.textContent = boutiqueId
            ? '-- Sélectionner un produit --'
            : '-- Sélectionner une boutique d’abord --';

        selectProduit.appendChild(defaultOption);

        if (boutiqueId) {
            allOptions.forEach(option => {
                if (
                    option.value &&
                    option.getAttribute('data-boutique') === boutiqueId
                ) {
                    selectProduit.appendChild(option.cloneNode(true));
                }
            });
        }

        selectProduit.value = '';
        selectProduit.disabled = !boutiqueId;

        row.querySelector('.prix-input').value = '';
        row.querySelector('.total-input').value = '0 FCFA';

        updateTotals();
    }

    /**
     * Filtrer toutes les lignes.
     */
    function filterAllProducts() {
        container.querySelectorAll('.line-item').forEach(row => {
            filterProducts(row);
        });
    }

    /**
     * Ajouter une ligne de vente.
     */
    function addLine() {
        const clone = template.content.cloneNode(true);
        const row = clone.querySelector('.line-item');

        row.innerHTML = row.innerHTML.replace(/INDEX/g, rowIndex);

        rowIndex++;

        container.appendChild(row);

        attachRowEvents(row);
        filterProducts(row);
        updateTotals();
    }

    /**
     * Gérer les événements d'une ligne.
     */
    function attachRowEvents(row) {
        const selectProduit = row.querySelector('.produit-select');
        const qteInput = row.querySelector('.qte-input');
        const prixInput = row.querySelector('.prix-input');
        const totalInput = row.querySelector('.total-input');
        const removeBtn = row.querySelector('[data-remove-line]');

        selectProduit.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];

            const prix = selectedOption
                ? parseFloat(selectedOption.getAttribute('data-prix')) || 0
                : 0;

            prixInput.value = selectedOption?.value ? prix : '';

            calculateRow();
        });

        qteInput.addEventListener('input', calculateRow);

        function calculateRow() {
            const qte = parseFloat(qteInput.value) || 0;
            const prix = parseFloat(prixInput.value) || 0;

            const total = selectProduit.value ? qte * prix : 0;

            totalInput.value = formatMoney(total);

            updateTotals();
        }

        removeBtn.addEventListener('click', function () {
            const totalLines = container.querySelectorAll('.line-item').length;

            if (totalLines <= 1) {
                qteInput.value = 1;
                filterProducts(row);
            } else {
                row.remove();
            }

            updateTotals();
        });
    }

    /**
     * Calculer le total de la vente et les montants du paiement.
     */
    function updateTotals() {
        let subtotal = 0;

        container.querySelectorAll('.line-item').forEach(row => {
            const produitId = row.querySelector('.produit-select')?.value;
            const qte = parseFloat(row.querySelector('.qte-input')?.value) || 0;
            const prix = parseFloat(row.querySelector('.prix-input')?.value) || 0;

            if (produitId && qte > 0) {
                subtotal += qte * prix;
            }
        });

        // Afficher le montant total.
        if (grandTotalElement) {
            grandTotalElement.textContent = formatMoney(subtotal);
        }

        // Mettre à jour les champs cachés.
        const subtotalInput = form.querySelector('input[name="subtotal"]');
        const grandTotalInput = form.querySelector('input[name="grand_total"]');

        if (subtotalInput) {
            subtotalInput.value = subtotal;
        }

        if (grandTotalInput) {
            grandTotalInput.value = subtotal;
        }

        // Récupérer le montant réellement reçu.
        const montantRecu = Math.max(
            0,
            parseFloat(montantRecuInput?.value) || 0
        );

        // Calculer le reste à payer.
        const resteAPayer = Math.max(0, subtotal - montantRecu);

        // Calculer la monnaie à rendre.
        const monnaieARendre = Math.max(0, montantRecu - subtotal);

        if (resteAPayerElement) {
            resteAPayerElement.textContent = formatMoney(resteAPayer);
        }

        if (monnaieARendreElement) {
            monnaieARendreElement.textContent = formatMoney(monnaieARendre);
        }
    }

    // Changement de boutique.
    boutiqueSelect.addEventListener('change', function () {
        filterAllProducts();
    });

    // Ajouter un produit.
    addButton.addEventListener('click', function (event) {
        event.preventDefault();
        addLine();
    });

    // Modification du montant reçu.
    if (montantRecuInput) {
        montantRecuInput.addEventListener('input', updateTotals);
    }

    // Recalculer avant l'enregistrement.
    form.addEventListener('submit', function () {
        updateTotals();
    });

    // Première ligne au chargement.
    addLine();
});