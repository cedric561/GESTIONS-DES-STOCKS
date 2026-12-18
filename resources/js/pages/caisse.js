/**
 * Caisse Page Module
 * Gestion de l'interface des caisses.
 */

const Caisse = {

    /**
     * Initialisation générale.
     */
    init() {
        const page = document.body.dataset.page;

        switch (page) {

            case 'caisse-dashboard':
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
     * Tableau de bord de caisse.
     */
    initDashboard() {

        this.initTabs();

        // Les statistiques, mouvements et historiques
        // sont directement affichés par Laravel Blade.
        // Aucune requête AJAX n'est nécessaire ici.

    },

    /**
     * Gestion des onglets.
     */
    initTabs() {

        const tabs = document.querySelectorAll('#caisse-tabs [data-tab]');

        const sections = {
            mouvements: document.getElementById('tab-mouvements'),
            cloture: document.getElementById('tab-cloture'),
            historique: document.getElementById('tab-historique'),
        };

        if (!tabs.length) return;

        tabs.forEach(button => {

            button.addEventListener('click', () => {

                const selectedTab = button.dataset.tab;

                // Masquer toutes les sections.
                Object.values(sections).forEach(section => {
                    section?.classList.add('hidden');
                });

                // Afficher la section sélectionnée.
                sections[selectedTab]?.classList.remove('hidden');

                // Réinitialiser le style des onglets.
                tabs.forEach(tab => {
                    tab.classList.remove(
                        'text-blue-600',
                        'border-blue-600'
                    );

                    tab.classList.add(
                        'text-gray-500',
                        'border-transparent'
                    );
                });

                // Activer l'onglet sélectionné.
                button.classList.remove(
                    'text-gray-500',
                    'border-transparent'
                );

                button.classList.add(
                    'text-blue-600',
                    'border-blue-600'
                );

            });

        });

    },

    /**
     * Initialisation de la liste des sessions.
     */
    initSessionsIndex() {

        const table = document.getElementById('sessions-table');

        if (!table) return;

        table.querySelectorAll('tbody tr[data-href]').forEach(row => {

            row.style.cursor = 'pointer';

            row.addEventListener('click', event => {

                if (event.target.closest('a, button, .dropdown')) return;

                window.location.href = row.dataset.href;

            });

        });

    },

    /**
     * Formulaire de session.
     */
    initSessionForm() {

        const form = document.getElementById('session-form');

        if (!form) return;

        form.querySelector('input:not([type="hidden"])')?.focus();

        const montantInput = form.querySelector(
            '[name="montant_ouverture"]'
        );

        if (montantInput) {

            montantInput.addEventListener('input', event => {

                const value = Number(event.target.value);

                if (value < 0) {
                    event.target.value = 0;
                }

            });

        }

    },

    /**
     * Détail d'une session.
     */
    initSessionShow() {

        const container = document.getElementById('session-show');

        if (!container) return;

        const table = container.querySelector('[data-mouvements-table]');

        if (!table) return;

    },

    /**
     * Liste des mouvements.
     */
    initMouvementsIndex() {

        const table = document.getElementById('mouvements-table');

        if (!table) return;

        const filterForm = document.getElementById('filter-form');

        if (filterForm) {

            filterForm.querySelectorAll('select, input').forEach(input => {

                input.addEventListener('change', () => {
                    filterForm.submit();
                });

            });

        }

    },

    /**
     * Formulaire de mouvement.
     */
    initMouvementForm() {

        const form = document.getElementById('mouvement-form');

        if (!form) return;

        const montantInput = form.querySelector('[name="montant"]');

        if (montantInput) {

            montantInput.addEventListener('input', event => {

                const value = Number(event.target.value);

                if (value <= 0) {
                    event.target.setCustomValidity(
                        'Le montant doit être supérieur à zéro.'
                    );
                } else {
                    event.target.setCustomValidity('');
                }

            });

        }

    },

    /**
     * Liste des clôtures.
     */
    initCloturesIndex() {

        const table = document.getElementById('clotures-table');

        if (!table) return;

        table.querySelectorAll('tbody tr[data-href]').forEach(row => {

            row.addEventListener('click', event => {

                if (event.target.closest('a, button, .dropdown')) return;

                window.location.href = row.dataset.href;

            });

        });

    },

};

if (document.readyState === 'loading') {

    document.addEventListener('DOMContentLoaded', () => {
        Caisse.init();
    });

} else {

    Caisse.init();

}

window.Caisse = Caisse;

export default Caisse;
