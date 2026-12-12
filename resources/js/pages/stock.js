/**
 * Stock Page Module
 * Handles stock management: inventory, movements, alerts, transfers
 */

const Stock = {
    /**
     * Current filters
     */
    filters: {},

    /**
     * Initialize stock pages
     */
    init() {
        const page = document.body.dataset.page;

        switch (page) {
            case 'stock.index':
                this.initIndexPage();
                break;
            case 'stock.mouvements':
                this.initMouvementsPage();
                break;
            case 'stock.alertes':
                this.initAlertesPage();
                break;
            case 'stock.transferts':
                this.initTransfertsPage();
                break;
            case 'stock.inventaire':
                this.initInventairePage();
                break;
        }
    },

    /**
     * Initialize stock index page
     */
    initIndexPage() {
        const table = document.getElementById('stock-table');
        if (!table) return;

        // Row click to show product
        table.querySelectorAll('tbody tr[data-href]').forEach(row => {
            row.style.cursor = 'pointer';
            row.addEventListener('click', (e) => {
                if (e.target.closest('a, button, .dropdown')) return;
                window.location.href = row.dataset.href;
            });
        });

        // Filters
        this.initFilters(table);

        // Quick actions
        table.querySelectorAll('[data-adjust-stock]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.openAdjustModal(btn.dataset.adjustStock);
            });
        });

        table.querySelectorAll('[data-view-movements]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                window.location.href = `/stock/${btn.dataset.viewMovements}/mouvements`;
            });
        });

        // Export
        document.getElementById('export-stock')?.addEventListener('click', () => this.exportStock());

        // Print inventory
        document.getElementById('print-inventory')?.addEventListener('click', () => this.printInventory());
    },

    /**
     * Initialize filters
     * @param {HTMLTableElement} table - Table element
     */
    initFilters(table) {
        const filterForm = document.getElementById('filter-form');
        if (!filterForm) return;

        // Category filter
        filterForm.querySelector('[name="categorie_id"]')?.addEventListener('change', () => filterForm.submit());

        // Brand filter
        filterForm.querySelector('[name="marque_id"]')?.addEventListener('change', () => filterForm.submit());

        // Status filter (rupture, faible, normal, excess)
        filterForm.querySelector('[name="status"]')?.addEventListener('change', () => filterForm.submit());

        // Boutique filter
        filterForm.querySelector('[name="boutique_id"]')?.addEventListener('change', () => filterForm.submit());

        // Search with debounce
        const search = filterForm.querySelector('[name="search"]');
        if (search) {
            let timer;
            search.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(() => filterForm.submit(), 300);
            });
        }

        // Show only alerts checkbox
        filterForm.querySelector('[name="alerts_only"]')?.addEventListener('change', () => filterForm.submit());
    },

    /**
     * Open stock adjustment modal
     * @param {string} stockId - Stock ID
     */
    openAdjustModal(stockId) {
        Modal.show({
            title: 'Ajuster le Stock',
            url: `/stock/${stockId}/adjust?modal=1`,
            size: 'md',
            onConfirm: () => window.location.reload(),
        });
    },

    /**
     * Export stock to CSV/Excel
     */
    exportStock() {
        const params = new URLSearchParams(window.location.search);
        params.set('export', '1');
        window.location.href = `/stock/export?${params.toString()}`;
    },

    /**
     * Print inventory
     */
    printInventory() {
        const params = new URLSearchParams(window.location.search);
        params.set('print', '1');
        window.open(`/stock/print?${params.toString()}`, '_blank');
    },

    /**
     * Initialize mouvements page
     */
    initMouvementsPage() {
        const table = document.getElementById('mouvements-table');
        if (!table) return;

        // Filters
        const filterForm = document.getElementById('filter-form');
        if (filterForm) {
            ['type', 'produit_id', 'boutique_id', 'date_from', 'date_to'].forEach(name => {
                const input = filterForm.querySelector(`[name="${name}"]`);
                if (input) {
                    input.addEventListener('change', () => filterForm.submit());
                }
            });

            const search = filterForm.querySelector('[name="search"]');
            if (search) {
                let timer;
                search.addEventListener('input', () => {
                    clearTimeout(timer);
                    timer = setTimeout(() => filterForm.submit(), 300);
                });
            }
        }

        // Export
        document.getElementById('export-mouvements')?.addEventListener('click', () => this.exportMouvements());
    },

    /**
     * Export mouvements
     */
    exportMouvements() {
        const params = new URLSearchParams(window.location.search);
        params.set('export', '1');
        window.location.href = `/stock/mouvements/export?${params.toString()}`;
    },

    /**
     * Initialize alertes page
     */
    initAlertesPage() {
        const container = document.getElementById('alertes-container');
        if (!container) return;

        // Tabs for alert types
        const tabs = container.querySelectorAll('[data-alert-tab]');
        const panels = container.querySelectorAll('[data-alert-panel]');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                tabs.forEach(t => t.classList.remove('active', 'border-blue-500', 'text-blue-600'));
                tab.classList.add('active', 'border-blue-500', 'text-blue-600');

                const target = tab.dataset.alertTab;
                panels.forEach(panel => {
                    panel.classList.toggle('hidden', panel.dataset.alertPanel !== target);
                });
            });
        });

        // Action buttons on each alert
        container.querySelectorAll('[data-restock]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.openRestockModal(btn.dataset.restock);
            });
        });

        container.querySelectorAll('[data-ignore-alert]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                if (await Confirm.ask('Ignorer cette alerte ?')) {
                    await this.ignoreAlert(btn.dataset.ignoreAlert);
                }
            });
        });

        // Refresh alerts
        document.getElementById('refresh-alerts')?.addEventListener('click', () => window.location.reload());

        // Auto-refresh every 5 minutes
        setInterval(() => {
            if (document.visibilityState === 'visible') {
                this.checkNewAlerts();
            }
        }, 300000);
    },

    /**
     * Open restock modal
     * @param {string} produitId - Produit ID
     */
    openRestockModal(produitId) {
        Modal.show({
            title: 'Créer Bon de Commande',
            url: `/reapprovisionnement/create?produit_id=${produitId}&modal=1`,
            size: 'lg',
            onConfirm: () => window.location.reload(),
        });
    },

    /**
     * Ignore alert
     * @param {string} alertId - Alert ID
     */
    async ignoreAlert(alertId) {
        try {
            const response = await fetch(`/stock/alertes/${alertId}/ignore`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.ok) {
                Toast.success('Alerte ignorée');
                document.querySelector(`[data-alert="${alertId}"]`)?.remove();
            } else {
                Toast.error('Erreur');
            }
        } catch (error) {
            Toast.error('Erreur de connexion');
        }
    },

    /**
     * Check for new alerts
     */
    async checkNewAlerts() {
        try {
            const response = await fetch('/stock/alertes/check', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (response.ok) {
                const data = await response.json();
                if (data.hasNew) {
                    Toast.warning(`${data.count} nouvelle(s) alerte(s) de stock`, {
                        action: { label: 'Voir', handler: () => window.location.reload() },
                    });
                }
            }
        } catch (error) {
            // Silently fail
        }
    },

    /**
     * Initialize transferts page
     */
    initTransfertsPage() {
        const table = document.getElementById('transferts-table');
        if (!table) return;

        // Row actions
        table.querySelectorAll('[data-receive]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.openReceiveModal(btn.dataset.receive);
            });
        });

        table.querySelectorAll('[data-cancel-transfert]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                const reason = await Confirm.withInput(
                    'Annuler ce transfert',
                    { label: 'Motif', required: true }
                );
                if (reason.confirmed) {
                    await this.cancelTransfert(btn.dataset.cancelTransfert, reason.value);
                }
            });
        });

        // New transfert button
        document.getElementById('new-transfert')?.addEventListener('click', () => {
            Modal.show({
                title: 'Nouveau Transfert',
                url: '/stock/transferts/create?modal=1',
                size: 'lg',
                onConfirm: () => window.location.reload(),
            });
        });
    },

    /**
     * Open receive modal
     * @param {string} transfertId - Transfert ID
     */
    openReceiveModal(transfertId) {
        Modal.show({
            title: 'Réceptionner Transfert',
            url: `/stock/transferts/${transfertId}/receive?modal=1`,
            size: 'lg',
            onConfirm: () => window.location.reload(),
        });
    },

    /**
     * Cancel transfert
     * @param {string} transfertId - Transfert ID
     * @param {string} reason - Reason
     */
    async cancelTransfert(transfertId, reason) {
        try {
            const response = await fetch(`/stock/transferts/${transfertId}/cancel`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ reason }),
            });

            if (response.ok) {
                Toast.success('Transfert annulé');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                Toast.error('Erreur');
            }
        } catch (error) {
            Toast.error('Erreur de connexion');
        }
    },

    /**
     * Initialize inventaire page
     */
    initInventairePage() {
        const container = document.getElementById('inventaire-container');
        if (!container) return;

        // Start new inventory
        document.getElementById('start-inventaire')?.addEventListener('click', () => {
            Modal.show({
                title: 'Nouvel Inventaire',
                url: '/stock/inventaires/create?modal=1',
                size: 'lg',
                onConfirm: () => window.location.reload(),
            });
        });

        // Inventory actions
        container.querySelectorAll('[data-start-count]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                window.location.href = `/stock/inventaires/${btn.dataset.startCount}/count`;
            });
        });

        container.querySelectorAll('[data-finalize]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                if (await Confirm.danger('Finaliser cet inventaire ? Les écarts seront appliqués au stock.')) {
                    await this.finalizeInventaire(btn.dataset.finalize);
                }
            });
        });

        container.querySelectorAll('[data-print-inventaire]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                window.open(`/stock/inventaires/${btn.dataset.printInventaire}/print`, '_blank');
            });
        });

        // Counting page
        this.initCountingPage();
    },

    /**
     * Initialize counting page
     */
    initCountingPage() {
        const form = document.getElementById('inventaire-count-form');
        if (!form) return;

        const lines = form.querySelectorAll('[data-count-line]');
        let currentIndex = 0;

        // Focus first input
        const firstInput = form.querySelector('[data-count-qty]');
        firstInput?.focus();

        // Keyboard navigation
        form.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();

                const target = e.target;
                if (target.matches('[data-count-qty]')) {
                    // Save and move to next
                    this.saveCountLine(target.closest('[data-count-line]'));
                    currentIndex++;
                    const nextLine = lines[currentIndex];
                    if (nextLine) {
                        nextLine.querySelector('[data-count-qty]')?.focus();
                    } else {
                        // End of inventory
                        document.getElementById('finish-count')?.focus();
                    }
                }
            }

            // Arrow keys
            if (e.key === 'ArrowDown' && e.target.matches('[data-count-qty]')) {
                e.preventDefault();
                currentIndex = Math.min(currentIndex + 1, lines.length - 1);
                lines[currentIndex].querySelector('[data-count-qty]')?.focus();
            }

            if (e.key === 'ArrowUp' && e.target.matches('[data-count-qty]')) {
                e.preventDefault();
                currentIndex = Math.max(currentIndex - 1, 0);
                lines[currentIndex].querySelector('[data-count-qty]')?.focus();
            }
        });

        // Auto-save on blur
        form.querySelectorAll('[data-count-qty]').forEach(input => {
            input.addEventListener('blur', () => {
                this.saveCountLine(input.closest('[data-count-line]'));
            });
        });

        // Scan barcode
        const scanInput = form.querySelector('[data-scan-barcode]');
        if (scanInput) {
            scanInput.addEventListener('input', debounce(async (e) => {
                const code = e.target.value.trim();
                if (code.length < 3) return;

                try {
                    const response = await fetch(`/produits/by-code/${encodeURIComponent(code)}`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    });

                    if (response.ok) {
                        const product = await response.json();
                        this.highlightProductLine(product.id);
                        scanInput.value = '';
                    }
                } catch (error) {
                    // Silently fail
                }
            }, 500));
        }

        // Finish counting
        document.getElementById('finish-count')?.addEventListener('click', async () => {
            if (await Confirm.ask('Terminer le comptage et calculer les écarts ?')) {
                form.submit();
            }
        });
    },

    /**
     * Save count line via AJAX
     * @param {HTMLElement} line - Line element
     */
    async saveCountLine(line) {
        const inventaireId = line.dataset.inventaireId;
        const produitId = line.dataset.produitId;
        const qty = parseFloat(line.querySelector('[data-count-qty]')?.value) || 0;

        try {
            await fetch(`/stock/inventaires/${inventaireId}/count`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ produit_id: produitId, quantite_comptee: qty }),
            });

            // Update visual diff
            const stockTheorique = parseFloat(line.dataset.stockTheorique) || 0;
            const diff = qty - stockTheorique;
            const diffEl = line.querySelector('[data-count-diff]');
            if (diffEl) {
                diffEl.textContent = Format.number(diff, { sign: true });
                diffEl.className = `data-count-diff font-medium ${diff > 0 ? 'text-green-600' : diff < 0 ? 'text-red-600' : 'text-gray-600'}`;
            }
        } catch (error) {
            console.error('Save count error:', error);
        }
    },

    /**
     * Highlight product line
     * @param {string} produitId - Produit ID
     */
    highlightProductLine(produitId) {
        const line = document.querySelector(`[data-count-line][data-produit-id="${produitId}"]`);
        if (line) {
            line.scrollIntoView({ behavior: 'smooth', block: 'center' });
            line.classList.add('bg-yellow-50');
            line.querySelector('[data-count-qty]')?.focus();

            setTimeout(() => line.classList.remove('bg-yellow-50'), 2000);
        }
    },

    /**
     * Finalize inventaire
     * @param {string} inventaireId - Inventaire ID
     */
    async finalizeInventaire(inventaireId) {
        try {
            const response = await fetch(`/stock/inventaires/${inventaireId}/finalize`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.ok) {
                Toast.success('Inventaire finalisé');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                Toast.error('Erreur lors de la finalisation');
            }
        } catch (error) {
            Toast.error('Erreur de connexion');
        }
    },
};

// Debounce helper
function debounce(fn, delay) {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), delay);
    };
}

// Initialize on DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => Stock.init());
} else {
    Stock.init();
}

// Export for global access
window.Stock = Stock;

export default Stock;