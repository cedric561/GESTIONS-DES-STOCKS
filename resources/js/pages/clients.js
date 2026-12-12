/**
 * Clientèle Page Module
 * Handles clients and fournisseurs management
 */

const Clients = {
    /**
     * Current entity type ('clients' or 'fournisseurs')
     */
    currentType: 'clients',

    /**
     * Initialize clients pages
     */
    init() {
        const page = document.body.dataset.page;

        switch (page) {
            case 'clients.index':
                this.currentType = 'clients';
                this.initIndex();
                break;
            case 'clients.create':
            case 'clients.edit':
                this.currentType = 'clients';
                this.initForm();
                break;
            case 'clients.show':
                this.currentType = 'clients';
                this.initShow();
                break;
            case 'fournisseurs.index':
                this.currentType = 'fournisseurs';
                this.initIndex();
                break;
            case 'fournisseurs.create':
            case 'fournisseurs.edit':
                this.currentType = 'fournisseurs';
                this.initForm();
                break;
            case 'fournisseurs.show':
                this.currentType = 'fournisseurs';
                this.initShow();
                break;
        }
    },

    /**
     * Initialize index (clients or fournisseurs)
     */
    initIndex() {
        const table = document.getElementById(`${this.currentType}-table`);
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
            const filters = this.currentType === 'clients'
                ? ['search', 'ville', 'actif', 'has_credit']
                : ['search', 'ville', 'actif', 'has_credit'];

            filters.forEach(name => {
                const input = filterForm.querySelector(`[name="${name}"]`);
                input?.addEventListener('change', () => filterForm.submit());
            });
        }

        // Actions
        table.querySelectorAll('[data-toggle-actif]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                await this.toggleActif(btn.dataset.toggleActif, btn.dataset.newActif === 'true');
            });
        });

        table.querySelectorAll('[data-delete-entity]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                const confirmed = await Confirm.show(`Supprimer ce ${this.currentType.slice(0, -1)} ?`, 'Cette action est irréversible.');
                if (confirmed) await this.deleteEntity(btn.dataset.deleteEntity);
            });
        });

        // New entity
        document.getElementById(`new-${this.currentType}`)?.addEventListener('click', () => {
            Modal.show({
                title: `Nouveau ${this.currentType.slice(0, -1).charAt(0).toUpperCase() + this.currentType.slice(1, -1)}`,
                url: `/${this.currentType}/create?modal=1`,
                size: 'lg',
                onConfirm: () => window.location.reload(),
            });
        });
    },

    /**
     * Initialize form
     */
    initForm() {
        const form = document.getElementById(`${this.currentType.slice(0, -1)}-form`);
        if (!form) return;

        // Auto-focus
        form.querySelector('input:not([type="hidden"])')?.focus();

        // Phone formatting
        const phoneInputs = form.querySelectorAll('[name="telephone"], [name="telephone2"]');
        phoneInputs.forEach(input => {
            input.addEventListener('input', (e) => {
                e.target.value = Format.phone(e.target.value);
            });
        });

        // Email validation
        const emailInput = form.querySelector('[name="email"]');
        if (emailInput) {
            emailInput.addEventListener('blur', (e) => {
                const value = e.target.value.trim();
                if (value && !this.isValidEmail(value)) {
                    e.target.setCustomValidity('Email invalide');
                } else {
                    e.target.setCustomValidity('');
                }
            });
        }

        // Credit limit validation (clients only)
        if (this.currentType === 'clients') {
            const creditLimit = form.querySelector('[name="plafond_credit"]');
            if (creditLimit) {
                creditLimit.addEventListener('input', (e) => {
                    const value = parseFloat(e.target.value) || 0;
                    if (value < 0) {
                        e.target.value = 0;
                        Toast.warning('Le plafond ne peut pas être négatif');
                    }
                });
            }
        }

        // Address autocomplete (if available)
        const villeInput = form.querySelector('[name="ville"]');
        if (villeInput) {
            villeInput.addEventListener('input', debounce(async (e) => {
                const query = e.target.value.trim();
                if (query.length < 2) return;

                try {
                    const response = await fetch(`/villes/search?q=${encodeURIComponent(query)}`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    });

                    if (response.ok) {
                        const villes = await response.json();
                        this.renderVilleSuggestions(villeInput, villes);
                    }
                } catch (error) {
                    console.error('Ville search error:', error);
                }
            }, 300));
        }
    },

    /**
     * Render ville suggestions
     */
    renderVilleSuggestions(input, villes) {
        let dropdown = input.parentNode.querySelector('.ville-suggestions');
        if (!dropdown) {
            dropdown = document.createElement('div');
            dropdown.className = 'ville-suggestions absolute z-50 w-full bg-white rounded-lg shadow-lg border border-gray-200 mt-1 max-h-60 overflow-auto hidden';
            input.parentNode.style.position = 'relative';
            input.parentNode.appendChild(dropdown);
        }

        if (!villes.length) {
            dropdown.classList.add('hidden');
            return;
        }

        dropdown.innerHTML = villes.map(v => `
            <button type="button" class="w-full text-left px-3 py-2 hover:bg-gray-50 border-b border-gray-100 last:border-0" data-ville="${this.escapeHtml(v.nom)}">
                ${this.escapeHtml(v.nom)}${v.code_postal ? ` (${v.code_postal})` : ''}
            </button>
        `).join('');

        dropdown.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', () => {
                input.value = btn.dataset.ville;
                dropdown.classList.add('hidden');
            });
        });

        dropdown.classList.remove('hidden');
    },

    /**
     * Initialize show page
     */
    initShow() {
        const container = document.getElementById(`${this.currentType.slice(0, -1)}-show`);
        if (!container) return;

        const entityId = container.dataset.entityId;

        // Edit
        container.querySelector('[data-edit]')?.addEventListener('click', () => {
            window.location.href = `/${this.currentType}/${entityId}/edit`;
        });

        // Toggle actif
        container.querySelector('[data-toggle-actif]')?.addEventListener('click', async () => {
            const newActif = container.dataset.actif === 'true' ? false : true;
            await this.toggleActif(entityId, newActif);
        });

        // Delete
        container.querySelector('[data-delete]')?.addEventListener('click', async () => {
            const confirmed = await Confirm.show(`Supprimer ce ${this.currentType.slice(0, -1)} ?`, 'Cette action est irréversible.');
            if (confirmed) await this.deleteEntity(entityId);
        });

        // Print
        container.querySelector('[data-print]')?.addEventListener('click', () => {
            window.open(`/${this.currentType}/${entityId}/print`, '_blank');
        });

        // Related items (credits, ventes, etc.)
        this.initRelatedTabs(container, entityId);
    },

    /**
     * Initialize related tabs
     */
    initRelatedTabs(container, entityId) {
        const tabs = container.querySelectorAll('[data-tab]');
        const panels = container.querySelectorAll('[data-tab-panel]');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const target = tab.dataset.tab;

                tabs.forEach(t => t.classList.remove('active', 'border-blue-600', 'text-blue-600'));
                panels.forEach(p => p.classList.add('hidden'));

                tab.classList.add('active', 'border-blue-600', 'text-blue-600');
                container.querySelector(`[data-tab-panel="${target}"]`)?.classList.remove('hidden');
            });
        });

        // Load first tab content if lazy
        const firstTab = container.querySelector('[data-tab]');
        if (firstTab && firstTab.dataset.lazy === 'true') {
            this.loadTabContent(firstTab, entityId);
            firstTab.dataset.lazy = 'false';
        }

        tabs.forEach(tab => {
            if (tab.dataset.lazy === 'true') {
                tab.addEventListener('click', () => {
                    if (tab.dataset.lazy === 'true') {
                        this.loadTabContent(tab, entityId);
                        tab.dataset.lazy = 'false';
                    }
                }, { once: true });
            }
        });
    },

    /**
     * Load tab content via AJAX
     */
    async loadTabContent(tab, entityId) {
        const panel = document.querySelector(`[data-tab-panel="${tab.dataset.tab}"]`);
        if (!panel) return;

        panel.innerHTML = '<div class="flex justify-center py-8"><div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div></div>';

        try {
            const response = await fetch(`/${this.currentType}/${entityId}/${tab.dataset.tab}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (response.ok) {
                const html = await response.text();
                panel.innerHTML = html;
            }
        } catch (error) {
            panel.innerHTML = '<div class="text-center py-8 text-red-600">Erreur de chargement</div>';
        }
    },

    /**
     * Toggle actif status
     */
    async toggleActif(entityId, actif) {
        try {
            const response = await fetch(`/${this.currentType}/${entityId}/toggle-actif`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ actif }),
            });

            if (response.ok) {
                Toast.success(`${this.currentType.slice(0, -1).charAt(0).toUpperCase() + this.currentType.slice(1, -1)} ${actif ? 'activé' : 'désactivé'}`);
                setTimeout(() => window.location.reload(), 1000);
            } else {
                Toast.error('Erreur');
            }
        } catch (error) {
            Toast.error('Erreur de connexion');
        }
    },

    /**
     * Delete entity
     */
    async deleteEntity(entityId) {
        try {
            const response = await fetch(`/${this.currentType}/${entityId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.ok) {
                Toast.success('Supprimé avec succès');
                setTimeout(() => window.location.href = `/${this.currentType}`, 1000);
            } else {
                Toast.error('Erreur lors de la suppression');
            }
        } catch (error) {
            Toast.error('Erreur de connexion');
        }
    },

    /**
     * Validate email
     */
    isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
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
    document.addEventListener('DOMContentLoaded', () => Clients.init());
} else {
    Clients.init();
}

window.Clients = Clients;
export default Clients;