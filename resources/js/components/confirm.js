/**
 * Confirm Component
 * Confirmation dialogs with multiple styles, async support, and accessibility
 */

const Confirm = {
    /**
     * Active confirm dialog
     */
    activeDialog: null,

    /**
     * Default configuration
     */
    defaults: {
        title: 'Confirmation',
        message: 'Êtes-vous sûr de vouloir continuer ?',
        type: 'warning', // warning, danger, info, success
        confirmText: 'Confirmer',
        cancelText: 'Annuler',
        confirmVariant: 'primary', // primary, danger, success, warning
        size: 'md', // sm, md, lg
        showCloseButton: true,
        closeOnOverlayClick: true,
        closeOnEscape: true,
        focusCancel: false,
        loading: false,
    },

    /**
     * Type configurations
     */
    types: {
        warning: {
            icon: 'exclamation-triangle',
            iconColor: 'text-yellow-500',
            bgColor: 'bg-yellow-50',
            borderColor: 'border-yellow-200',
        },
        danger: {
            icon: 'x-circle',
            iconColor: 'text-red-500',
            bgColor: 'bg-red-50',
            borderColor: 'border-red-200',
        },
        info: {
            icon: 'information-circle',
            iconColor: 'text-blue-500',
            bgColor: 'bg-blue-50',
            borderColor: 'border-blue-200',
        },
        success: {
            icon: 'check-circle',
            iconColor: 'text-green-500',
            bgColor: 'bg-green-50',
            borderColor: 'border-green-200',
        },
    },

    /**
     * Size configurations
     */
    sizes: {
        sm: 'max-w-sm',
        md: 'max-w-md',
        lg: 'max-w-lg',
    },

    /**
     * Initialize confirm system
     */
    init() {
        this.injectStyles();
    },

    /**
     * Inject required styles
     */
    injectStyles() {
        if (document.getElementById('confirm-styles')) return;

        const style = document.createElement('style');
        style.id = 'confirm-styles';
        style.textContent = `
            .confirm-overlay {
                @apply fixed inset-0 bg-black/50 backdrop-blur-sm z-[9999] flex items-center justify-center p-4;
                @apply transition-opacity duration-200 ease-out;
            }
            .confirm-overlay.hidden {
                @apply opacity-0 pointer-events-none;
            }
            .confirm-dialog {
                @apply bg-white rounded-xl shadow-xl w-full transform transition-all duration-200 ease-out;
                @apply scale-95 opacity-0;
            }
            .confirm-overlay:not(.hidden) .confirm-dialog {
                @apply scale-100 opacity-100;
            }
            .confirm-loading .confirm-btn-primary {
                @apply relative text-transparent;
            }
            .confirm-loading .confirm-btn-primary::after {
                @apply content-[''] absolute top-1/2 left-1/2 w-5 h-5 -translate-x-1/2 -translate-y-1/2;
                @apply border-2 border-current border-t-transparent rounded-full animate-spin;
            }
            @keyframes confirm-shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-4px); }
                75% { transform: translateX(4px); }
            }
            .confirm-shake {
                animation: confirm-shake 0.4s ease-in-out;
            }
        `;
        document.head.appendChild(style);
    },

    /**
     * Show confirmation dialog
     * @param {Object} options - Dialog options
     * @returns {Promise<boolean>} Promise resolving to true if confirmed
     */
    show(options = {}) {
        const config = { ...this.defaults, ...options };

        return new Promise((resolve) => {
            // Close existing dialog
            if (this.activeDialog) {
                this.close(this.activeDialog, false);
            }

            const dialog = this.createDialog(config, resolve);
            this.activeDialog = dialog;

            document.body.appendChild(dialog.overlay);

            // Animate in
            requestAnimationFrame(() => {
                dialog.overlay.classList.remove('hidden');
            });

            // Focus management
            this.manageFocus(dialog);

            // Bind events
            this.bindEvents(dialog, config, resolve);
        });
    },

    /**
     * Create dialog elements
     * @param {Object} config - Configuration
     * @param {Function} resolve - Promise resolve function
     * @returns {Object} Dialog elements
     */
    createDialog(config, resolve) {
        const typeConfig = this.types[config.type] || this.types.warning;
        const sizeClass = this.sizes[config.size] || this.sizes.md;

        const icons = {
            warning: `<svg class="w-6 h-6 ${typeConfig.iconColor}" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>`,
            danger: `<svg class="w-6 h-6 ${typeConfig.iconColor}" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>`,
            info: `<svg class="w-6 h-6 ${typeConfig.iconColor}" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>`,
            success: `<svg class="w-6 h-6 ${typeConfig.iconColor}" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>`,
        };

        const variantClasses = {
            primary: 'bg-blue-600 hover:bg-blue-700 text-white',
            danger: 'bg-red-600 hover:bg-red-700 text-white',
            success: 'bg-green-600 hover:bg-green-700 text-white',
            warning: 'bg-yellow-600 hover:bg-yellow-700 text-white',
            secondary: 'bg-gray-600 hover:bg-gray-700 text-white',
        };

        const overlay = document.createElement('div');
        overlay.className = `confirm-overlay hidden ${config.className || ''}`;
        overlay.setAttribute('role', 'dialog');
        overlay.setAttribute('aria-modal', 'true');
        overlay.setAttribute('aria-labelledby', 'confirm-title');
        overlay.setAttribute('aria-describedby', 'confirm-message');

        let html = `
            <div class="confirm-dialog ${sizeClass} ${typeConfig.bgColor} ${typeConfig.borderColor} border">
                <div class="flex items-start gap-4 p-6">
                    ${config.icon !== false ? `
                        <div class="confirm-icon flex-shrink-0 mt-1">
                            ${icons[config.type] || icons.warning}
                        </div>
                    ` : ''}
                    <div class="confirm-content flex-1 min-w-0">
                        <h3 id="confirm-title" class="text-lg font-semibold text-gray-900">${this.escapeHtml(config.title)}</h3>
                        <p id="confirm-message" class="mt-2 text-sm text-gray-600">${this.escapeHtml(config.message)}</p>
                        ${config.details ? `<div class="mt-3 text-sm text-gray-500">${this.escapeHtml(config.details)}</div>` : ''}
                        ${config.checkbox ? `
                            <label class="mt-4 flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" class="confirm-checkbox h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" ${config.checkbox.checked ? 'checked' : ''}>
                                <span class="text-sm text-gray-700">${this.escapeHtml(config.checkbox.label)}</span>
                            </label>
                        ` : ''}
                        ${config.input ? `
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 mb-1">${this.escapeHtml(config.input.label)}</label>
                                <input type="${config.input.type || 'text'}" class="confirm-input w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm" placeholder="${this.escapeHtml(config.input.placeholder || '')}" value="${this.escapeHtml(config.input.value || '')}" ${config.input.required ? 'required' : ''}>
                                ${config.input.help ? `<p class="mt-1 text-xs text-gray-500">${this.escapeHtml(config.input.help)}</p>` : ''}
                            </div>
                        ` : ''}
                    </div>
                    ${config.showCloseButton ? `
                        <button type="button" class="confirm-close flex-shrink-0 p-1 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors" aria-label="Fermer">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg>
                        </button>
                    ` : ''}
                </div>
                <div class="confirm-actions px-6 py-4 bg-gray-50 rounded-b-xl flex items-center justify-end gap-3 border-t border-gray-100">
                    <button type="button" class="confirm-btn-cancel px-4 py-2 text-sm font-medium rounded-lg border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                        ${this.escapeHtml(config.cancelText)}
                    </button>
                    <button type="button" class="confirm-btn-primary px-4 py-2 text-sm font-medium rounded-lg ${variantClasses[config.confirmVariant] || variantClasses.primary} focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" ${config.loading ? 'disabled' : ''}>
                        ${config.loading ? '' : this.escapeHtml(config.confirmText)}
                    </button>
                </div>
            </div>
        `;

        overlay.innerHTML = html;

        return {
            overlay,
            dialog: overlay.querySelector('.confirm-dialog'),
            btnConfirm: overlay.querySelector('.confirm-btn-primary'),
            btnCancel: overlay.querySelector('.confirm-btn-cancel'),
            btnClose: overlay.querySelector('.confirm-close'),
            checkbox: overlay.querySelector('.confirm-checkbox'),
            input: overlay.querySelector('.confirm-input'),
        };
    },

    /**
     * Bind dialog events
     * @param {Object} dialog - Dialog elements
     * @param {Object} config - Configuration
     * @param {Function} resolve - Promise resolve function
     */
    bindEvents(dialog, config, resolve) {
        const close = (result, value = null) => {
            this.close(dialog, result, value);
            resolve({ confirmed: result, value });
        };

        // Confirm button
        dialog.btnConfirm.addEventListener('click', () => {
            if (config.loading) return;

            // Check checkbox if required
            if (config.checkbox?.required && dialog.checkbox && !dialog.checkbox.checked) {
                this.shake(dialog.dialog);
                return;
            }

            // Check input if required
            if (config.input?.required && dialog.input && !dialog.input.value.trim()) {
                this.shake(dialog.dialog);
                dialog.input.focus();
                return;
            }

            const value = dialog.input ? dialog.input.value : (dialog.checkbox ? dialog.checkbox.checked : true);
            close(true, value);
        });

        // Cancel button
        dialog.btnCancel.addEventListener('click', () => close(false));

        // Close button
        if (dialog.btnClose) {
            dialog.btnClose.addEventListener('click', () => close(false));
        }

        // Overlay click
        if (config.closeOnOverlayClick) {
            dialog.overlay.addEventListener('click', (e) => {
                if (e.target === dialog.overlay) {
                    close(false);
                }
            });
        }

        // Escape key
        if (config.closeOnEscape) {
            const handleEscape = (e) => {
                if (e.key === 'Escape') {
                    close(false);
                    document.removeEventListener('keydown', handleEscape);
                }
            };
            document.addEventListener('keydown', handleEscape);
            dialog.overlay._escapeHandler = handleEscape;
        }

        // Enter key on input
        if (dialog.input) {
            dialog.input.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    dialog.btnConfirm.click();
                }
            });
        }
    },

    /**
     * Manage focus for accessibility
     * @param {Object} dialog - Dialog elements
     */
    manageFocus(dialog) {
        // Store previously focused element
        dialog.overlay._previousFocus = document.activeElement;

        // Focus confirm or cancel button
        const focusTarget = dialog.overlay._focusTarget = this.defaults.focusCancel
            ? dialog.btnCancel
            : dialog.btnConfirm;

        setTimeout(() => focusTarget?.focus(), 100);

        // Trap focus
        const focusableElements = dialog.overlay.querySelectorAll(
            'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
        );
        const firstElement = focusableElements[0];
        const lastElement = focusableElements[focusableElements.length - 1];

        dialog.overlay._focusTrap = (e) => {
            if (e.key !== 'Tab') return;

            if (e.shiftKey) {
                if (document.activeElement === firstElement) {
                    e.preventDefault();
                    lastElement.focus();
                }
            } else {
                if (document.activeElement === lastElement) {
                    e.preventDefault();
                    firstElement.focus();
                }
            }
        };

        document.addEventListener('keydown', dialog.overlay._focusTrap);
    },

    /**
     * Close dialog
     * @param {Object} dialog - Dialog elements
     * @param {boolean} result - Confirmation result
     * @param {*} value - Optional value
     */
    close(dialog, result, value) {
        // Remove focus trap
        if (dialog.overlay._focusTrap) {
            document.removeEventListener('keydown', dialog.overlay._focusTrap);
        }
        if (dialog.overlay._escapeHandler) {
            document.removeEventListener('keydown', dialog.overlay._escapeHandler);
        }

        // Restore focus
        dialog.overlay._previousFocus?.focus();

        // Animate out
        dialog.overlay.classList.add('hidden');

        // Remove after animation
        setTimeout(() => {
            dialog.overlay.remove();
            if (this.activeDialog === dialog) {
                this.activeDialog = null;
            }
        }, 200);
    },

    /**
     * Shake animation for validation errors
     * @param {HTMLElement} element - Element to shake
     */
    shake(element) {
        element.classList.add('confirm-shake');
        setTimeout(() => element.classList.remove('confirm-shake'), 400);
    },

    /**
     * Set loading state
     * @param {boolean} loading - Loading state
     */
    setLoading(loading) {
        if (this.activeDialog) {
            this.activeDialog.overlay.classList.toggle('confirm-loading', loading);
            this.activeDialog.btnConfirm.disabled = loading;
            if (loading) {
                this.activeDialog.btnConfirm.textContent = '';
            } else {
                this.activeDialog.btnConfirm.textContent = this.defaults.confirmText;
            }
        }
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

    // Convenience methods
    /**
     * Simple confirmation
     * @param {string} message - Message
     * @param {Object} options - Options
     * @returns {Promise<boolean>}
     */
    ask(message, options = {}) {
        return this.show({ message, ...options });
    },

    /**
     * Danger confirmation (destructive action)
     * @param {string} message - Message
     * @param {Object} options - Options
     * @returns {Promise<boolean>}
     */
    danger(message, options = {}) {
        return this.show({
            message,
            type: 'danger',
            confirmVariant: 'danger',
            confirmText: options.confirmText || 'Supprimer',
            ...options
        });
    },

    /**
     * Confirm with checkbox
     * @param {string} message - Message
     * @param {string} checkboxLabel - Checkbox label
     * @param {Object} options - Options
     * @returns {Promise<{confirmed: boolean, checked: boolean}>}
     */
    withCheckbox(message, checkboxLabel, options = {}) {
        return this.show({
            message,
            checkbox: { label: checkboxLabel, required: true },
            ...options,
        });
    },

    /**
     * Confirm with input
     * @param {string} message - Message
     * @param {Object} inputConfig - Input configuration
     * @param {Object} options - Options
     * @returns {Promise<{confirmed: boolean, value: string}>}
     */
    withInput(message, inputConfig, options = {}) {
        return this.show({
            message,
            input: inputConfig,
            ...options,
        });
    },

    /**
     * Delete confirmation with name verification
     * @param {string} itemName - Name of item to delete
     * @param {Object} options - Options
     * @returns {Promise<boolean>}
     */
    delete(itemName, options = {}) {
        return this.withInput(
            `Tapez "<strong>${this.escapeHtml(itemName)}</strong>" pour confirmer la suppression`,
            {
                label: 'Confirmation',
                placeholder: itemName,
                required: true,
                help: 'Cette action est irréversible',
            },
            {
                type: 'danger',
                title: 'Supprimer définitivement',
                confirmText: 'Supprimer',
                ...options,
            }
        ).then(({ confirmed, value }) => confirmed && value === itemName);
    },
};

// Initialize on DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => Confirm.init());
} else {
    Confirm.init();
}

// Export for global access
window.Confirm = Confirm;

export default Confirm;