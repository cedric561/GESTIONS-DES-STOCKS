/**
 * Crédits Page Module
 * Handles client credits, supplier credits, payments
 */

const Credits = {
    /**
     * Current credit being viewed
     */
    currentCredit: null,

    /**
     * Initialize credits pages
     */
    init() {
        const page = document.body.dataset.page;

        switch (page) {
            case 'credits.clients.index':
                this.initCreditsClientsIndex();
                break;
            case 'credits.clients.show':
                this.initCreditClientShow();
                break;
            case 'credits.clients.paiement':
                this.initPaiementCreditClient();
                break;
            case 'credits.fournisseurs.index':
                this.initCreditsFournisseursIndex();
                break;
            case 'credits.fournisseurs.show':
                this.initCreditFournisseurShow();
                break;
            case 'credits.fournisseurs.paiement':
                this.initPaiementCreditFournisseur();
                break;
        }
    },

    /**
     * Initialize client credits index
     */
    initCreditsClientsIndex() {
        const table = document.getElementById('credits-clients-table');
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
            ['client_id', 'statut', 'date_from', 'date_to', 'boutique_id'].forEach(name => {
                const input = filterForm.querySelector(`[name="${name}"]`);
                input?.addEventListener('change', () => filterForm.submit());
            });
        }

        // Actions
        table.querySelectorAll('[data-pay-credit]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.openPaiementModal('client', btn.dataset.payCredit, btn.dataset.montantRestant);
            });
        });

        table.querySelectorAll('[data-print-credit]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                window.open(`/credits/clients/${btn.dataset.printCredit}/print`, '_blank');
            });
        });

        // New credit (from vente)
        document.getElementById('new-credit-client')?.addEventListener('click', () => {
            Modal.show({
                title: 'Nouveau Crédit Client',
                url: '/credits/clients/create?modal=1',
                size: 'lg',
                onConfirm: () => window.location.reload(),
            });
        });
    },

    /**
     * Initialize supplier credits index
     */
    initCreditsFournisseursIndex() {
        const table = document.getElementById('credits-fournisseurs-table');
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
            ['fournisseur_id', 'statut', 'date_from', 'date_to', 'boutique_id'].forEach(name => {
                const input = filterForm.querySelector(`[name="${name}"]`);
                input?.addEventListener('change', () => filterForm.submit());
            });
        }

        // Actions
        table.querySelectorAll('[data-pay-credit]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.openPaiementModal('fournisseur', btn.dataset.payCredit, btn.dataset.montantRestant);
            });
        });

        table.querySelectorAll('[data-print-credit]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                window.open(`/credits/fournisseurs/${btn.dataset.printCredit}/print`, '_blank');
            });
        });
    },

    /**
     * Initialize credit client show
     */
    initCreditClientShow() {
        const container = document.getElementById('credit-client-show');
        if (!container) return;

        const creditId = container.dataset.creditId;
        const restant = parseFloat(container.dataset.restant) || 0;

        // Paiement
        container.querySelector('[data-pay]')?.addEventListener('click', () => {
            this.openPaiementModal('client', creditId, restant);
        });

        // Print
        container.querySelector('[data-print]')?.addEventListener('click', () => {
            window.open(`/credits/clients/${creditId}/print`, '_blank');
        });

        // Initialize payments table
        this.initPaiementsTable(container, 'client');
    },

    /**
     * Initialize credit fournisseur show
     */
    initCreditFournisseurShow() {
        const container = document.getElementById('credit-fournisseur-show');
        if (!container) return;

        const creditId = container.dataset.creditId;
        const restant = parseFloat(container.dataset.restant) || 0;

        container.querySelector('[data-pay]')?.addEventListener('click', () => {
            this.openPaiementModal('fournisseur', creditId, restant);
        });

        container.querySelector('[data-print]')?.addEventListener('click', () => {
            window.open(`/credits/fournisseurs/${creditId}/print`, '_blank');
        });

        this.initPaiementsTable(container, 'fournisseur');
    },

    /**
     * Initialize payments table
     */
    initPaiementsTable(container, type) {
        const table = container.querySelector('[data-paiements-table]');
        if (!table) return;

        table.querySelectorAll('[data-delete-paiement]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                const confirmed = await Confirm.show('Supprimer ce paiement ?', 'Cette action est irréversible.');
                if (confirmed) {
                    await this.deletePaiement(type, btn.dataset.deletePaiement, container.dataset.creditId);
                }
            });
        });
    },

    /**
     * Open paiement modal
     */
    openPaiementModal(type, creditId, montantRestant) {
        Modal.show({
            title: `Paiement Crédit ${type === 'client' ? 'Client' : 'Fournisseur'}`,
            url: `/credits/${type}s/${creditId}/paiement?modal=1&restant=${montantRestant}`,
            size: 'lg',
            onConfirm: () => window.location.reload(),
        });
    },

    /**
     * Initialize paiement credit client
     */
    initPaiementCreditClient() {
        this.initPaiementForm('client');
    },

    /**
     * Initialize paiement credit fournisseur
     */
    initPaiementCreditFournisseur() {
        this.initPaiementForm('fournisseur');
    },

    /**
     * Initialize paiement form
     */
    initPaiementForm(type) {
        const form = document.getElementById('paiement-form');
        if (!form) return;

        const montantRestant = parseFloat(form.dataset.restant) || 0;
        const montantInput = form.querySelector('[name="montant"]');

        // Set max to montant restant
        if (montantInput) {
            montantInput.max = montantRestant;
            montantInput.placeholder = `Max: ${Format.currency(montantRestant)}`;

            montantInput.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value) || 0;
                if (value > montantRestant) {
                    e.target.value = montantRestant;
                    Toast.warning(`Le montant ne peut pas dépasser le reste dû (${Format.currency(montantRestant)})`);
                }
                if (value <= 0) {
                    e.target.setCustomValidity('Le montant doit être positif');
                } else {
                    e.target.setCustomValidity('');
                }
            });
        }

        // Date default to today
        const dateInput = form.querySelector('[name="date"]');
        if (dateInput && !dateInput.value) {
            dateInput.value = Format.date(new Date(), 'YYYY-MM-DD');
        }

        // New mode paiement
        form.querySelector('[data-new-mode-paiement]')?.addEventListener('click', () => {
            Modal.show({
                title: 'Nouveau Mode de Paiement',
                url: '/parametres/modes-paiement/create?modal=1',
                size: 'md',
                onConfirm: (mode) => {
                    const select = form.querySelector('[name="mode_paiement_id"]');
                    const option = document.createElement('option');
                    option.value = mode.id;
                    option.textContent = mode.nom;
                    option.selected = true;
                    select.appendChild(option);
                    select.dispatchEvent(new Event('change'));
                },
            });
        });
    },

    /**
     * Delete paiement
     */
    async deletePaiement(type, paiementId, creditId) {
        try {
            const response = await fetch(`/credits/${type}s/${creditId}/paiements/${paiementId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.ok) {
                Toast.success('Paiement supprimé');
                window.location.reload();
            } else {
                Toast.error('Erreur lors de la suppression');
            }
        } catch (error) {
            Toast.error('Erreur de connexion');
        }
    },
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => Credits.init());
} else {
    Credits.init();
}

window.Credits = Credits;
export default Credits;