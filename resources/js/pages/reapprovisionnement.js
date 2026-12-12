/**
 * Réapprovisionnement Page Module
 * Handles purchase orders, receptions, supplier management
 */

const Reapprovisionnement = {
    /**
     * Current bon de commande being edited
     */
    currentCommande: null,

    /**
     * Line items cache
     */
    lineItems: [],

    /**
     * Initialize reapprovisionnement pages
     */
    init() {
        const page = document.body.dataset.page;

        switch (page) {
            case 'reapprovisionnement.commandes.index':
                this.initCommandesIndex();
                break;
            case 'reapprovisionnement.commandes.create':
            case 'reapprovisionnement.commandes.edit':
                this.initCommandeForm();
                break;
            case 'reapprovisionnement.commandes.show':
                this.initCommandeShow();
                break;
            case 'reapprovisionnement.receptions.index':
                this.initReceptionsIndex();
                break;
            case 'reapprovisionnement.receptions.create':
            case 'reapprovisionnement.receptions.edit':
                this.initReceptionForm();
                break;
            case 'reapprovisionnement.fournisseurs.index':
                this.initFournisseursIndex();
                break;
        }
    },

    /**
     * Initialize commandes index
     */
    initCommandesIndex() {
        const table = document.getElementById('commandes-table');
        if (!table) return;

        // Row click
        table.querySelectorAll('tbody tr[data-href]').forEach(row => {
            row.style.cursor = 'pointer';
            row.addEventListener('click', (e) => {
                if (e.target.closest('a, button, .dropdown')) return;
                window.location.href = row.dataset.href;
            });
        });

        // Filters
        const filterForm = document.getElementById('filter-form');
        if (filterForm) {
            ['statut', 'fournisseur_id', 'boutique_id', 'date_from', 'date_to'].forEach(name => {
                const input = filterForm.querySelector(`[name="${name}"]`);
                input?.addEventListener('change', () => filterForm.submit());
            });
        }

        // Actions
        table.querySelectorAll('[data-receive]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.openReceiveModal(btn.dataset.receive);
            });
        });

        table.querySelectorAll('[data-cancel-commande]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                const reason = await Confirm.withInput('Annuler ce bon de commande', { label: 'Motif', required: true });
                if (reason.confirmed) await this.cancelCommande(btn.dataset.cancelCommande, reason.value);
            });
        });

        table.querySelectorAll('[data-duplicate-commande]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                window.location.href = `/reapprovisionnement/commandes/create?duplicate=${btn.dataset.duplicateCommande}`;
            });
        });

        table.querySelectorAll('[data-print-commande]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                window.open(`/reapprovisionnement/commandes/${btn.dataset.printCommande}/print`, '_blank');
            });
        });

        // New commande
        document.getElementById('new-commande')?.addEventListener('click', () => {
            Modal.show({
                title: 'Nouveau Bon de Commande',
                url: '/reapprovisionnement/commandes/create?modal=1',
                size: 'xl',
                onConfirm: () => window.location.reload(),
            });
        });
    },

    /**
     * Initialize commande form (create/edit)
     */
    initCommandeForm() {
        const form = document.getElementById('commande-form');
        if (!form) return;

        this.lineItems = JSON.parse(form.dataset.lines || '[]');

        // Fournisseur selection
        this.initFournisseurSelection(form);

        // Line items
        this.initLineItems(form);

        // Totals
        this.initTotals(form);

        // Form validation
        form.addEventListener('submit', (e) => {
            const lines = form.querySelectorAll('[data-line]');
            const hasLines = Array.from(lines).some(line => {
                const qty = parseFloat(line.querySelector('[data-qty]')?.value) || 0;
                const produitId = line.querySelector('[name*="produit_id"]')?.value;
                return qty > 0 && produitId;
            });

            if (!hasLines) {
                e.preventDefault();
                Toast.error('Veuillez ajouter au moins un article');
            }
        });
    },

    /**
     * Initialize fournisseur selection
     * @param {HTMLFormElement} form - Form element
     */
    initFournisseurSelection(form) {
        const search = form.querySelector('[data-fournisseur-search]');
        const input = form.querySelector('[name="fournisseur_id"]');

        if (search) {
            search.addEventListener('input', debounce(async (e) => {
                const query = e.target.value.trim();
                if (query.length < 2) return;

                try {
                    const response = await fetch(`/fournisseurs/search?q=${encodeURIComponent(query)}`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    });

                    if (response.ok) {
                        const fournisseurs = await response.json();
                        this.renderFournisseurSuggestions(search, fournisseurs);
                    }
                } catch (error) {
                    console.error('Fournisseur search error:', error);
                }
            }, 300));
        }

        form.querySelector('[data-new-fournisseur]')?.addEventListener('click', () => {
            Modal.show({
                title: 'Nouveau Fournisseur',
                url: '/fournisseurs/create?modal=1',
                size: 'lg',
                onConfirm: (fournisseur) => {
                    input.value = fournisseur.id;
                    search.value = fournisseur.nom;
                    input.dispatchEvent(new Event('change'));
                },
            });
        });
    },

    /**
     * Render fournisseur suggestions
     */
    renderFournisseurSuggestions(input, fournisseurs) {
        let dropdown = input.parentNode.querySelector('.fournisseur-suggestions');
        if (!dropdown) {
            dropdown = document.createElement('div');
            dropdown.className = 'fournisseur-suggestions absolute z-50 w-full bg-white rounded-lg shadow-lg border border-gray-200 mt-1 max-h-60 overflow-auto hidden';
            input.parentNode.style.position = 'relative';
            input.parentNode.appendChild(dropdown);
        }

        if (!fournisseurs.length) {
            dropdown.classList.add('hidden');
            return;
        }

        dropdown.innerHTML = fournisseurs.map(f => `
            <button type="button" class="w-full text-left px-3 py-2 hover:bg-gray-50 border-b border-gray-100 last:border-0" data-fournisseur-id="${f.id}">
                <div class="font-medium">${this.escapeHtml(f.nom)}</div>
                <div class="text-sm text-gray-500">${this.escapeHtml(f.telephone || f.email || '')}</div>
            </button>
        `).join('');

        dropdown.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', () => {
                this.selectFournisseur(input, btn.dataset.fournisseurId, btn.querySelector('.font-medium').textContent);
                dropdown.classList.add('hidden');
            });
        });

        dropdown.classList.remove('hidden');
    },

    /**
     * Select fournisseur
     */
    selectFournisseur(input, id, name) {
        const hiddenInput = input.parentNode.querySelector('[name="fournisseur_id"]');
        if (hiddenInput) {
            hiddenInput.value = id;
            hiddenInput.dispatchEvent(new Event('change'));
        }
        input.value = name;
    },

    /**
     * Initialize line items
     * @param {HTMLFormElement} form - Form element
     */
    initLineItems(form) {
        const container = form.querySelector('[data-lines-container]');
        const addBtn = form.querySelector('[data-add-line]');
        const template = form.querySelector('[data-line-template]');

        if (!container || !addBtn || !template) return;

        this.renderLines(container, template);

        addBtn.addEventListener('click', () => this.addLine(container, template));

        container.addEventListener('click', (e) => {
            const line = e.target.closest('[data-line]');
            if (!line) return;

            if (e.target.closest('[data-remove-line]')) this.removeLine(line, form);
            else if (e.target.closest('[data-duplicate-line]')) this.duplicateLine(line, container, template);
        });

        container.addEventListener('input', (e) => {
            const line = e.target.closest('[data-line]');
            if (!line) return;

            if (e.target.matches('[data-qty], [data-price]')) {
                this.calculateLineTotal(line);
                this.calculateTotals(form);
            }
        });

        // Product search
        container.addEventListener('input', debounce((e) => {
            if (!e.target.matches('[data-produit-search]')) return;
            this.searchProduits(e.target);
        }, 300));

        container.addEventListener('click', (e) => {
            if (!e.target.closest('[data-produit-select]')) return;
            const btn = e.target.closest('[data-produit-select]');
            const line = btn.closest('[data-line]');
            this.selectProduit(line, JSON.parse(btn.dataset.produitSelect));
        });
    },

    /**
     * Render lines
     */
    renderLines(container, template) {
        container.innerHTML = '';
        this.lineItems.forEach((line, index) => this.addLine(container, template, line, index));
        if (this.lineItems.length === 0) this.addLine(container, template);
    },

    /**
     * Add line
     */
    addLine(container, template, data = null, index = null) {
        const clone = template.content.cloneNode(true);
        const line = clone.querySelector('[data-line]');
        line.dataset.index = index !== null ? index : Date.now();

        const idx = line.dataset.index;
        line.querySelectorAll('input, select').forEach(input => {
            if (input.name) input.name = input.name.replace('__INDEX__', idx);
        });

        if (data) {
            Object.entries(data).forEach(([key, value]) => {
                const input = line.querySelector(`[name*="${key}"]`);
                if (input) input.value = value;
            });
            this.calculateLineTotal(line);
        }

        container.appendChild(clone);
        line.querySelector('input:not([type="hidden"])')?.focus();
    },

    /**
     * Remove line
     */
    removeLine(line, form) {
        const container = line.parentNode;
        const lines = container.querySelectorAll('[data-line]');

        if (lines.length <= 1) {
            line.querySelectorAll('input, select').forEach(input => {
                if (input.type !== 'hidden') input.value = '';
            });
            this.calculateLineTotal(line);
        } else {
            line.remove();
        }
        this.calculateTotals(form);
    },

    /**
     * Duplicate line
     */
    duplicateLine(line, container, template) {
        const data = {};
        line.querySelectorAll('input, select').forEach(input => {
            const match = input.name.match(/lines\[(\d+)\]\[(\w+)\]/);
            if (match) data[match[2]] = input.value;
        });
        this.addLine(container, template, data);
        this.calculateTotals(line.closest('form'));
    },

    /**
     * Calculate line total
     */
    calculateLineTotal(line) {
        const qty = parseFloat(line.querySelector('[data-qty]')?.value) || 0;
        const price = parseFloat(line.querySelector('[data-price]')?.value) || 0;
        const total = qty * price;

        const totalEl = line.querySelector('[data-line-total]');
        if (totalEl) totalEl.textContent = Format.currency(total);
    },

    /**
     * Calculate totals
     */
    calculateTotals(form) {
        let subtotal = 0;
        form.querySelectorAll('[data-line]').forEach(line => {
            const qty = parseFloat(line.querySelector('[data-qty]')?.value) || 0;
            const price = parseFloat(line.querySelector('[data-price]')?.value) || 0;
            subtotal += qty * price;
        });

        const taxRate = parseFloat(form.querySelector('[data-tax-rate]')?.value) || 0;
        const taxAmount = subtotal * (taxRate / 100);
        const total = subtotal + taxAmount;

        const subtotalEl = form.querySelector('[data-subtotal]');
        const taxAmountEl = form.querySelector('[data-tax-amount]');
        const totalEl = form.querySelector('[data-total]');
        if (subtotalEl) subtotalEl.textContent = Format.currency(subtotal);
        if (taxAmountEl) taxAmountEl.textContent = Format.currency(taxAmount);
        if (totalEl) totalEl.textContent = Format.currency(total);

        const subtotalInput = form.querySelector('[name="subtotal"]');
        const taxAmountInput = form.querySelector('[name="tax_amount"]');
        const totalInput = form.querySelector('[name="total"]');
        if (subtotalInput) subtotalInput.value = subtotal.toFixed(2);
        if (taxAmountInput) taxAmountInput.value = taxAmount.toFixed(2);
        if (totalInput) totalInput.value = total.toFixed(2);
    },

    /**
     * Search produits
     */
    async searchProduits(input) {
        const query = input.value.trim();
        if (query.length < 2) return;

        const line = input.closest('[data-line]');
        let dropdown = line.querySelector('.produit-suggestions');

        if (!dropdown) {
            dropdown = document.createElement('div');
            dropdown.className = 'produit-suggestions absolute z-50 w-full bg-white rounded-lg shadow-lg border border-gray-200 mt-1 max-h-60 overflow-auto hidden';
            input.parentNode.style.position = 'relative';
            input.parentNode.appendChild(dropdown);
        }

        try {
            const response = await fetch(`/produits/search?q=${encodeURIComponent(query)}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (response.ok) {
                const produits = await response.json();

                if (!produits.length) {
                    dropdown.classList.add('hidden');
                    return;
                }

                dropdown.innerHTML = produits.map(p => `
                    <button type="button" class="w-full text-left px-3 py-2 hover:bg-gray-50 border-b border-gray-100 last:border-0" data-produit-select='${JSON.stringify(p)}'>
                        <div class="font-medium">${this.escapeHtml(p.nom)}</div>
                        <div class="text-sm text-gray-500">${this.escapeHtml(p.reference || '')} - ${Format.currency(p.prix_achat)} / ${p.unite?.symbole || ''}</div>
                    </button>
                `).join('');

                dropdown.querySelectorAll('button').forEach(btn => {
                    btn.addEventListener('click', () => {
                        this.selectProduit(line, JSON.parse(btn.dataset.produitSelect));
                        dropdown.classList.add('hidden');
                    });
                });

                dropdown.classList.remove('hidden');
            }
        } catch (error) {
            console.error('Produit search error:', error);
        }
    },

    /**
     * Select produit
     */
    selectProduit(line, produit) {
        const produitIdEl = line.querySelector('[name*="produit_id"]');
        const produitSearchEl = line.querySelector('[data-produit-search]');
        const priceEl = line.querySelector('[data-price]');
        const qtyEl = line.querySelector('[data-qty]');

        if (produitIdEl) produitIdEl.value = produit.id;
        if (produitSearchEl) produitSearchEl.value = produit.nom;
        if (priceEl) priceEl.value = produit.prix_achat || produit.prix_vente;
        if (qtyEl) qtyEl.focus();
        this.calculateLineTotal(line);
        this.calculateTotals(line.closest('form'));
    },

    /**
     * Initialize totals
     */
    initTotals(form) {
        this.calculateTotals(form);
    },

    /**
     * Initialize commande show page
     */
    initCommandeShow() {
        const container = document.getElementById('commande-show');
        if (!container) return;

        container.querySelector('[data-receive]')?.addEventListener('click', () => {
            this.openReceiveModal(container.dataset.commandeId);
        });

        container.querySelector('[data-cancel]')?.addEventListener('click', async () => {
            const reason = await Confirm.withInput('Annuler ce bon de commande', { label: 'Motif', required: true });
            if (reason.confirmed) await this.cancelCommande(container.dataset.commandeId, reason.value);
        });

        container.querySelector('[data-print]')?.addEventListener('click', () => {
            window.open(`/reapprovisionnement/commandes/${container.dataset.commandeId}/print`, '_blank');
        });
    },

    /**
     * Open receive modal
     */
    openReceiveModal(commandeId) {
        Modal.show({
            title: 'Réceptionner Commande',
            url: `/reapprovisionnement/receptions/create?commande_id=${commandeId}&modal=1`,
            size: 'xl',
            onConfirm: () => window.location.reload(),
        });
    },

    /**
     * Cancel commande
     */
    async cancelCommande(commandeId, reason) {
        try {
            const response = await fetch(`/reapprovisionnement/commandes/${commandeId}/cancel`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ reason }),
            });

            if (response.ok) {
                Toast.success('Commande annulée');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                Toast.error('Erreur');
            }
        } catch (error) {
            Toast.error('Erreur de connexion');
        }
    },

    /**
     * Initialize receptions index
     */
    initReceptionsIndex() {
        const table = document.getElementById('receptions-table');
        if (!table) return;

        // Filters
        const filterForm = document.getElementById('filter-form');
        if (filterForm) {
            ['commande_id', 'fournisseur_id', 'boutique_id', 'date_from', 'date_to'].forEach(name => {
                const input = filterForm.querySelector(`[name="${name}"]`);
                input?.addEventListener('change', () => filterForm.submit());
            });
        }

        // New reception
        document.getElementById('new-reception')?.addEventListener('click', () => {
            Modal.show({
                title: 'Nouvelle Réception',
                url: '/reapprovisionnement/receptions/create?modal=1',
                size: 'xl',
                onConfirm: () => window.location.reload(),
            });
        });
    },

    /**
     * Initialize reception form
     */
    initReceptionForm() {
        const form = document.getElementById('reception-form');
        if (!form) return;

        // Line items with received qty
        const container = form.querySelector('[data-lines-container]');
        container?.addEventListener('input', (e) => {
            if (e.target.matches('[data-qty-received]')) {
                this.validateReceivedQty(e.target);
            }
        });

        // Auto-fill from commande
        const commandeId = form.dataset.commandeId;
        if (commandeId && !form.dataset.loaded) {
            this.loadCommandeLines(commandeId, container);
            form.dataset.loaded = 'true';
        }
    },

    /**
     * Load commande lines for reception
     */
    async loadCommandeLines(commandeId, container) {
        try {
            const response = await fetch(`/reapprovisionnement/commandes/${commandeId}/lines`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (response.ok) {
                const lines = await response.json();
                const template = container.querySelector('[data-line-template]');

                container.innerHTML = '';
                lines.forEach((line, index) => {
                    const clone = template.content.cloneNode(true);
                    const lineEl = clone.querySelector('[data-line]');
                    lineEl.dataset.index = index;

                    const produitIdEl = lineEl.querySelector('[name*="produit_id"]');
                    const produitNameEl = lineEl.querySelector('[data-produit-name]');
                    const qtyCommandedEl = lineEl.querySelector('[data-qty-commanded]');
                    const qtyReceivedEl = lineEl.querySelector('[data-qty-received]');

                    if (produitIdEl) produitIdEl.value = line.produit_id;
                    if (produitNameEl) produitNameEl.textContent = line.produit_nom;
                    if (qtyCommandedEl) qtyCommandedEl.textContent = line.quantite;
                    if (qtyReceivedEl) {
                        qtyReceivedEl.value = line.quantite_restante;
                        qtyReceivedEl.max = line.quantite_restante;
                    }

                    container.appendChild(clone);
                });
            }
        } catch (error) {
            console.error('Load commande lines error:', error);
        }
    },

    /**
     * Validate received qty
     */
    validateReceivedQty(input) {
        const max = parseFloat(input.max) || Infinity;
        const value = parseFloat(input.value) || 0;

        if (value > max) {
            input.value = max;
            Toast.warning(`Quantité maximale: ${max}`);
        }
    },

    /**
     * Initialize fournisseurs index
     */
    initFournisseursIndex() {
        const table = document.getElementById('fournisseurs-table');
        if (!table) return;

        table.querySelectorAll('tbody tr[data-href]').forEach(row => {
            row.style.cursor = 'pointer';
            row.addEventListener('click', (e) => {
                if (e.target.closest('a, button, .dropdown')) return;
                window.location.href = row.dataset.href;
            });
        });
    },

    /**
     * Escape HTML
     */
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    },
};

function debounce(fn, delay) {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), delay);
    };
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => Reapprovisionnement.init());
} else {
    Reapprovisionnement.init();
}

window.Reapprovisionnement = Reapprovisionnement;
export default Reapprovisionnement;