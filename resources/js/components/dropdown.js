/**
 * Dropdown Component
 * Handles dropdown menus with keyboard navigation, positioning, and click outside
 */

const Dropdown = {
    /**
     * Open dropdowns registry
     */
    openDropdowns: [],

    /**
     * Initialize dropdown system
     */
    init() {
        this.bindGlobalEvents();
        this.bindExistingDropdowns();
    },

    /**
     * Bind global event listeners
     */
    bindGlobalEvents() {
        // Close on Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.openDropdowns.length > 0) {
                this.close(this.openDropdowns[this.openDropdowns.length - 1]);
            }
        });

        // Close on outside click
        document.addEventListener('click', (e) => {
            this.openDropdowns.forEach(dropdown => {
                if (!dropdown.contains(e.target)) {
                    this.close(dropdown);
                }
            });
        });

        // Close on scroll/resize
        window.addEventListener('scroll', () => this.closeAll(), true);
        window.addEventListener('resize', () => this.closeAll());
    },

    /**
     * Bind events for existing dropdowns in DOM
     */
    bindExistingDropdowns() {
        document.querySelectorAll('[data-dropdown-trigger]').forEach(trigger => {
            const target = trigger.dataset.dropdownTrigger;
            const dropdown = document.querySelector(target);
            if (dropdown) {
                this.bindDropdown(trigger, dropdown);
            }
        });
    },

    /**
     * Bind dropdown to trigger
     * @param {HTMLElement} trigger - Trigger element
     * @param {HTMLElement} dropdown - Dropdown element
     */
    bindDropdown(trigger, dropdown) {
        // Set up ARIA
        trigger.setAttribute('aria-haspopup', 'true');
        trigger.setAttribute('aria-expanded', 'false');
        dropdown.setAttribute('role', 'menu');
        dropdown.classList.add('dropdown-menu');

        // Trigger click
        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            this.toggle(dropdown, trigger);
        });

        // Keyboard on trigger
        trigger.addEventListener('keydown', (e) => {
            switch (e.key) {
                case 'ArrowDown':
                case 'ArrowUp':
                    e.preventDefault();
                    this.open(dropdown, trigger);
                    break;
                case 'Escape':
                    this.close(dropdown);
                    break;
            }
        });

        // Keyboard on dropdown
        dropdown.addEventListener('keydown', (e) => {
            this.handleKeydown(e, dropdown, trigger);
        });

        // Close buttons inside dropdown
        dropdown.querySelectorAll('[data-dropdown-close]').forEach(btn => {
            btn.addEventListener('click', () => this.close(dropdown));
        });
    },

    /**
     * Toggle dropdown
     * @param {HTMLElement} dropdown - Dropdown element
     * @param {HTMLElement} trigger - Trigger element
     */
    toggle(dropdown, trigger) {
        if (dropdown.classList.contains('hidden')) {
            this.open(dropdown, trigger);
        } else {
            this.close(dropdown);
        }
    },

    /**
     * Open dropdown
     * @param {HTMLElement} dropdown - Dropdown element
     * @param {HTMLElement} trigger - Trigger element
     */
    open(dropdown, trigger) {
        if (!dropdown || dropdown.classList.contains('hidden') === false) return;

        // Close other dropdowns
        this.closeAll();

        // Position dropdown
        this.position(dropdown, trigger);

        // Show dropdown
        dropdown.classList.remove('hidden');
        dropdown.classList.add('animate-fade-in');
        trigger.setAttribute('aria-expanded', 'true');

        // Focus first item
        const firstItem = dropdown.querySelector('[role="menuitem"]:not([disabled])');
        firstItem?.focus();

        // Register as open
        this.openDropdowns.push(dropdown);

        // Dispatch event
        dropdown.dispatchEvent(new CustomEvent('dropdown:open', { detail: { dropdown, trigger } }));
    },

    /**
     * Close dropdown
     * @param {HTMLElement} dropdown - Dropdown element
     */
    close(dropdown) {
        if (!dropdown || dropdown.classList.contains('hidden')) return;

        dropdown.classList.add('hidden');
        dropdown.classList.remove('animate-fade-in');

        const trigger = document.querySelector(`[data-dropdown-trigger="${this.getSelector(dropdown)}"]`);
        trigger?.setAttribute('aria-expanded', 'false');

        // Remove from open dropdowns
        const index = this.openDropdowns.indexOf(dropdown);
        if (index > -1) this.openDropdowns.splice(index, 1);

        // Dispatch event
        dropdown.dispatchEvent(new CustomEvent('dropdown:close', { detail: { dropdown } }));
    },

    /**
     * Close all dropdowns
     */
    closeAll() {
        [...this.openDropdowns].forEach(dropdown => this.close(dropdown));
    },

    /**
     * Position dropdown relative to trigger
     * @param {HTMLElement} dropdown - Dropdown element
     * @param {HTMLElement} trigger - Trigger element
     */
    position(dropdown, trigger) {
        const placement = dropdown.dataset.placement || 'bottom-start';
        const offset = parseInt(dropdown.dataset.offset) || 8;

        const triggerRect = trigger.getBoundingClientRect();
        const dropdownRect = dropdown.getBoundingClientRect();
        const viewportWidth = window.innerWidth;
        const viewportHeight = window.innerHeight;

        let top, left;

        // Parse placement
        const [vertical, horizontal] = placement.split('-');

        // Calculate vertical position
        if (vertical === 'top') {
            top = triggerRect.top - dropdownRect.height - offset;
        } else {
            top = triggerRect.bottom + offset;
        }

        // Calculate horizontal position
        if (horizontal === 'start' || !horizontal) {
            left = triggerRect.left;
        } else if (horizontal === 'center') {
            left = triggerRect.left + (triggerRect.width - dropdownRect.width) / 2;
        } else if (horizontal === 'end') {
            left = triggerRect.right - dropdownRect.width;
        }

        // Adjust for viewport boundaries
        if (left < 8) left = 8;
        if (left + dropdownRect.width > viewportWidth - 8) {
            left = viewportWidth - dropdownRect.width - 8;
        }
        if (top < 8) {
            top = triggerRect.bottom + offset;
            dropdown.dataset.actualPlacement = 'top-' + (horizontal || 'start');
        }
        if (top + dropdownRect.height > viewportHeight - 8) {
            top = triggerRect.top - dropdownRect.height - offset;
            dropdown.dataset.actualPlacement = 'bottom-' + (horizontal || 'start');
        }

        dropdown.style.top = top + window.scrollY + 'px';
        dropdown.style.left = left + window.scrollX + 'px';
    },

    /**
     * Handle keyboard navigation in dropdown
     * @param {KeyboardEvent} e - Keyboard event
     * @param {HTMLElement} dropdown - Dropdown element
     * @param {HTMLElement} trigger - Trigger element
     */
    handleKeydown(e, dropdown, trigger) {
        const items = Array.from(dropdown.querySelectorAll('[role="menuitem"]:not([disabled])'));
        const currentIndex = items.indexOf(document.activeElement);

        switch (e.key) {
            case 'ArrowDown':
                e.preventDefault();
                if (currentIndex < items.length - 1) {
                    items[currentIndex + 1]?.focus();
                } else {
                    items[0]?.focus();
                }
                break;
            case 'ArrowUp':
                e.preventDefault();
                if (currentIndex > 0) {
                    items[currentIndex - 1]?.focus();
                } else {
                    items[items.length - 1]?.focus();
                }
                break;
            case 'Home':
                e.preventDefault();
                items[0]?.focus();
                break;
            case 'End':
                e.preventDefault();
                items[items.length - 1]?.focus();
                break;
            case 'Enter':
            case ' ':
                if (document.activeElement.hasAttribute('role') &&
                    document.activeElement.getAttribute('role') === 'menuitem') {
                    e.preventDefault();
                    document.activeElement.click();
                }
                break;
            case 'Escape':
                e.preventDefault();
                this.close(dropdown);
                trigger?.focus();
                break;
            case 'Tab':
                // Close on tab out
                this.close(dropdown);
                break;
        }
    },

    /**
     * Get selector for dropdown
     * @param {HTMLElement} dropdown - Dropdown element
     * @returns {string}
     */
    getSelector(dropdown) {
        if (dropdown.id) return '#' + dropdown.id;
        // Generate a unique selector based on position
        const index = Array.from(document.querySelectorAll('.dropdown-menu')).indexOf(dropdown);
        return '.dropdown-menu:nth-of-type(' + (index + 1) + ')';
    },

    /**
     * Create dropdown dynamically
     * @param {Object} options - Dropdown options
     * @returns {Object} { trigger, dropdown }
     */
    create(options = {}) {
        const {
            trigger,
            items = [],
            placement = 'bottom-start',
            offset = 8,
            align = 'start',
        } = options;

        if (!trigger) return null;

        const dropdown = document.createElement('div');
        dropdown.className = 'dropdown-menu hidden fixed z-50 min-w-[160px] bg-white rounded-lg shadow-lg border border-gray-200 py-1 animate-fade-in';
        dropdown.setAttribute('role', 'menu');
        dropdown.dataset.placement = placement;
        dropdown.dataset.offset = offset;

        dropdown.innerHTML = items.map(item => {
            if (item.divider) {
                return '<hr class="dropdown-divider my-1 border-gray-200" role="separator">';
            }
            if (item.header) {
                return `<p class="dropdown-header px-3 py-2 text-xs font-semibold text-gray-500 uppercase tracking-wider">${this.escapeHtml(item.header)}</p>`;
            }
            return `
                <button type="button"
                        class="dropdown-item w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-50 focus:bg-gray-50 focus:outline-none flex items-center gap-2"
                        role="menuitem"
                        tabindex="-1"
                        ${item.disabled ? 'disabled aria-disabled="true"' : ''}
                        data-action="${item.action || ''}"
                        data-value="${item.value || ''}">
                    ${item.icon ? `<svg class="w-4 h-4 ${item.disabled ? 'text-gray-300' : 'text-gray-500'}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><use href="#heroicon-${item.icon}"></use></svg>` : ''}
                    <span>${this.escapeHtml(item.label)}</span>
                    ${item.shortcut ? `<kbd class="ml-auto text-xs text-gray-400">${this.escapeHtml(item.shortcut)}</kbd>` : ''}
                </button>
            `;
        }).join('');

        document.body.appendChild(dropdown);
        this.bindDropdown(trigger, dropdown);

        return { trigger, dropdown };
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
    document.addEventListener('DOMContentLoaded', () => Dropdown.init());
} else {
    Dropdown.init();
}

// Export for global access
window.Dropdown = Dropdown;

export default Dropdown;