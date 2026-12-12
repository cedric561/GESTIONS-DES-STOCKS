/**
 * Topbar Component
 * Handles boutique selector, notifications, user menu, search
 */

const Topbar = {
    /**
     * Initialize topbar
     */
    init() {
        this.initBoutiqueSelector();
        this.initNotifications();
        this.initUserMenu();
        this.initSearch();
        this.initMobileSearchToggle();
        this.bindGlobalCloseEvents();
    },

    /**
     * Initialize boutique selector
     */
    initBoutiqueSelector() {
        const trigger = document.querySelector('#boutique-btn');
        const dropdown = document.querySelector('#boutique-menu');

        if (!trigger || !dropdown) return;

        // Toggle dropdown
        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = dropdown.classList.toggle('hidden');
            trigger.setAttribute('aria-expanded', !isHidden);
        });

        // Close on outside click
        document.addEventListener('click', (e) => {
            if (!trigger.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
            }
        });

        // Keyboard navigation
        trigger.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                dropdown.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
            } else if (e.key === 'ArrowDown') {
                e.preventDefault();
                dropdown.classList.remove('hidden');
                trigger.setAttribute('aria-expanded', 'true');
                const firstOption = dropdown.querySelector('[role="menuitem"]');
                firstOption?.focus();
            }
        });

        dropdown.addEventListener('keydown', (e) => {
            const options = Array.from(dropdown.querySelectorAll('[role="menuitem"]'));
            const currentIndex = options.indexOf(document.activeElement);

            switch (e.key) {
                case 'ArrowDown':
                    e.preventDefault();
                    options[(currentIndex + 1) % options.length]?.focus();
                    break;
                case 'ArrowUp':
                    e.preventDefault();
                    options[(currentIndex - 1 + options.length) % options.length]?.focus();
                    break;
                case 'Enter':
                case ' ':
                    e.preventDefault();
                    document.activeElement.click();
                    break;
                case 'Escape':
                    dropdown.classList.add('hidden');
                    trigger.setAttribute('aria-expanded', 'false');
                    trigger.focus();
                    break;
            }
        });

        // Handle boutique selection
        dropdown.querySelectorAll('[role="menuitem"]').forEach(option => {
            option.addEventListener('click', async (e) => {
                e.preventDefault();
                const boutiqueId = option.dataset.boutiqueId;
                if (boutiqueId) {
                    await this.selectBoutique(boutiqueId);
                }
            });
        });
    },

    /**
     * Select a boutique
     * @param {string|number} boutiqueId - Boutique ID
     */
    async selectBoutique(boutiqueId) {
        try {
            const response = await fetch('/api/boutique/select', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
                body: JSON.stringify({ boutique_id: boutiqueId }),
            });

            if (response.ok) {
                window.location.reload();
            } else {
                this.showToast('Erreur lors du changement de boutique', 'error');
            }
        } catch (error) {
            console.error('Error selecting boutique:', error);
            this.showToast('Erreur de connexion', 'error');
        }
    },

    /**
     * Initialize notifications dropdown
     */
    initNotifications() {
        const trigger = document.querySelector('#notifications-btn');
        const dropdown = document.querySelector('#notifications-menu');
        const badge = document.querySelector('#notifications-badge');

        if (!trigger || !dropdown) return;

        // Toggle dropdown
        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = dropdown.classList.toggle('hidden');
            trigger.setAttribute('aria-expanded', !isHidden);
            if (!isHidden) {
                this.loadNotifications();
            }
        });

        // Close on outside click
        document.addEventListener('click', (e) => {
            if (!trigger.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
            }
        });

        // Keyboard navigation
        trigger.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                dropdown.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
            } else if (e.key === 'ArrowDown') {
                e.preventDefault();
                dropdown.classList.remove('hidden');
                trigger.setAttribute('aria-expanded', 'true');
                this.loadNotifications();
                const firstItem = dropdown.querySelector('[role="menuitem"]');
                firstItem?.focus();
            }
        });
    },

    /**
     * Load notifications
     */
    async loadNotifications() {
        const dropdown = document.querySelector('#notifications-menu');
        const list = dropdown?.querySelector('.notifications-list');
        const badge = document.querySelector('#notifications-badge');

        if (!list) return;

        try {
            const response = await fetch('/api/notifications', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
            });

            if (response.ok) {
                const data = await response.json();
                this.renderNotifications(data.notifications || []);

                // Update badge
                if (badge) {
                    const unreadCount = data.unread_count || 0;
                    badge.textContent = unreadCount;
                    badge.style.display = unreadCount > 0 ? 'flex' : 'none';
                }
            }
        } catch (error) {
            console.error('Error loading notifications:', error);
        }
    },

    /**
     * Render notifications list
     * @param {Array} notifications - Notifications array
     */
    renderNotifications(notifications) {
        const dropdown = document.querySelector('#notifications-menu');
        if (!dropdown) return;

        const list = dropdown.querySelector('.notifications-list');
        if (!list) return;

        if (notifications.length === 0) {
            list.innerHTML = `
                <div class="p-4 text-center text-slate-500 text-sm">
                    Aucune notification
                </div>
            `;
            return;
        }

        list.innerHTML = notifications.map(notification => `
            <div class="notification-item p-3 hover:bg-slate-50 border-b border-slate-100 last:border-0"
                 data-id="${notification.id}"
                 tabindex="0"
                 role="menuitem">
                <div class="flex items-start gap-3">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-900">${this.escapeHtml(notification.title)}</p>
                        <p class="text-xs text-slate-500 mt-0.5">${this.escapeHtml(notification.message)}</p>
                        <p class="text-xs text-slate-400 mt-1">${this.formatDate(notification.created_at)}</p>
                    </div>
                    ${!notification.read_at ? `
                        <button type="button"
                                class="notification-mark-read text-xs text-blue-600 hover:text-blue-800 font-medium"
                                data-id="${notification.id}"
                                aria-label="Marquer comme lu">
                            Marquer lu
                        </button>
                    ` : ''}
                </div>
            </div>
        `).join('');
    },

    /**
     * Mark notification as read
     * @param {string} id - Notification ID
     */
    async markNotificationRead(id) {
        try {
            const response = await fetch(`/api/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
            });

            if (response.ok) {
                this.loadNotifications();
            }
        } catch (error) {
            console.error('Error marking notification as read:', error);
        }
    },

    /**
     * Initialize user menu
     */
    initUserMenu() {
        const trigger = document.querySelector('#user-btn');
        const dropdown = document.querySelector('#user-menu');

        if (!trigger || !dropdown) return;

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = dropdown.classList.toggle('hidden');
            trigger.setAttribute('aria-expanded', !isHidden);
        });

        document.addEventListener('click', (e) => {
            if (!trigger.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
            }
        });

        trigger.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                dropdown.classList.add('hidden');
                trigger.setAttribute('aria-expanded', 'false');
            } else if (e.key === 'ArrowDown') {
                e.preventDefault();
                dropdown.classList.remove('hidden');
                trigger.setAttribute('aria-expanded', 'true');
                dropdown.querySelector('[role="menuitem"]')?.focus();
            }
        });

        dropdown.addEventListener('keydown', (e) => {
            const items = Array.from(dropdown.querySelectorAll('[role="menuitem"]'));
            const currentIndex = items.indexOf(document.activeElement);

            switch (e.key) {
                case 'ArrowDown':
                    e.preventDefault();
                    items[(currentIndex + 1) % items.length]?.focus();
                    break;
                case 'ArrowUp':
                    e.preventDefault();
                    items[(currentIndex - 1 + items.length) % items.length]?.focus();
                    break;
                case 'Escape':
                    dropdown.classList.add('hidden');
                    trigger.setAttribute('aria-expanded', 'false');
                    trigger.focus();
                    break;
            }
        });
    },

    /**
     * Initialize global search
     */
    initSearch() {
        const searchInput = document.querySelector('#global-search');
        const searchResults = document.querySelector('#search-results');

        if (!searchInput || !searchResults) return;

        let debounceTimer;

        searchInput.addEventListener('input', (e) => {
            clearTimeout(debounceTimer);
            const query = e.target.value.trim();

            if (query.length < 2) {
                searchResults.classList.add('hidden');
                return;
            }

            debounceTimer = setTimeout(() => {
                this.performSearch(query);
            }, 300);
        });

        searchInput.addEventListener('focus', () => {
            if (searchInput.value.trim().length >= 2) {
                this.performSearch(searchInput.value.trim());
            }
        });

        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.classList.add('hidden');
            }
        });

        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                searchResults.classList.add('hidden');
                searchInput.blur();
            }
        });
    },

    /**
     * Perform global search
     * @param {string} query - Search query
     */
    async performSearch(query) {
        const searchResults = document.querySelector('#search-results');
        if (!searchResults) return;

        try {
            const response = await fetch(`/api/search?q=${encodeURIComponent(query)}`, {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
            });

            if (response.ok) {
                const data = await response.json();
                this.renderSearchResults(data.results || []);
                searchResults.classList.remove('hidden');
            }
        } catch (error) {
            console.error('Error searching:', error);
        }
    },

    /**
     * Render search results
     * @param {Array} results - Search results
     */
    renderSearchResults(results) {
        const searchResults = document.querySelector('#search-results');
        if (!searchResults) return;

        if (results.length === 0) {
            searchResults.innerHTML = `
                <div class="p-3 text-center text-slate-500 text-sm">
                    Aucun résultat pour cette recherche
                </div>
            `;
            return;
        }

        // Group by type
        const grouped = results.reduce((acc, item) => {
            const type = item.type || 'other';
            if (!acc[type]) acc[type] = [];
            acc[type].push(item);
            return acc;
        }, {});

        searchResults.innerHTML = Object.entries(grouped).map(([type, items]) => `
            <div class="search-group">
                <h4 class="px-3 py-2 text-xs font-semibold text-slate-500 uppercase tracking-wider bg-slate-50">
                    ${this.getTypeLabel(type)}
                </h4>
                ${items.map(item => `
                    <a href="${item.url}" class="search-result-item flex items-center gap-3 px-3 py-2 hover:bg-slate-50" tabindex="0">
                        <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <use href="#heroicon-${this.getTypeIcon(type)}"></use>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-slate-900 truncate">${this.escapeHtml(item.name)}</p>
                            ${item.subtitle ? `<p class="text-xs text-slate-500 truncate">${this.escapeHtml(item.subtitle)}</p>` : ''}
                        </div>
                    </a>
                `).join('')}
            </div>
        `).join('');
    },

    /**
     * Get label for result type
     * @param {string} type - Result type
     * @returns {string}
     */
    getTypeLabel(type) {
        const labels = {
            produit: 'Produits',
            client: 'Clients',
            fournisseur: 'Fournisseurs',
            vente: 'Ventes',
            bon_commande: 'Bons de commande',
            categorie: 'Catégories',
            other: 'Autres',
        };
        return labels[type] || 'Résultats';
    },

    /**
     * Get icon for result type
     * @param {string} type - Result type
     * @returns {string}
     */
    getTypeIcon(type) {
        const icons = {
            produit: 'cube',
            client: 'user-group',
            fournisseur: 'truck',
            vente: 'shopping-bag',
            bon_commande: 'document-text',
            categorie: 'folder',
            other: 'magnifying-glass',
        };
        return icons[type] || 'magnifying-glass';
    },

    /**
     * Initialize mobile search toggle
     */
    initMobileSearchToggle() {
        const searchBtn = document.querySelector('#mobile-search-btn');
        const mobileSearch = document.querySelector('#mobile-search');

        if (!searchBtn || !mobileSearch) return;

        searchBtn.addEventListener('click', () => {
            const isHidden = mobileSearch.style.display === 'none' || mobileSearch.style.display === '';
            mobileSearch.style.display = isHidden ? 'block' : 'none';
            if (isHidden) {
                mobileSearch.querySelector('input')?.focus();
            }
        });
    },

    /**
     * Bind global close events for all dropdowns
     */
    bindGlobalCloseEvents() {
        document.addEventListener('click', (e) => {
            // Close all dropdowns when clicking outside
            document.querySelectorAll('[role="menu"].hidden, [role="menu"][style*="display: none"]').forEach(menu => {
                const trigger = document.querySelector(`[aria-controls="${menu.id}"]`);
                if (trigger && !trigger.contains(e.target) && !menu.contains(e.target)) {
                    menu.classList.add('hidden');
                    trigger.setAttribute('aria-expanded', 'false');
                }
            });
        });

        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                document.querySelectorAll('[role="menu"]:not(.hidden)').forEach(menu => {
                    menu.classList.add('hidden');
                    const trigger = document.querySelector(`[aria-controls="${menu.id}"]`);
                    trigger?.setAttribute('aria-expanded', 'false');
                });
            }
        });
    },

    /**
     * Escape HTML
     * @param {string} text - Text to escape
     * @returns {string}
     */
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    },

    /**
     * Format date for display
     * @param {string} dateString - ISO date string
     * @returns {string}
     */
    formatDate(dateString) {
        const date = new Date(dateString);
        const now = new Date();
        const diff = now - date;

        if (diff < 60000) return 'À l\'instant';
        if (diff < 3600000) return `Il y a ${Math.floor(diff / 60000)} min`;
        if (diff < 86400000) return `Il y a ${Math.floor(diff / 3600000)} h`;
        if (diff < 604800000) return `Il y a ${Math.floor(diff / 86400000)} j`;

        return date.toLocaleDateString('fr-FR', { day: '2-digit', month: '2-digit', year: 'numeric' });
    },

    /**
     * Show toast notification
     * @param {string} message - Message to show
     * @param {string} type - Toast type (success, error, warning, info)
     */
    showToast(message, type = 'info') {
        // Try to use the global toast utility if available
        if (window.Toast && typeof window.Toast.show === 'function') {
            window.Toast.show(message, type);
        } else {
            console.log(`[${type.toUpperCase()}] ${message}`);
        }
    },
};

// Initialize on DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => Topbar.init());
} else {
    Topbar.init();
}

// Export for global access
window.Topbar = Topbar;

export default Topbar;