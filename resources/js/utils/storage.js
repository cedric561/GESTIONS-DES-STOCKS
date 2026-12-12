/**
 * Storage Utilities
 * localStorage and sessionStorage wrappers with JSON support and error handling
 */

/**
 * Check if storage is available
 * @param {Storage} storage - Storage object to test
 * @returns {boolean}
 */
function isStorageAvailable(storage) {
    try {
        const test = '__storage_test__';
        storage.setItem(test, test);
        storage.removeItem(test);
        return true;
    } catch (e) {
        return false;
    }
}

const localStorageAvailable = isStorageAvailable(window.localStorage);
const sessionStorageAvailable = isStorageAvailable(window.sessionStorage);

/**
 * Safe JSON parse
 * @param {string} value - JSON string
 * @param {*} fallback - Fallback value
 * @returns {*}
 */
function safeParse(value, fallback = null) {
    try {
        return JSON.parse(value);
    } catch (e) {
        return fallback;
    }
}

/**
 * Safe JSON stringify
 * @param {*} value - Value to stringify
 * @param {string} fallback - Fallback string
 * @returns {string}
 */
function safeStringify(value, fallback = '{}') {
    try {
        return JSON.stringify(value);
    } catch (e) {
        return fallback;
    }
}

/**
 * Create storage wrapper
 * @param {Storage} storage - Storage object
 * @returns {Object}
 */
function createStorage(storage) {
    const available = isStorageAvailable(storage);

    return {
        /**
         * Get item with JSON parsing
         * @param {string} key - Storage key
         * @param {*} defaultValue - Default value if not found
         * @returns {*}
         */
        get(key, defaultValue = null) {
            if (!available) return defaultValue;
            try {
                const value = storage.getItem(key);
                return value !== null ? safeParse(value, defaultValue) : defaultValue;
            } catch (e) {
                return defaultValue;
            }
        },

        /**
         * Set item with JSON stringification
         * @param {string} key - Storage key
         * @param {*} value - Value to store
         * @returns {boolean} Success
         */
        set(key, value) {
            if (!available) return false;
            try {
                storage.setItem(key, safeStringify(value));
                return true;
            } catch (e) {
                console.error('Storage set error:', e);
                return false;
            }
        },

        /**
         * Remove item
         * @param {string} key - Storage key
         * @returns {boolean} Success
         */
        remove(key) {
            if (!available) return false;
            try {
                storage.removeItem(key);
                return true;
            } catch (e) {
                return false;
            }
        },

        /**
         * Clear all items
         * @returns {boolean} Success
         */
        clear() {
            if (!available) return false;
            try {
                storage.clear();
                return true;
            } catch (e) {
                return false;
            }
        },

        /**
         * Get all keys
         * @returns {string[]}
         */
        keys() {
            if (!available) return [];
            try {
                return Object.keys(storage);
            } catch (e) {
                return [];
            }
        },

        /**
         * Check if key exists
         * @param {string} key - Storage key
         * @returns {boolean}
         */
        has(key) {
            if (!available) return false;
            return storage.getItem(key) !== null;
        },

        /**
         * Get multiple items at once
         * @param {...string} keys - Keys to retrieve
         * @returns {Object}
         */
        getMultiple(...keys) {
            const result = {};
            keys.forEach(key => {
                result[key] = this.get(key);
            });
            return result;
        },

        /**
         * Set multiple items at once
         * @param {Object} items - Key-value pairs
         * @returns {boolean} Success
         */
        setMultiple(items) {
            try {
                Object.entries(items).forEach(([key, value]) => {
                    this.set(key, value);
                });
                return true;
            } catch (e) {
                return false;
            }
        },

        /**
         * Remove multiple items
         * @param {...string} keys - Keys to remove
         * @returns {boolean} Success
         */
        removeMultiple(...keys) {
            try {
                keys.forEach(key => this.remove(key));
                return true;
            } catch (e) {
                return false;
            }
        },

        /**
         * Watch for changes to a key (same tab)
         * @param {string} key - Key to watch
         * @param {Function} callback - Callback function
         * @returns {Function} Unwatch function
         */
        watch(key, callback) {
            const handler = (e) => {
                if (e.key === key) {
                    callback(safeParse(e.newValue), safeParse(e.oldValue));
                }
            };
            window.addEventListener('storage', handler);
            return () => window.removeEventListener('storage', handler);
        },

        /**
         * Get storage info
         * @returns {Object}
         */
        info() {
            if (!available) return { available: false, used: 0, remaining: 0, total: 0 };

            let used = 0;
            for (let key in storage) {
                if (storage.hasOwnProperty(key)) {
                    used += storage[key].length + key.length;
                }
            }

            // Estimate total (usually 5MB)
            const total = 5 * 1024 * 1024;

            return {
                available: true,
                used,
                remaining: Math.max(0, total - used),
                total,
                usagePercent: Math.round((used / total) * 100),
            };
        },
    };
}

// Export storage instances
export const localStore = createStorage(window.localStorage);
export const sessionStore = createStorage(window.sessionStorage);

/**
 * Application-specific storage keys
 */
export const STORAGE_KEYS = {
    // User preferences
    THEME: 'app.theme',
    SIDEBAR_COLLAPSED: 'app.sidebarCollapsed',
    LANGUAGE: 'app.language',
    TABLE_DENSITY: 'app.tableDensity',

    // Current context
    CURRENT_BOUTIQUE: 'app.currentBoutique',
    CURRENT_ENTREPRISE: 'app.currentEntreprise',

    // Form drafts
    VENTE_DRAFT: 'forms.venteDraft',
    BON_COMMANDE_DRAFT: 'forms.bonCommandeDraft',
    RECEPTION_DRAFT: 'forms.receptionDraft',
    DEPENSE_DRAFT: 'forms.depenseDraft',
    CLIENT_DRAFT: 'forms.clientDraft',
    FOURNISSEUR_DRAFT: 'forms.fournisseurDraft',
    PRODUIT_DRAFT: 'forms.produitDraft',

    // Table preferences
    TABLE_COLUMNS: 'tables.columns.',
    TABLE_SORT: 'tables.sort.',
    TABLE_PAGE: 'tables.page.',
    TABLE_PER_PAGE: 'tables.perPage.',

    // Filters
    VENTES_FILTERS: 'filters.ventes',
    STOCK_FILTERS: 'filters.stock',
    REAPPRO_FILTERS: 'filters.reappro',
    CAISSE_FILTERS: 'filters.caisse',
    DEPENSES_FILTERS: 'filters.depenses',
    CREDITS_CLIENT_FILTERS: 'filters.creditsClient',
    CREDITS_FOURNISSEUR_FILTERS: 'filters.creditsFournisseur',
    CLIENTS_FILTERS: 'filters.clients',
    FOURNISSEURS_FILTERS: 'filters.fournisseurs',

    // Notifications
    NOTIFICATIONS_READ: 'notifications.read',
    NOTIFICATIONS_DISMISSED: 'notifications.dismissed',

    // Recent items
    RECENT_PRODUITS: 'recent.produits',
    RECENT_CLIENTS: 'recent.clients',
    RECENT_FOURNISSEURS: 'recent.fournisseurs',
    RECENT_VENTES: 'recent.ventes',
};

/**
 * Theme storage helpers
 */
export const themeStore = {
    get() {
        return localStore.get(STORAGE_KEYS.THEME, 'system');
    },
    set(theme) {
        return localStore.set(STORAGE_KEYS.THEME, theme);
    },
    apply() {
        const theme = this.get();
        const root = document.documentElement;

        if (theme === 'system') {
            const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            root.classList.toggle('dark', prefersDark);
        } else {
            root.classList.toggle('dark', theme === 'dark');
        }
    },
    init() {
        this.apply();

        // Listen for system theme changes
        if (this.get() === 'system') {
            const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
            mediaQuery.addEventListener('change', () => this.apply());
        }
    },
};

/**
 * Sidebar state storage
 */
export const sidebarStore = {
    get() {
        return localStore.get(STORAGE_KEYS.SIDEBAR_COLLAPSED, false);
    },
    set(collapsed) {
        return localStore.set(STORAGE_KEYS.SIDEBAR_COLLAPSED, collapsed);
    },
    toggle() {
        const collapsed = !this.get();
        this.set(collapsed);
        return collapsed;
    },
};

/**
 * Current boutique context
 */
export const boutiqueStore = {
    get() {
        return sessionStore.get(STORAGE_KEYS.CURRENT_BOUTIQUE);
    },
    set(boutique) {
        return sessionStore.set(STORAGE_KEYS.CURRENT_BOUTIQUE, boutique);
    },
    clear() {
        return sessionStore.remove(STORAGE_KEYS.CURRENT_BOUTIQUE);
    },
};

/**
 * Form draft storage
 */
export const draftStore = {
    /**
     * Save form draft
     * @param {string} key - Draft key
     * @param {Object} data - Form data
     * @param {number} ttl - Time to live in ms (default: 24h)
     */
    save(key, data, ttl = 24 * 60 * 60 * 1000) {
        const draft = {
            data,
            timestamp: Date.now(),
            ttl,
        };
        return sessionStore.set(key, draft);
    },

    /**
     * Get form draft
     * @param {string} key - Draft key
     * @param {number} maxAge - Max age in ms (default: 24h)
     * @returns {Object|null}
     */
    get(key, maxAge = 24 * 60 * 60 * 1000) {
        const draft = sessionStore.get(key);
        if (!draft) return null;

        if (Date.now() - draft.timestamp > (draft.ttl || maxAge)) {
            this.clear(key);
            return null;
        }

        return draft.data;
    },

    /**
     * Clear form draft
     * @param {string} key - Draft key
     */
    clear(key) {
        sessionStore.remove(key);
    },

    /**
     * Check if draft exists and is valid
     * @param {string} key - Draft key
     * @returns {boolean}
     */
    has(key) {
        return this.get(key) !== null;
    },
};

/**
 * Table preferences storage
 */
export const tableStore = {
    /**
     * Get column visibility for table
     * @param {string} tableId - Table identifier
     * @returns {Object}
     */
    getColumns(tableId) {
        return localStore.get(STORAGE_KEYS.TABLE_COLUMNS + tableId, {});
    },

    /**
     * Set column visibility for table
     * @param {string} tableId - Table identifier
     * @param {Object} columns - Column visibility object
     */
    setColumns(tableId, columns) {
        return localStore.set(STORAGE_KEYS.TABLE_COLUMNS + tableId, columns);
    },

    /**
     * Get sort preferences for table
     * @param {string} tableId - Table identifier
     * @returns {Object}
     */
    getSort(tableId) {
        return localStore.get(STORAGE_KEYS.TABLE_SORT + tableId, { column: null, direction: 'asc' });
    },

    /**
     * Set sort preferences for table
     * @param {string} tableId - Table identifier
     * @param {Object} sort - Sort object { column, direction }
     */
    setSort(tableId, sort) {
        return localStore.set(STORAGE_KEYS.TABLE_SORT + tableId, sort);
    },

    /**
     * Get page number for table
     * @param {string} tableId - Table identifier
     * @returns {number}
     */
    getPage(tableId) {
        return localStore.get(STORAGE_KEYS.TABLE_PAGE + tableId, 1);
    },

    /**
     * Set page number for table
     * @param {string} tableId - Table identifier
     * @param {number} page - Page number
     */
    setPage(tableId, page) {
        return localStore.set(STORAGE_KEYS.TABLE_PAGE + tableId, page);
    },

    /**
     * Get per page for table
     * @param {string} tableId - Table identifier
     * @returns {number}
     */
    getPerPage(tableId) {
        return localStore.get(STORAGE_KEYS.TABLE_PER_PAGE + tableId, 25);
    },

    /**
     * Set per page for table
     * @param {string} tableId - Table identifier
     * @param {number} perPage - Items per page
     */
    setPerPage(tableId, perPage) {
        return localStore.set(STORAGE_KEYS.TABLE_PER_PAGE + tableId, perPage);
    },

    /**
     * Clear all preferences for table
     * @param {string} tableId - Table identifier
     */
    clear(tableId) {
        localStore.removeMultiple(
            STORAGE_KEYS.TABLE_COLUMNS + tableId,
            STORAGE_KEYS.TABLE_SORT + tableId,
            STORAGE_KEYS.TABLE_PAGE + tableId,
            STORAGE_KEYS.TABLE_PER_PAGE + tableId
        );
    },
};

/**
 * Filter preferences storage
 */
export const filterStore = {
    /**
     * Get filters for a page
     * @param {string} page - Page identifier
     * @returns {Object}
     */
    get(page) {
        const key = `filters.${page}`;
        return sessionStore.get(key, {});
    },

    /**
     * Set filters for a page
     * @param {string} page - Page identifier
     * @param {Object} filters - Filter object
     */
    set(page, filters) {
        const key = `filters.${page}`;
        return sessionStore.set(key, filters);
    },

    /**
     * Clear filters for a page
     * @param {string} page - Page identifier
     */
    clear(page) {
        const key = `filters.${page}`;
        return sessionStore.remove(key);
    },
};

/**
 * Notification storage
 */
export const notificationStore = {
    /**
     * Mark notification as read
     * @param {string} id - Notification ID
     */
    markRead(id) {
        const read = this.getRead();
        read.add(id);
        localStore.set(STORAGE_KEYS.NOTIFICATIONS_READ, Array.from(read));
    },

    /**
     * Get read notification IDs
     * @returns {Set}
     */
    getRead() {
        const read = localStore.get(STORAGE_KEYS.NOTIFICATIONS_READ, []);
        return new Set(read);
    },

    /**
     * Check if notification is read
     * @param {string} id - Notification ID
     * @returns {boolean}
     */
    isRead(id) {
        return this.getRead().has(id);
    },

    /**
     * Dismiss notification
     * @param {string} id - Notification ID
     */
    dismiss(id) {
        const dismissed = this.getDismissed();
        dismissed.add(id);
        localStore.set(STORAGE_KEYS.NOTIFICATIONS_DISMISSED, Array.from(dismissed));
    },

    /**
     * Get dismissed notification IDs
     * @returns {Set}
     */
    getDismissed() {
        const dismissed = localStore.get(STORAGE_KEYS.NOTIFICATIONS_DISMISSED, []);
        return new Set(dismissed);
    },

    /**
     * Check if notification is dismissed
     * @param {string} id - Notification ID
     * @returns {boolean}
     */
    isDismissed(id) {
        return this.getDismissed().has(id);
    },
};

/**
 * Recent items storage (max 10 items)
 */
export const recentStore = {
    /**
     * Add item to recent list
     * @param {string} key - Recent list key
     * @param {Object} item - Item to add (must have id)
     * @param {number} maxItems - Maximum items to keep
     */
    add(key, item, maxItems = 10) {
        if (!item.id) return;

        const list = this.get(key);
        const filtered = list.filter(i => i.id !== item.id);
        filtered.unshift({ ...item, timestamp: Date.now() });

        if (filtered.length > maxItems) {
            filtered.length = maxItems;
        }

        localStore.set(key, filtered);
    },

    /**
     * Get recent items
     * @param {string} key - Recent list key
     * @returns {Array}
     */
    get(key) {
        return localStore.get(key, []);
    },

    /**
     * Clear recent list
     * @param {string} key - Recent list key
     */
    clear(key) {
        localStore.remove(key);
    },
};

export default {
    localStore,
    sessionStore,
    STORAGE_KEYS,
    themeStore,
    sidebarStore,
    boutiqueStore,
    draftStore,
    tableStore,
    filterStore,
    notificationStore,
    recentStore,
};