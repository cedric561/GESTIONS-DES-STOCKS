/**
 * Paramètres Page Module
 * Handles settings, registries (categories, marques, unites, modes paiement, entreprises, boutiques)
 */

const Parametres = {
    /**
     * Current active tab
     */
    currentTab: 'general',

    /**
     * Initialize parametres pages
     */
    init() {
        const page = document.body.dataset.page;

        switch (page) {
            case 'parametres.index':
                this.initDashboard();
                break;
            case 'parametres.entreprises.index':
                this.initEntreprisesIndex();
                break;
            case 'parametres.entreprises.create':
            case 'parametres.entreprises.edit':
                this.initEntrepriseForm();
                break;
            case 'parametres.boutiques.index':
                this.initBoutiquesIndex();
                break;
            case 'parametres.boutiques.create':
            case 'parametres.boutiques.edit':
                this.initBoutiqueForm();
                break;
            case 'parametres.categories.index':
                this.initRegistreIndex('categories');
                break;
            case 'parametres.categories.create':
            case 'parametres.categories.edit':
                this.initRegistreForm('categories');
                break;
            case 'parametres.marques.index':
                this.initRegistreIndex('marques');
                break;
            case 'parametres.marques.create':
            case 'parametres.marques.edit':
                this.initRegistreForm('marques');
                break;
            case 'parametres.unites.index':
                this.initRegistreIndex('unites');
                break;
            case 'parametres.unites.create':
            case 'parametres.unites.edit':
                this.initRegistreForm('unites');
                break;
            case 'parametres.modes-paiement.index':
                this.initRegistreIndex('modes-paiement');
                break;
            case 'parametres.modes-paiement.create':
            case 'parametres.modes-paiement.edit':
                this.initRegistreForm('modes-paiement');
                break;
            case 'parametres.utilisateurs.index':
                this.initUtilisateursIndex();
                break;
            case 'parametres.utilisateurs.create':
            case 'parametres.utilisateurs.edit':
                this.initUtilisateurForm();
                break;
        }
    },

    /**
     * Initialize parametres dashboard
     */
    initDashboard() {
        // Tab navigation
        const tabs = document.querySelectorAll('[data-param-tab]');
        const panels = document.querySelectorAll('[data-param-panel]');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const target = tab.dataset.paramTab;

                tabs.forEach(t => t.classList.remove('active', 'border-blue-600', 'text-blue-600'));
                panels.forEach(p => p.classList.add('hidden'));

                tab.classList.add('active', 'border-blue-600', 'text-blue-600');
                document.querySelector(`[data-param-panel="${target}"]`)?.classList.remove('hidden');

                this.currentTab = target;
            });
        });

        // New entity buttons in tabs
        document.querySelectorAll('[data-new-in-tab]').forEach(btn => {
            btn.addEventListener('click', () => {
                const type = btn.dataset.newInTab;
                Modal.show({
                    title: `Nouveau ${this.getTypeLabel(type)}`,
                    url: `/parametres/${type}/create?modal=1`,
                    size: 'md',
                    onConfirm: () => window.location.reload(),
                });
            });
        });
    },

    /**
     * Get type label
     */
    getTypeLabel(type) {
        const labels = {
            'entreprises': 'Entreprise',
            'boutiques': 'Boutique',
            'categories': 'Catégorie',
            'marques': 'Marque',
            'unites': 'Unité',
            'modes-paiement': 'Mode de Paiement',
            'utilisateurs': 'Utilisateur',
        };
        return labels[type] || type;
    },

    /**
     * Initialize entreprises index
     */
    initEntreprisesIndex() {
        const table = document.getElementById('entreprises-table');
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
        table.querySelectorAll('[data-toggle-actif]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                await this.toggleActif('entreprises', btn.dataset.toggleActif, btn.dataset.newActif === 'true');
            });
        });

        table.querySelectorAll('[data-delete-entreprise]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                const confirmed = await Confirm.show('Supprimer cette entreprise ?', 'Cette action est irréversible. Les boutiques associées seront aussi affectées.');
                if (confirmed) await this.deleteEntity('entreprises', btn.dataset.deleteEntreprise);
            });
        });

        // New entreprise
        document.getElementById('new-entreprise')?.addEventListener('click', () => {
            Modal.show({
                title: 'Nouvelle Entreprise',
                url: '/parametres/entreprises/create?modal=1',
                size: 'lg',
                onConfirm: () => window.location.reload(),
            });
        });
    },

    /**
     * Initialize entreprise form
     */
    initEntrepriseForm() {
        const form = document.getElementById('entreprise-form');
        if (!form) return;

        form.querySelector('input:not([type="hidden"])')?.focus();

        // Phone formatting
        const phoneInput = form.querySelector('[name="telephone"]');
        if (phoneInput) {
            phoneInput.addEventListener('input', (e) => {
                e.target.value = Format.phone(e.target.value);
            });
        }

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

        // Logo preview
        const logoInput = form.querySelector('[name="logo"]');
        if (logoInput) {
            logoInput.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) this.showImagePreview(form, file, 'logo-preview');
            });
        }
    },

    /**
     * Initialize boutiques index
     */
    initBoutiquesIndex() {
        const table = document.getElementById('boutiques-table');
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
        table.querySelectorAll('[data-toggle-actif]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                await this.toggleActif('boutiques', btn.dataset.toggleActif, btn.dataset.newActif === 'true');
            });
        });

        table.querySelectorAll('[data-delete-boutique]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                const confirmed = await Confirm.show('Supprimer cette boutique ?', 'Cette action est irréversible.');
                if (confirmed) await this.deleteEntity('boutiques', btn.dataset.deleteBoutique);
            });
        });

        // New boutique
        document.getElementById('new-boutique')?.addEventListener('click', () => {
            Modal.show({
                title: 'Nouvelle Boutique',
                url: '/parametres/boutiques/create?modal=1',
                size: 'lg',
                onConfirm: () => window.location.reload(),
            });
        });
    },

    /**
     * Initialize boutique form
     */
    initBoutiqueForm() {
        const form = document.getElementById('boutique-form');
        if (!form) return;

        form.querySelector('input:not([type="hidden"])')?.focus();

        // Phone formatting
        const phoneInput = form.querySelector('[name="telephone"]');
        if (phoneInput) {
            phoneInput.addEventListener('input', (e) => {
                e.target.value = Format.phone(e.target.value);
            });
        }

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

        // Entreprise change - could load defaults
        const entrepriseSelect = form.querySelector('[name="entreprise_id"]');
        if (entrepriseSelect) {
            entrepriseSelect.addEventListener('change', async (e) => {
                if (e.target.value) {
                    // Optionally fetch entreprise defaults
                }
            });
        }
    },

    /**
     * Initialize registre index (categories, marques, unites, modes-paiement)
     */
    initRegistreIndex(type) {
        const table = document.getElementById(`${type}-table`);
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
        table.querySelectorAll('[data-toggle-actif]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                await this.toggleActif(type, btn.dataset.toggleActif, btn.dataset.newActif === 'true');
            });
        });

        table.querySelectorAll(`[data-delete-${type.slice(0, -1)}]`).forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                const label = this.getTypeLabel(type);
                const confirmed = await Confirm.show(`Supprimer ce ${label.toLowerCase()} ?`, 'Cette action est irréversible.');
                if (confirmed) await this.deleteEntity(type, btn.dataset[`delete${type.slice(0, -1).charAt(0).toUpperCase() + type.slice(1, -1)}`]);
            });
        });

        // New entity
        document.getElementById(`new-${type}`)?.addEventListener('click', () => {
            Modal.show({
                title: `Nouveau ${this.getTypeLabel(type)}`,
                url: `/parametres/${type}/create?modal=1`,
                size: 'md',
                onConfirm: () => window.location.reload(),
            });
        });
    },

    /**
     * Initialize registre form
     */
    initRegistreForm(type) {
        const form = document.getElementById(`${type.slice(0, -1)}-form`);
        if (!form) return;

        form.querySelector('input:not([type="hidden"])')?.focus();

        // Specific validations
        if (type === 'unites') {
            const symboleInput = form.querySelector('[name="symbole"]');
            if (symboleInput) {
                symboleInput.addEventListener('input', (e) => {
                    e.target.value = e.target.value.toUpperCase().slice(0, 5);
                });
            }
        }

        if (type === 'modes-paiement') {
            const typeSelect = form.querySelector('[name="type"]');
            const configFields = form.querySelector('[data-config-fields]');

            if (typeSelect && configFields) {
                const updateConfig = () => {
                    const isEspeces = typeSelect.value === 'especes';
                    configFields.style.display = isEspeces ? 'none' : 'block';
                };
                typeSelect.addEventListener('change', updateConfig);
                updateConfig();
            }
        }
    },

    /**
     * Initialize utilisateurs index
     */
    initUtilisateursIndex() {
        const table = document.getElementById('utilisateurs-table');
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
        table.querySelectorAll('[data-toggle-actif]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                await this.toggleActif('utilisateurs', btn.dataset.toggleActif, btn.dataset.newActif === 'true');
            });
        });

        table.querySelectorAll('[data-reset-password]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                const newPassword = await Confirm.withInput('Réinitialiser le mot de passe', {
                    label: 'Nouveau mot de passe',
                    type: 'password',
                    required: true,
                    confirmLabel: 'Confirmer le mot de passe',
                });
                if (newPassword.confirmed && newPassword.value === newPassword.confirm) {
                    await this.resetPassword(btn.dataset.resetPassword, newPassword.value);
                } else if (newPassword.confirmed) {
                    Toast.error('Les mots de passe ne correspondent pas');
                }
            });
        });

        table.querySelectorAll('[data-delete-utilisateur]').forEach(btn => {
            btn.addEventListener('click', async (e) => {
                e.stopPropagation();
                const confirmed = await Confirm.show('Supprimer cet utilisateur ?', 'Cette action est irréversible.');
                if (confirmed) await this.deleteEntity('utilisateurs', btn.dataset.deleteUtilisateur);
            });
        });

        // New utilisateur
        document.getElementById('new-utilisateur')?.addEventListener('click', () => {
            Modal.show({
                title: 'Nouvel Utilisateur',
                url: '/parametres/utilisateurs/create?modal=1',
                size: 'lg',
                onConfirm: () => window.location.reload(),
            });
        });
    },

    /**
     * Initialize utilisateur form
     */
    initUtilisateurForm() {
        const form = document.getElementById('utilisateur-form');
        if (!form) return;

        form.querySelector('input:not([type="hidden"])')?.focus();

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

        // Password confirmation
        const passwordInput = form.querySelector('[name="password"]');
        const passwordConfirmInput = form.querySelector('[name="password_confirmation"]');

        if (passwordInput && passwordConfirmInput) {
            const validate = () => {
                if (passwordInput.value && passwordInput.value !== passwordConfirmInput.value) {
                    passwordConfirmInput.setCustomValidity('Les mots de passe ne correspondent pas');
                } else {
                    passwordConfirmInput.setCustomValidity('');
                }
            };

            passwordInput.addEventListener('input', validate);
            passwordConfirmInput.addEventListener('input', validate);
        }

        // Role change - show/hide boutique field
        const roleSelect = form.querySelector('[name="role"]');
        const boutiqueField = form.querySelector('[data-boutique-field]');

        if (roleSelect && boutiqueField) {
            const updateBoutique = () => {
                const isAdmin = roleSelect.value === 'admin';
                boutiqueField.style.display = isAdmin ? 'none' : 'block';
                const select = boutiqueField.querySelector('select');
                if (select) select.required = !isAdmin;
            };

            roleSelect.addEventListener('change', updateBoutique);
            updateBoutique();
        }
    },

    /**
     * Toggle actif status
     */
    async toggleActif(type, entityId, actif) {
        try {
            const response = await fetch(`/parametres/${type}/${entityId}/toggle-actif`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ actif }),
            });

            if (response.ok) {
                const label = this.getTypeLabel(type);
                Toast.success(`${label} ${actif ? 'activé' : 'désactivé'}`);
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
    async deleteEntity(type, entityId) {
        try {
            const response = await fetch(`/parametres/${type}/${entityId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.ok) {
                const label = this.getTypeLabel(type);
                Toast.success(`${label} supprimé`);
                window.location.reload();
            } else {
                Toast.error('Erreur lors de la suppression');
            }
        } catch (error) {
            Toast.error('Erreur de connexion');
        }
    },

    /**
     * Reset password
     */
    async resetPassword(userId, password) {
        try {
            const response = await fetch(`/parametres/utilisateurs/${userId}/reset-password`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ password }),
            });

            if (response.ok) {
                Toast.success('Mot de passe réinitialisé');
            } else {
                Toast.error('Erreur');
            }
        } catch (error) {
            Toast.error('Erreur de connexion');
        }
    },

    /**
     * Show image preview
     */
    showImagePreview(form, file, previewClass) {
        let preview = form.querySelector(`.${previewClass}`);
        if (!preview) {
            preview = document.createElement('div');
            preview.className = `${previewClass} mt-2`;
            file.parentNode.appendChild(preview);
        }

        const url = URL.createObjectURL(file);
        preview.innerHTML = `<img src="${url}" alt="Aperçu" class="max-h-32 rounded border" />`;
    },

    /**
     * Validate email
     */
    isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    },
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => Parametres.init());
} else {
    Parametres.init();
}

window.Parametres = Parametres;
export default Parametres;