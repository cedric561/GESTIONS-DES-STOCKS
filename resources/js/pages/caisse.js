/**
 * Caisse Page Module
 * Handles cash register sessions, movements, closures
 */

const Caisse = {
    /**
     * Current session
     */
    currentSession: null,

    /**
     * Movement being edited
     */
    editingMovement: null,

    /**
     * Initialize caisse pages
     */
    init() {
        const page = document.body.dataset.page;

        switch (page) {
            case 'caisse.index':
                this.initDashboard();
                break;
            case 'caisse.sessions.index':
                this.initSessionsIndex();
                break;
            case 'caisse.sessions.create':
            case 'caisse.sessions.edit':
                this.initSessionForm();
                break;
            case 'caisse.sessions.show':
                this.initSessionShow();
                break;
            case 'caisse.mouvements.index':
                this.initMouvementsIndex();
                break;
            case 'caisse.mouvements.create':
            case 'caisse.mouvements.edit':
                this.initMouvementForm();
                break;
            case 'caisse.clotures.index':
                this.initCloturesIndex();
                break;
        }
    },

    /**
     * Initialize caisse dashboard
     */
    initDashboard() {
        // Open session button
        document.getElementById('open-session')?.addEventListener('click', () => {
            Modal.show({
                title: 'Ouverture de Session',
                url: '/caisse/sessions/create?modal=1',
                size: 'lg',
                onConfirm: () => window.location.reload(),
            });
        });

        // Real-time balance update
        this.startBalancePolling();
    },

    /**
     * Start polling for session balance
     */
    startBalancePolling() {
        const sessionId = document.body.dataset.sessionId;
        if (!sessionId) return;

        const updateBalance = async () => {
            try {
                const response = await fetch(`/caisse/sessions/${sessionId}/balance`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                });
                if (response.ok) {
                    const data = await response.json();
                    const currentBalanceEl = document.getElementById('current-balance');
                    const expectedBalanceEl = document.getElementById('expected-balance');
                    const differenceEl = document.getElementById('difference');

                    if (currentBalanceEl) currentBalanceEl.textContent = Format.currency(data.balance);
                    if (expectedBalanceEl) expectedBalanceEl.textContent = Format.currency(data.expected);
                    if (differenceEl) {
                        differenceEl.textContent = Format.currency(data.difference);
                        differenceEl.className = data.difference >= 0 ? 'text-green-600' : 'text-red-600';
                    }
                }
            } catch (error) {
                console.error('Balance poll error:', error);
            }
        };

        updateBalance();
        setInterval(updateBalance, 30000); // Every 30 seconds
    },

    /**
     * Initialize sessions index
     */
    initSessionsIndex() {
        const table = document.getElementById('sessions-table');
        if (!table) return;

        // Row click
        table.querySelectorAll('tbody tr[data-href]').forEach(row => {
            row.style.cursor = 'pointer';
            row.addEventListener('click', (e) => {
                if (e.target.closest('a, button, .dropdown')) return;
                window.location.href = row.dataset.href;
            });
        });

        // Actions
        table.querySelectorAll('[data-close-session]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.openClotureModal(btn.dataset.closeSession);
            });
        });

        table.querySelectorAll('[data-view-session]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                window.location.href = `/caisse/sessions/${btn.dataset.viewSession}`;
            });
        });

        // New session
        document.getElementById('new-session')?.addEventListener('click', () => {
            Modal.show({
                title: 'Nouvelle Session',
                url: '/caisse/sessions/create?modal=1',
                size: 'lg',
                onConfirm: () => window.location.reload(),
            });
        });
    },

    /**
     * Initialize session form
     */
    initSessionForm() {
        const form = document.getElementById('session-form');
        if (!form) return;

        // Auto-focus first input
        form.querySelector('input:not([type="hidden"])')?.focus();

        // Validate opening fund
        const fondInput = form.querySelector('[name="fond_initial"]');
        if (fondInput) {
            fondInput.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value) || 0;
                if (value < 0) {
                    e.target.value = 0;
                    Toast.warning('Le fond initial ne peut pas être négatif');
                }
            });
        }
    },

    /**
     * Initialize session show
     */
    initSessionShow() {
        const container = document.getElementById('session-show');
        if (!container) return;

        const sessionId = container.dataset.sessionId;
        const isOpen = container.dataset.isOpen === 'true';

        // Add movement
        container.querySelector('[data-add-mouvement]')?.addEventListener('click', () => {
            Modal.show({
                title: 'Nouveau Mouvement',
                url: `/caisse/mouvements/create?session_id=${sessionId}&modal=1`,
                size: 'lg',
                onConfirm: () => this.refreshMouvements(sessionId),
            });
        });

        // Close session
        container.querySelector('[data-close-session]')?.addEventListener('click', () => {
            if (isOpen) {
                this.openClotureModal(sessionId);
            }
        });

        // Print session
        container.querySelector('[data-print-session]')?.addEventListener('click', () => {
            window.open(`/caisse/sessions/${sessionId}/print`, '_blank');
        });

        // Initialize mouvements table
        this.initMouvementsTable(container);

        // Start balance polling if open
        if (isOpen) {
            this.startBalancePolling();
        }
    },

    /**
     * Initialize mouvements table
     */
    initMouvementsTable(container) {
        const table = container.querySelector('[data-mouvements-table]');
        if (!table) return;

        table.querySelectorAll('[data-delete-mouvement]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                const confirmed = await Confirm.show('Supprimer ce mouvement ?', 'Cette action est irréversible.');
                if (confirmed) {
                    await this.deleteMouvement(btn.dataset.deleteMouvement, container.dataset.sessionId);
                }
            });
        });
    },

    /**
     * Refresh mouvements list
     */
    async refreshMouvements(sessionId) {
        try {
            const response = await fetch(`/caisse/sessions/${sessionId}/mouvements`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (response.ok) {
                const html = await response.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newTable = doc.querySelector('[data-mouvements-table]');
                const oldTable = document.querySelector('[data-mouvements-table]');

                if (newTable && oldTable) {
                    oldTable.innerHTML = newTable.innerHTML;
                    this.initMouvementsTable(document.getElementById('session-show'));
                }
            }
        } catch (error) {
            console.error('Refresh mouvements error:', error);
        }
    },

    /**
     * Delete mouvement
     */
    async deleteMouvement(mouvementId, sessionId) {
        try {
            const response = await fetch(`/caisse/mouvements/${mouvementId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.ok) {
                Toast.success('Mouvement supprimé');
                this.refreshMouvements(sessionId);
            } else {
                Toast.error('Erreur lors de la suppression');
            }
        } catch (error) {
            Toast.error('Erreur de connexion');
        }
    },

    /**
     * Open cloture modal
     */
    openClotureModal(sessionId) {
        Modal.show({
            title: 'Clôture de Session',
            url: `/caisse/clotures/create?session_id=${sessionId}&modal=1`,
            size: 'lg',
            onConfirm: () => window.location.reload(),
        });
    },

    /**
     * Initialize mouvements index
     */
    initMouvementsIndex() {
        const table = document.getElementById('mouvements-table');
        if (!table) return;

        // Filters
        const filterForm = document.getElementById('filter-form');
        if (filterForm) {
            ['type', 'mode_paiement_id', 'session_id', 'date_from', 'date_to'].forEach(name => {
                const input = filterForm.querySelector(`[name="${name}"]`);
                input?.addEventListener('change', () => filterForm.submit());
            });
        }

        // Row click
        table.querySelectorAll('tbody tr[data-href]').forEach(row => {
            row.style.cursor = 'pointer';
            row.addEventListener('click', (e) => {
                if (e.target.closest('a, button, .dropdown')) return;
                window.location.href = row.dataset.href;
            });
        });
    },

    /**
     * Initialize mouvement form
     */
    initMouvementForm() {
        const form = document.getElementById('mouvement-form');
        if (!form) return;

        // Type change handler
        const typeSelect = form.querySelector('[name="type"]');
        const justifyField = form.querySelector('[data-justify-field]');

        if (typeSelect && justifyField) {
            const updateJustify = () => {
                const isEntree = typeSelect.value === 'entree';
                justifyField.style.display = isEntree ? 'none' : 'block';
                const input = justifyField.querySelector('input');
                if (input) input.required = !isEntree;
            };

            typeSelect.addEventListener('change', updateJustify);
            updateJustify();
        }

        // Amount validation
        const montantInput = form.querySelector('[name="montant"]');
        if (montantInput) {
            montantInput.addEventListener('input', (e) => {
                const value = parseFloat(e.target.value) || 0;
                if (value <= 0) {
                    e.target.setCustomValidity('Le montant doit être positif');
                } else {
                    e.target.setCustomValidity('');
                }
            });
        }
    },

    /**
     * Initialize clotures index
     */
    initCloturesIndex() {
        const table = document.getElementById('clotures-table');
        if (!table) return;

        // Row click
        table.querySelectorAll('tbody tr[data-href]').forEach(row => {
            row.style.cursor = 'pointer';
            row.addEventListener('click', (e) => {
                if (e.target.closest('a, button, .dropdown')) return;
                window.location.href = row.dataset.href;
            });
        });

        // Print
        table.querySelectorAll('[data-print-cloture]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                window.open(`/caisse/clotures/${btn.dataset.printCloture}/print`, '_blank');
            });
        });
    },
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => Caisse.init());
} else {
    Caisse.init();
}

window.Caisse = Caisse;
export default Caisse;