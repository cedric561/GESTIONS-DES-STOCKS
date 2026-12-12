/**
 * Dépenses Page Module
 * Handles expenses, categories, payment modes
 */

const Depenses = {
    /**
     * Initialize depenses pages
     */
    init() {
        const page = document.body.dataset.page;

        switch (page) {
            case 'depenses.index':
                this.initIndex();
                break;
            case 'depenses.create':
            case 'depenses.edit':
                this.initForm();
                break;
            case 'depenses.show':
                this.initShow();
                break;
            case 'depenses.categories.index':
                this.initCategoriesIndex();
                break;
            case 'depenses.categories.create':
            case 'depenses.categories.edit':
                this.initCategoryForm();
                break;
        }
    },

    /**
     * Initialize expenses index
     */
    initIndex() {
        const table = document.getElementById('depenses-table');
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
            ['categorie_id', 'mode_paiement_id', 'boutique_id', 'date_from', 'date_to', 'statut'].forEach(name => {
                const input = filterForm.querySelector(`[name="${name}"]`);
                input?.addEventListener('change', () => filterForm.submit());
            });
        }

        // Actions
        table.querySelectorAll('[data-edit-depense]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                window.location.href = `/depenses/${btn.dataset.editDepense}/edit`;
            });
        });

        table.querySelectorAll('[data-delete-depense]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                const confirmed = await Confirm.show('Supprimer cette dépense ?', 'Cette action est irréversible.');
                if (confirmed) await this.deleteDepense(btn.dataset.deleteDepense);
            });
        });

        table.querySelectorAll('[data-print-depense]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                window.open(`/depenses/${btn.dataset.printDepense}/print`, '_blank');
            });
        });

        // New expense
        document.getElementById('new-depense')?.addEventListener('click', () => {
            Modal.show({
                title: 'Nouvelle Dépense',
                url: '/depenses/create?modal=1',
                size: 'lg',
                onConfirm: () => window.location.reload(),
            });
        });
    },

    /**
     * Initialize expense form
     */
    initForm() {
        const form = document.getElementById('depense-form');
        if (!form) return;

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

        // Date default to today
        const dateInput = form.querySelector('[name="date"]');
        if (dateInput && !dateInput.value) {
            dateInput.value = Format.date(new Date(), 'YYYY-MM-DD');
        }

        // New category from form
        form.querySelector('[data-new-categorie]')?.addEventListener('click', () => {
            Modal.show({
                title: 'Nouvelle Catégorie',
                url: '/depenses/categories/create?modal=1',
                size: 'md',
                onConfirm: (categorie) => {
                    const select = form.querySelector('[name="categorie_id"]');
                    const option = document.createElement('option');
                    option.value = categorie.id;
                    option.textContent = categorie.nom;
                    option.selected = true;
                    select.appendChild(option);
                    select.dispatchEvent(new Event('change'));
                },
            });
        });

        // New mode paiement from form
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

        // Receipt upload preview
        const receiptInput = form.querySelector('[name="recu"]');
        if (receiptInput) {
            receiptInput.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    this.showFilePreview(form, file);
                }
            });
        }
    },

    /**
     * Show file preview
     */
    showFilePreview(form, file) {
        let preview = form.querySelector('.file-preview');
        if (!preview) {
            preview = document.createElement('div');
            preview.className = 'file-preview mt-2';
            receiptInput.parentNode.appendChild(preview);
        }

        const url = URL.createObjectURL(file);
        const isImage = file.type.startsWith('image/');

        preview.innerHTML = isImage
            ? `<img src="${url}" alt="Aperçu" class="max-h-32 rounded border" />`
            : `<a href="${url}" target="_blank" class="text-sm text-blue-600 hover:underline">${this.escapeHtml(file.name)}</a>`;
    },

    /**
     * Initialize expense show
     */
    initShow() {
        const container = document.getElementById('depense-show');
        if (!container) return;

        container.querySelector('[data-edit]')?.addEventListener('click', () => {
            window.location.href = `/depenses/${container.dataset.depenseId}/edit`;
        });

        container.querySelector('[data-print]')?.addEventListener('click', () => {
            window.open(`/depenses/${container.dataset.depenseId}/print`, '_blank');
        });

        container.querySelector('[data-delete]')?.addEventListener('click', async () => {
            const confirmed = await Confirm.show('Supprimer cette dépense ?', 'Cette action est irréversible.');
            if (confirmed) await this.deleteDepense(container.dataset.depenseId);
        });
    },

    /**
     * Delete expense
     */
    async deleteDepense(depenseId) {
        try {
            const response = await fetch(`/depenses/${depenseId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.ok) {
                Toast.success('Dépense supprimée');
                setTimeout(() => window.location.href = '/depenses', 1000);
            } else {
                Toast.error('Erreur lors de la suppression');
            }
        } catch (error) {
            Toast.error('Erreur de connexion');
        }
    },

    /**
     * Initialize categories index
     */
    initCategoriesIndex() {
        const table = document.getElementById('categories-table');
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
        table.querySelectorAll('[data-delete-categorie]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                const confirmed = await Confirm.show('Supprimer cette catégorie ?', 'Cette action est irréversible.');
                if (confirmed) await this.deleteCategorie(btn.dataset.deleteCategorie);
            });
        });

        // New category
        document.getElementById('new-categorie')?.addEventListener('click', () => {
            Modal.show({
                title: 'Nouvelle Catégorie',
                url: '/depenses/categories/create?modal=1',
                size: 'md',
                onConfirm: () => window.location.reload(),
            });
        });
    },

    /**
     * Initialize category form
     */
    initCategoryForm() {
        const form = document.getElementById('categorie-form');
        if (!form) return;

        form.querySelector('input:not([type="hidden"])')?.focus();
    },

    /**
     * Delete category
     */
    async deleteCategorie(categorieId) {
        try {
            const response = await fetch(`/depenses/categories/${categorieId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.ok) {
                Toast.success('Catégorie supprimée');
                window.location.reload();
            } else {
                Toast.error('Erreur lors de la suppression');
            }
        } catch (error) {
            Toast.error('Erreur de connexion');
        }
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

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => Depenses.init());
} else {
    Depenses.init();
}

window.Depenses = Depenses;
export default Depenses;