/**
 * Toast Component
 * Non-blocking notifications with multiple types, positions, and actions
 */

const Toast = {
    /**
     * Toast container element
     */
    container: null,

    /**
     * Default configuration
     */
    defaults: {
        position: 'top-right',
        duration: 5000,
        closeable: true,
        pauseOnHover: true,
        newestOnTop: true,
        maxToasts: 5,
        showProgress: true,
        icons: true,
        rtl: false,
    },

    /**
     * Toast type configurations
     */
    types: {
        success: {
            icon: 'check-circle',
            bgColor: 'bg-green-50',
            borderColor: 'border-green-200',
            textColor: 'text-green-800',
            iconColor: 'text-green-500',
        },
        error: {
            icon: 'x-circle',
            bgColor: 'bg-red-50',
            borderColor: 'border-red-200',
            textColor: 'text-red-800',
            iconColor: 'text-red-500',
        },
        warning: {
            icon: 'exclamation-triangle',
            bgColor: 'bg-yellow-50',
            borderColor: 'border-yellow-200',
            textColor: 'text-yellow-800',
            iconColor: 'text-yellow-500',
        },
        info: {
            icon: 'information-circle',
            bgColor: 'bg-blue-50',
            borderColor: 'border-blue-200',
            textColor: 'text-blue-800',
            iconColor: 'text-blue-500',
        },
    },

    /**
     * Initialize toast system
     */
    init() {
        this.createContainer();
        this.bindGlobalEvents();
    },

    /**
     * Create toast container
     */
    createContainer() {
        // Check if container already exists
        const existing = document.getElementById('toast-container');
        if (existing) {
            this.container = existing;
            return;
        }

        this.container = document.createElement('div');
        this.container.id = 'toast-container';
        this.container.className = 'fixed z-[9999] flex flex-col gap-2 pointer-events-none';
        this.container.setAttribute('role', 'region');
        this.container.setAttribute('aria-label', 'Notifications');
        this.container.setAttribute('aria-live', 'polite');
        this.container.setAttribute('aria-atomic', 'true');

        // Set position
        this.updatePosition(this.defaults.position);

        document.body.appendChild(this.container);
    },

    /**
     * Update container position
     * @param {string} position - Position string
     */
    updatePosition(position) {
        const positions = {
            'top-right': 'top-4 right-4',
            'top-left': 'top-4 left-4',
            'top-center': 'top-4 left-1/2 -translate-x-1/2',
            'bottom-right': 'bottom-4 right-4',
            'bottom-left': 'bottom-4 left-4',
            'bottom-center': 'bottom-4 left-1/2 -translate-x-1/2',
        };

        this.container.className = `fixed z-[9999] flex flex-col gap-2 pointer-events-none ${positions[position] || positions['top-right']}`;
        this.defaults.position = position;
    },

    /**
     * Bind global events
     */
    bindGlobalEvents() {
        // Listen for custom toast events
        document.addEventListener('toast:show', (e) => {
            this.show(e.detail.message, e.detail.type, e.detail.options);
        });

        document.addEventListener('toast:clear', () => {
            this.clearAll();
        });
    },

    /**
     * Show a toast notification
     * @param {string} message - Toast message
     * @param {string} type - Toast type (success, error, warning, info)
     * @param {Object} options - Additional options
     * @returns {HTMLElement} Toast element
     */
    show(message, type = 'info', options = {}) {
        const config = { ...this.defaults, ...options };
        const typeConfig = this.types[type] || this.types.info;

        // Check max toasts
        if (this.container.children.length >= config.maxToasts) {
            if (config.newestOnTop) {
                this.container.lastChild?.remove();
            } else {
                this.container.firstChild?.remove();
            }
        }

        const toast = this.createToast(message, type, typeConfig, config);

        if (config.newestOnTop) {
            this.container.insertBefore(toast, this.container.firstChild);
        } else {
            this.container.appendChild(toast);
        }

        // Animate in
        requestAnimationFrame(() => {
            toast.classList.remove('translate-x-full', 'opacity-0');
            toast.classList.add('translate-x-0', 'opacity-100');
        });

        // Auto-dismiss
        if (config.duration > 0) {
            this.startProgress(toast, config.duration);
            toast.dismissTimer = setTimeout(() => this.dismiss(toast), config.duration);
        }

        // Pause on hover
        if (config.pauseOnHover) {
            toast.addEventListener('mouseenter', () => this.pauseProgress(toast));
            toast.addEventListener('mouseleave', () => this.resumeProgress(toast));
        }

        // Emit event
        toast.dispatchEvent(new CustomEvent('toast:shown', { detail: { toast, message, type } }));

        return toast;
    },

    /**
     * Create toast element
     * @param {string} message - Message
     * @param {string} type - Type
     * @param {Object} typeConfig - Type configuration
     * @param {Object} config - Toast configuration
     * @returns {HTMLElement} Toast element
     */
    createToast(message, type, typeConfig, config) {
        const toast = document.createElement('div');
        toast.className = `
            toast-item pointer-events-auto flex items-start gap-3 p-4 rounded-lg shadow-lg border min-w-[300px] max-w-md
            ${typeConfig.bgColor} ${typeConfig.borderColor} ${typeConfig.textColor}
            transform transition-all duration-300 ease-out
            ${config.newestOnTop ? 'translate-x-full opacity-0' : 'translate-x-full opacity-0'}
        `;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('data-type', type);

        const icons = {
            success: `<svg class="w-5 h-5 flex-shrink-0 mt-0.5 ${typeConfig.iconColor}" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>`,
            error: `<svg class="w-5 h-5 flex-shrink-0 mt-0.5 ${typeConfig.iconColor}" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/></svg>`,
            warning: `<svg class="w-5 h-5 flex-shrink-0 mt-0.5 ${typeConfig.iconColor}" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>`,
            info: `<svg class="w-5 h-5 flex-shrink-0 mt-0.5 ${typeConfig.iconColor}" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>`,
        };

        let html = '';

        if (config.icons) {
            html += `<div class="toast-icon flex-shrink-0">${icons[type] || icons.info}</div>`;
        }

        html += `
            <div class="toast-content flex-1 min-w-0">
                ${config.title ? `<div class="toast-title font-medium mb-1">${this.escapeHtml(config.title)}</div>` : ''}
                <div class="toast-message text-sm">${this.escapeHtml(message)}</div>
            </div>
        `;

        if (config.closeable) {
            html += `
                <button type="button" class="toast-close flex-shrink-0 p-1 rounded hover:bg-black/10 transition-colors" aria-label="Fermer">
                    <svg class="w-4 h-4 ${typeConfig.textColor}" fill="currentColor" viewBox="0 0 20 20"><path d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"/></svg>
                </button>
            `;
        }

        if (config.showProgress && config.duration > 0) {
            html += `
                <div class="toast-progress absolute bottom-0 left-0 right-0 h-1 bg-black/10 rounded-b-lg">
                    <div class="toast-progress-bar h-full bg-current rounded-b-lg transition-transform duration-linear origin-left" style="transform: scaleX(1);"></div>
                </div>
            `;
        }

        if (config.action) {
            html += `
                <div class="toast-action mt-2 pt-2 border-t border-current/20">
                    <button type="button" class="toast-action-btn text-sm font-medium underline hover:no-underline">${this.escapeHtml(config.action.label)}</button>
                </div>
            `;
        }

        toast.innerHTML = html;

        // Bind events
        this.bindToastEvents(toast, config);

        return toast;
    },

    /**
     * Bind toast events
     * @param {HTMLElement} toast - Toast element
     * @param {Object} config - Configuration
     */
    bindToastEvents(toast, config) {
        // Close button
        const closeBtn = toast.querySelector('.toast-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', () => this.dismiss(toast));
        }

        // Action button
        const actionBtn = toast.querySelector('.toast-action-btn');
        if (actionBtn && config.action) {
            actionBtn.addEventListener('click', () => {
                config.action.handler?.(toast);
                if (config.action.dismiss !== false) {
                    this.dismiss(toast);
                }
            });
        }

        // Keyboard dismiss
        toast.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.dismiss(toast);
            }
        });
    },

    /**
     * Dismiss a toast
     * @param {HTMLElement} toast - Toast element
     */
    dismiss(toast) {
        if (toast.classList.contains('toast-dismissing')) return;

        toast.classList.add('toast-dismissing');

        // Clear timers
        if (toast.dismissTimer) {
            clearTimeout(toast.dismissTimer);
        }
        if (toast.progressTimer) {
            clearTimeout(toast.progressTimer);
        }

        // Animate out
        toast.style.transform = 'translateX(100%)';
        toast.style.opacity = '0';

        // Remove after animation
        setTimeout(() => {
            toast.remove();
            this.checkEmpty();
        }, 300);

        toast.dispatchEvent(new CustomEvent('toast:dismissed', { detail: { toast } }));
    },

    /**
     * Dismiss all toasts
     */
    clearAll() {
        Array.from(this.container.children).forEach(toast => this.dismiss(toast));
    },

    /**
     * Check if container is empty and hide if so
     */
    checkEmpty() {
        if (this.container.children.length === 0) {
            // Container stays, just empty
        }
    },

    /**
     * Start progress bar animation
     * @param {HTMLElement} toast - Toast element
     * @param {number} duration - Duration in ms
     */
    startProgress(toast, duration) {
        const progressBar = toast.querySelector('.toast-progress-bar');
        if (!progressBar) return;

        progressBar.style.transitionDuration = `${duration}ms`;
        progressBar.style.transform = 'scaleX(0)';

        toast.progressTimer = setTimeout(() => {
            progressBar.style.transform = 'scaleX(0)';
        }, 10);
    },

    /**
     * Pause progress bar
     * @param {HTMLElement} toast - Toast element
     */
    pauseProgress(toast) {
        const progressBar = toast.querySelector('.toast-progress-bar');
        if (!progressBar) return;

        const computedStyle = window.getComputedStyle(progressBar);
        const transform = computedStyle.transform;
        progressBar.style.transitionDuration = '0ms';
        progressBar.style.transform = transform;

        if (toast.dismissTimer) {
            clearTimeout(toast.dismissTimer);
            toast.dismissTimer = null;
        }
    },

    /**
     * Resume progress bar
     * @param {HTMLElement} toast - Toast element
     */
    resumeProgress(toast) {
        const progressBar = toast.querySelector('.toast-progress-bar');
        if (!progressBar) return;

        const currentTransform = progressBar.style.transform || 'scaleX(1)';
        const scale = parseFloat(currentTransform.match(/scaleX\(([^)]+)\)/)?.[1] || '1');

        if (scale <= 0) return;

        const remainingDuration = this.defaults.duration * scale;
        progressBar.style.transitionDuration = `${remainingDuration}ms`;
        progressBar.style.transform = 'scaleX(0)';

        toast.dismissTimer = setTimeout(() => this.dismiss(toast), remainingDuration);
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
    success(message, options = {}) {
        return this.show(message, 'success', options);
    },

    error(message, options = {}) {
        return this.show(message, 'error', { duration: 8000, ...options });
    },

    warning(message, options = {}) {
        return this.show(message, 'warning', options);
    },

    info(message, options = {}) {
        return this.show(message, 'info', options);
    },

    /**
     * Show a promise-based toast (loading -> success/error)
     * @param {Promise} promise - Promise to track
     * @param {Object} messages - Messages for each state
     * @param {Object} options - Options
     * @returns {Promise} Original promise
     */
    promise(promise, messages, options = {}) {
        const loadingToast = this.show(messages.loading || 'Chargement...', 'info', {
            duration: 0,
            closeable: false,
            showProgress: false,
            ...options,
        });

        loadingToast.classList.add('toast-loading');

        return promise
            .then((result) => {
                this.dismiss(loadingToast);
                this.success(messages.success || 'Opération réussie', options);
                return result;
            })
            .catch((error) => {
                this.dismiss(loadingToast);
                this.error(messages.error || 'Une erreur est survenue', options);
                throw error;
            });
    },
};

// Initialize on DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => Toast.init());
} else {
    Toast.init();
}

// Export for global access
window.Toast = Toast;

export default Toast;