/**
 * Ventes Create Page Module
 * Gère l'ajout des lignes de produits via <select> et les calculs automatiques
 */

document.addEventListener('DOMContentLoaded', function () {
    const container = document.querySelector('[data-lines-container]');
    const addButton = document.querySelector('[data-add-line]');
    const template = document.querySelector('[data-line-template]');
    const grandTotalElement = document.getElementById('grand-total');
    const form = document.getElementById('vente-form');

    if (!container || !addButton || !template || !form) return;

    let rowIndex = 0;

    function addLine() {
        const clone = template.content.cloneNode(true);
        const row = clone.querySelector('.line-item');

        // Remplacer INDEX par l'index numérique de la ligne
        row.innerHTML = row.innerHTML.replace(/INDEX/g, rowIndex);
        rowIndex++;

        container.appendChild(row);
        attachRowEvents(row);
        updateTotals();
    }

    function attachRowEvents(row) {
        const selectProduit = row.querySelector('.produit-select');
        const qteInput = row.querySelector('.qte-input');
        const prixInput = row.querySelector('.prix-input');
        const totalInput = row.querySelector('.total-input');
        const removeBtn = row.querySelector('[data-remove-line]');

        // Quand on change de produit dans le select
        selectProduit.addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            const prix = parseFloat(selectedOption.getAttribute('data-prix')) || 0;
            prixInput.value = prix;
            calculateRow();
        });

        qteInput.addEventListener('input', calculateRow);

        function calculateRow() {
            const qte = parseFloat(qteInput.value) || 0;
            const prix = parseFloat(prixInput.value) || 0;
            const total = qte * prix;
            totalInput.value = total.toLocaleString() + ' FCFA';
            updateTotals();
        }

        removeBtn.addEventListener('click', function () {
            const totalLines = container.querySelectorAll('.line-item').length;
            if (totalLines <= 1) {
                selectProduit.value = '';
                qteInput.value = 1;
                prixInput.value = '';
                totalInput.value = '0 FCFA';
            } else {
                row.remove();
            }
            updateTotals();
        });
    }

    function updateTotals() {
        let subtotal = 0;

        document.querySelectorAll('.line-item').forEach(row => {
            const qte = parseFloat(row.querySelector('.qte-input')?.value) || 0;
            const prix = parseFloat(row.querySelector('.prix-input')?.value) || 0;
            subtotal += qte * prix;
        });

        // Affichage visuel du grand total
        if (grandTotalElement) {
            grandTotalElement.textContent = subtotal.toLocaleString() + ' FCFA';
        }

        // Mise à jour ou création des champs cachés pour Laravel (valeurs numériques brutes)
        let subtotalInput = form.querySelector('input[name="subtotal"]');
        let grandTotalInput = form.querySelector('input[name="grand_total"]');

        if (!subtotalInput) {
            subtotalInput = document.createElement('input');
            subtotalInput.type = 'hidden';
            subtotalInput.name = 'subtotal';
            form.appendChild(subtotalInput);
        }
        if (!grandTotalInput) {
            grandTotalInput = document.createElement('input');
            grandTotalInput.type = 'hidden';
            grandTotalInput.name = 'grand_total';
            form.appendChild(grandTotalInput);
        }

        subtotalInput.value = subtotal;
        grandTotalInput.value = subtotal;
    }

    addButton.addEventListener('click', (e) => {
        e.preventDefault();
        addLine();
    });

    // S'assurer que les totaux sont recalculés juste avant la soumission du formulaire
    form.addEventListener('submit', function () {
        updateTotals();
    });

    // Ajouter une première ligne par défaut au chargement de la page
    addLine();
});