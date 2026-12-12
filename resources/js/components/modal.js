/**
 * Modal Component
 * Handles modal dialogs with various sizes, backdrop, keyboard navigation
 */

const Modal = {
    /**
     * Open modal registry
     */
    openModals: [],

    /**
     * Initialize modal system
     */
    init() {
        this.bindGlobalEvents();
        this.bindExistingModals();
    },

    /**
     * Bind global event listeners
     */
    bindGlobalEvents() {
        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.openModals.length > 0) {
                this.close(this.openModals[this.openModals.length - 1]);
            }
        });

        // Close on backdrop click
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal-backdrop')) {
                const modal = e.target.closest('.modal');
                if (modal && !modal.dataset.staticBackdrop) {
                    this.close(modal);
                }
            }
        });
    },

    /**
     * Bind events for existing modals in DOM
     */
    bindExistingModals() {
        document.querySelectorAll('.modal').forEach(modal => {
            this.bindModalEvents(modal);
        });

        // Trigger buttons
        document.querySelectorAll('[data-modal-target]').forEach(trigger => {
            trigger.addEventListener('click', () => {
                const target = trigger.dataset.modalTarget;
                this.open(target);
            });
        });
    },

    /**
     * Bind events for a specific modal
     * @param {HTMLElement} modal - Modal element
     */
    bindModalEvents(modal) {
        // Close buttons
        modal.querySelectorAll('[data-modal-close]').forEach(btn => {
            btn.addEventListener('click', () => this.close(modal));
        });

        // Focus trap
        modal.addEventListener('keydown', (e) => this.trapFocus(e, modal));
    },

    /**
     * Open a modal
     * @param {string|HTMLElement} target - Modal selector or element
     * @param {Object} options - Modal options
     * @returns {HTMLElement} Modal element
     */
    open(target, options = {}) {
        const modal = typeof target === 'string' ? document.querySelector(target) : target;
        if (!modal) return null;

        // Create backdrop if needed
        let backdrop = modal.querySelector('.modal-backdrop');
        if (!backdrop) {
            backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fixed inset-0 bg-black/50 z-40 opacity-0 transition-opacity duration-200';
            modal.prepend(backdrop);
        }

        // Set options
        if (options.size) {
            modal.dataset.size = options.size;
        }
        if (options.staticBackdrop) {
            modal.dataset.staticBackdrop = 'true';
        }

        // Add to open modals stack
        this.openModals.push(modal);

        // Show modal
        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
        modal.setAttribute('role', 'dialog');
        modal.setAttribute('aria-modal', 'true');

        // Prevent body scroll
        document.body.style.overflow = 'hidden';
        document.body.classList.add('modal-open');

        // Animate in
        requestAnimationFrame(() => {
            backdrop.classList.add('opacity-100');
            const panel = modal.querySelector('.modal-panel');
            panel?.classList.add('opacity-100', 'scale-100');
            panel?.classList.remove('opacity-0', 'scale-95');
        });

        // Focus management
        const focusable = modal.querySelectorAll(
            'a[href], button:not(:disabled), input:not(:disabled), select:not(:disabled), textarea:not(:disabled), [tabindex]:not([tabindex="-1"])'
        );
        const firstFocusable = focusable[0];
        const lastFocusable = focusable[focusable.length - 1];

        modal._firstFocusable = firstFocusable;
        modal._lastFocusable = lastFocusable;

        // Focus first element
        setTimeout(() => firstFocusable?.focus(), 100);

        // Dispatch event
        modal.dispatchEvent(new CustomEvent('modal:open', { detail: { modal } }));

        return modal;
    },

    /**
     * Close a modal
     * @param {HTMLElement} modal - Modal element
     */
    close(modal) {
        if (!modal || !this.openModals.includes(modal)) return;

        // Remove from stack
        const index = this.openModals.indexOf(modal);
        this.openModals.splice(index, 1);

        // Animate out
        const backdrop = modal.querySelector('.modal-backdrop');
        const panel = modal.querySelector('.modal-panel');

        backdrop?.classList.remove('opacity-100');
        panel?.classList.remove('opacity-100', 'scale-100');
        panel?.classList.add('opacity-0', 'scale-95');

        // Wait for animation
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.setAttribute('aria-hidden', 'true');
            modal.removeAttribute('role');
            modal.removeAttribute('aria-modal');

            // Restore body scroll if no more modals
            if (this.openModals.length === 0) {
                document.body.style.overflow = '';
                document.body.classList.remove('modal-open');
            }

            // Dispatch event
            modal.dispatchEvent(new CustomEvent('modal:close', { detail: { modal } }));
        }, 200);
    },

    /**
     * Close all modals
     */
    closeAll() {
        [...this.openModals].forEach(modal => this.close(modal));
    },

    /**
     * Trap focus within modal
     * @param {KeyboardEvent} e - Keyboard event
     * @param {HTMLElement} modal - Modal element
     */
    trapFocus(e, modal) {
        if (e.key !== 'Tab') return;

        const firstFocusable = modal._firstFocusable;
        const lastFocusable = modal._lastFocusable;

        if (e.shiftKey && document.activeElement === firstFocusable) {
            e.preventDefault();
            lastFocusable?.focus();
        } else if (!e.shiftKey && document.activeElement === lastFocusable) {
            e.preventDefault();
            firstFocusable?.focus();
        }
    },

    /**
     * Create a modal dynamically
     * @param {Object} options - Modal options
     * @returns {HTMLElement} Modal element
     */
    create(options = {}) {
        const {
            id = 'modal-' + Date.now(),
            title = '',
            content = '',
            size = 'md', // sm, md, lg, xl, full
            staticBackdrop = false,
            closable = true,
            footer = '',
        } = options;

        const sizes = {
            sm: 'max-w-sm',
            md: 'max-w-md',
            lg: 'max-w-lg',
            xl: 'max-w-xl',
            '2xl': 'max-w-2xl',
            '3xl': 'max-w-3xl',
            '4xl': 'max-w-4xl',
            full: 'max-w-full mx-4',
        };

        const modal = document.createElement('div');
        modal.id = id;
        modal.className = 'modal fixed inset-0 z-50 hidden overflow-y-auto';
        modal.dataset.size = size;
        if (staticBackdrop) modal.dataset.staticBackdrop = 'true';

        modal.innerHTML = `
            <div class="modal-backdrop fixed inset-0 bg-black/50 z-40 opacity-0 transition-opacity duration-200"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="modal-panel w-full ${sizes[size]} transform opacity-0 scale-95 transition-all duration-200 bg-white rounded-xl shadow-xl">
                    ${title || closable ? `
                        <div class="flex items-center justify-between p-4 border-b border-gray-200">
                            ${title ? `<h3 class="text-lg font-semibold text-gray-900">${this.escapeHtml(title)}</h3>` : ''}
                            ${closable ? `
                                <button type="button" class="modal-close-btn text-gray-400 hover:text-gray-600 p-1 rounded-lg hover:bg-gray-100" data-modal-close aria-label="Fermer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <use href="#heroicon-x-mark"></use>
                                    </svg>
                                </button>
                            ` : ''}
                        </div>
                    ` : ''}
                    <div class="modal-content p-4 ${title || closable ? 'pt-0' : ''}">
                        ${content}
                    </div>
                    ${footer ? `
                        <div class="modal-footer flex items-center justify-end gap-3 p-4 border-t border-gray-200 bg-gray-50 rounded-b-xl">
                            ${footer}
                        </div>
                    ` : ''}
                </div>
            </div>
        `;

        document.body.appendChild(modal);
        this.bindModalEvents(modal);

        return modal;
    },

    /**
     * Show alert modal
     * @param {Object} options - Alert options
     * @returns {Promise} Resolves when closed
     */
    alert(options = {}) {
        return new Promise((resolve) => {
            const {
                title = 'Information',
                message = '',
                type = 'info', // info, success, warning, error
                confirmText = 'OK',
                onConfirm,
            } = options;

            const icons = {
                info: 'information-circle',
                success: 'check-circle',
                warning: 'exclamation-triangle',
                error: 'x-circle',
            };

            const colors = {
                info: 'text-blue-600 bg-blue-50',
                success: 'text-green-600 bg-green-50',
                warning: 'text-yellow-600 bg-yellow-50',
                error: 'text-red-600 bg-red-50',
            };

            const modal = this.create({
                title,
                size: 'sm',
                content: `
                    <div class="flex items-start gap-3 p-2">
                        <div class="w-10 h-10 rounded-full ${colors[type]} flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <use href="#heroicon-${icons[type]}"></use>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-gray-900">${this.escapeHtml(message)}</p>
                        </div>
                    </div>
                `,
                footer: `
                    <button type="button" class="btn btn-primary" data-modal-close>${confirmText}</button>
                `,
            });

            const confirmBtn = modal.querySelector('[data-modal-close]');
            confirmBtn.addEventListener('click', () => {
                if (onConfirm) onConfirm();
                resolve(true);
            });

            modal.addEventListener('modal:close', () => {
                modal.remove();
                resolve(true);
            }, { once: true });

            this.open(modal);
        });
    },

    /**
     * Show confirm modal
     * @param {Object} options - Confirm options
     * @returns {Promise} Resolves with true/false
     */
    confirm(options = {}) {
        return new Promise((resolve) => {
            const {
                title = 'Confirmation',
                message = 'Êtes-vous sûr de vouloir continuer ?',
                type = 'warning',
                confirmText = 'Confirmer',
                cancelText = 'Annuler',
                confirmVariant = 'danger', // primary, danger, success
                onConfirm,
                onCancel,
            } = options;

            const icons = {
                info: 'information-circle',
                success: 'check-circle',
                warning: 'exclamation-triangle',
                error: 'x-circle',
                question: 'question-mark-circle',
            };

            const modal = this.create({
                title,
                size: 'sm',
                content: `
                    <div class="flex items-start gap-3 p-2">
                        <div class="w-10 h-10 rounded-full bg-${type === 'danger' ? 'red' : type === 'warning' ? 'yellow' : 'blue'}-50 flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-${type === 'danger' ? 'red' : type === 'warning' ? 'yellow' : 'blue'}-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <use href="#heroicon-${icons[type] || 'question-mark-circle'}"></use>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-gray-900">${this.escapeHtml(message)}</p>
                        </div>
                    </div>
                `,
                footer: `
                    <button type="button" class="btn btn-secondary" data-modal-cancel>${cancelText}</button>
                    <button type="button" class="btn btn-${confirmVariant}" data-modal-confirm>${confirmText}</button>
                `,
            });

            const confirmBtn = modal.querySelector('[data-modal-confirm]');
            const cancelBtn = modal.querySelector('[data-modal-cancel]');

            const handleConfirm = () => {
                if (onConfirm) onConfirm();
                cleanup();
                resolve(true);
            };

            const handleCancel = () => {
                if (onCancel) onCancel();
                cleanup();
                resolve(false);
            };

            const cleanup = () => {
                modal.removeEventListener('modal:close', handleClose);
            };

            const handleClose = () => {
                cleanup();
                resolve(false);
            };

            confirmBtn.addEventListener('click', handleConfirm);
            cancelBtn.addEventListener('click', handleCancel);
            modal.addEventListener('modal:close', handleClose);

            this.open(modal);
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
};

// Initialize on DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => Modal.init());
} else {
    Modal.init();
}

// Export for global access
window.Modal = Modal;

export default Modal;