/**
 * Form Component
 * Handles form validation, auto-save drafts, dynamic fields, and enhanced inputs
 */

const Form = {
    /**
     * Initialize all forms on page
     */
    init() {
        document.querySelectorAll('form[data-enhance]').forEach(form => {
            this.enhanceForm(form);
        });

        // Initialize specific input types
        this.initNumberInputs();
        this.initDateInputs();
        this.initSelect2();
        this.initAutocomplete();
        this.initFileUploads();
        this.initColorPickers();
    },

    /**
     * Enhance form with validation, auto-save, etc.
     * @param {HTMLFormElement} form - Form element
     */
    enhanceForm(form) {
        // Validation
        if (form.dataset.validate !== 'false') {
            this.initValidation(form);
        }

        // Auto-save draft
        if (form.dataset.autosave) {
            this.initAutoSave(form);
        }

        // Submit handling
        form.addEventListener('submit', (e) => this.handleSubmit(e, form));

        // Reset handling
        form.addEventListener('reset', () => this.handleReset(form));

        // Dirty tracking
        this.trackDirty(form);
    },

    /**
     * Initialize form validation
     * @param {HTMLFormElement} form - Form element
     */
    initValidation(form) {
        const fields = form.querySelectorAll('input, select, textarea');

        fields.forEach(field => {
            // Real-time validation on blur
            field.addEventListener('blur', () => this.validateField(field));

            // Clear error on input
            field.addEventListener('input', () => {
                if (field.classList.contains('is-invalid')) {
                    this.validateField(field);
                }
            });
        });

        // Form submit validation
        form.addEventListener('submit', (e) => {
            if (!this.validateForm(form)) {
                e.preventDefault();
                // Focus first invalid field
                const firstInvalid = form.querySelector('.is-invalid');
                firstInvalid?.focus();
            }
        });
    },

    /**
     * Validate a single field
     * @param {HTMLElement} field - Field element
     * @returns {boolean}
     */
    validateField(field) {
        const rules = field.getAttribute('data-rules') || field.dataset.rules;
        if (!rules) return true;

        const value = field.value;
        const ruleList = rules.split('|');
        let isValid = true;
        let errorMessage = '';

        for (const rule of ruleList) {
            const [ruleName, ruleValue] = rule.split(':');

            switch (ruleName) {
                case 'required':
                    if (!value || (field.type === 'checkbox' && !field.checked)) {
                        isValid = false;
                        errorMessage = field.dataset.requiredMessage || 'Ce champ est requis';
                    }
                    break;

                case 'min':
                    if (value && value.length < parseInt(ruleValue)) {
                        isValid = false;
                        errorMessage = `Minimum ${ruleValue} caractères`;
                    }
                    break;

                case 'max':
                    if (value && value.length > parseInt(ruleValue)) {
                        isValid = false;
                        errorMessage = `Maximum ${ruleValue} caractères`;
                    }
                    break;

                case 'email':
                    if (value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
                        isValid = false;
                        errorMessage = 'Format d\'email invalide';
                    }
                    break;

                case 'numeric':
                    if (value && isNaN(value)) {
                        isValid = false;
                        errorMessage = 'Doit être un nombre';
                    }
                    break;

                case 'integer':
                    if (value && !/^\d+$/.test(value)) {
                        isValid = false;
                        errorMessage = 'Doit être un entier';
                    }
                    break;

                case 'decimal':
                    if (value && !/^\d+(\.\d+)?$/.test(value)) {
                        isValid = false;
                        errorMessage = 'Doit être un nombre décimal';
                    }
                    break;

                case 'phone':
                    if (value && !/^[\d\s\-\+\(\)]{10,}$/.test(value)) {
                        isValid = false;
                        errorMessage = 'Format de téléphone invalide';
                    }
                    break;

                case 'url':
                    if (value && !/^https?:\/\/.+/.test(value)) {
                        isValid = false;
                        errorMessage = 'URL invalide';
                    }
                    break;

                case 'date':
                    if (value && isNaN(Date.parse(value))) {
                        isValid = false;
                        errorMessage = 'Date invalide';
                    }
                    break;

                case 'min_value':
                    if (value && parseFloat(value) < parseFloat(ruleValue)) {
                        isValid = false;
                        errorMessage = `Minimum ${ruleValue}`;
                    }
                    break;

                case 'max_value':
                    if (value && parseFloat(value) > parseFloat(ruleValue)) {
                        isValid = false;
                        errorMessage = `Maximum ${ruleValue}`;
                    }
                    break;

                case 'regex':
                    if (value && !new RegExp(ruleValue).test(value)) {
                        isValid = false;
                        errorMessage = field.dataset.regexMessage || 'Format invalide';
                    }
                    break;

                case 'unique':
                    // Would require AJAX check
                    break;

                case 'confirmed':
                    const confirmField = form.querySelector(`[name="${ruleValue}"]`);
                    if (confirmField && value !== confirmField.value) {
                        isValid = false;
                        errorMessage = 'Les valeurs ne correspondent pas';
                    }
                    break;
            }

            if (!isValid) break;
        }

        this.setFieldState(field, isValid, errorMessage);
        return isValid;
    },

    /**
     * Validate entire form
     * @param {HTMLFormElement} form - Form element
     * @returns {boolean}
     */
    validateForm(form) {
        let isValid = true;
        const fields = form.querySelectorAll('input, select, textarea');

        fields.forEach(field => {
            if (!this.validateField(field)) {
                isValid = false;
            }
        });

        return isValid;
    },

    /**
     * Set field validation state
     * @param {HTMLElement} field - Field element
     * @param {boolean} isValid - Whether valid
     * @param {string} message - Error message
     */
    setFieldState(field, isValid, message) {
        const formGroup = field.closest('.form-group') || field.parentElement;
        if (!formGroup) return;

        const errorEl = formGroup.querySelector('.form-error');

        if (isValid) {
            field.classList.remove('is-invalid');
            field.classList.add('is-valid');
            if (errorEl) errorEl.remove();
        } else {
            field.classList.remove('is-valid');
            field.classList.add('is-invalid');
            if (errorEl) {
                errorEl.textContent = message;
            } else {
                const error = document.createElement('p');
                error.className = 'form-error text-sm text-red-600 mt-1';
                error.textContent = message;
                formGroup.appendChild(error);
            }
        }
    },

    /**
     * Initialize auto-save draft
     * @param {HTMLFormElement} form - Form element
     */
    initAutoSave(form) {
        const draftKey = form.dataset.autosave;
        const interval = parseInt(form.dataset.autosaveInterval) || 30000; // 30s default

        // Load draft on init
        this.loadDraft(form, draftKey);

        // Save on input change (debounced)
        let saveTimer;
        form.addEventListener('input', () => {
            clearTimeout(saveTimer);
            saveTimer = setTimeout(() => {
                this.saveDraft(form, draftKey);
            }, 1000);
        });

        // Save on interval
        setInterval(() => this.saveDraft(form, draftKey), interval);

        // Clear draft on successful submit
        form.addEventListener('submit', () => {
            if (form.dataset.clearDraftOnSubmit !== 'false') {
                this.clearDraft(draftKey);
            }
        });
    },

    /**
     * Save form draft
     * @param {HTMLFormElement} form - Form element
     * @param {string} key - Draft key
     */
    saveDraft(form, key) {
        const data = new FormData(form);
        const draft = {};

        for (const [name, value] of data.entries()) {
            if (draft[name]) {
                if (!Array.isArray(draft[name])) {
                    draft[name] = [draft[name]];
                }
                draft[name].push(value);
            } else {
                draft[name] = value;
            }
        }

        import('../utils/storage.js').then(({ draftStore }) => {
            draftStore.save(key, draft);
        });
    },

    /**
     * Load form draft
     * @param {HTMLFormElement} form - Form element
     * @param {string} key - Draft key
     */
    loadDraft(form, key) {
        import('../utils/storage.js').then(({ draftStore }) => {
            const draft = draftStore.get(key);
            if (!draft) return;

            Object.entries(draft).forEach(([name, value]) => {
                const field = form.querySelector(`[name="${name}"]`);
                if (!field) return;

                if (field.type === 'checkbox' || field.type === 'radio') {
                    const values = Array.isArray(value) ? value : [value];
                    form.querySelectorAll(`[name="${name}"]`).forEach(f => {
                        f.checked = values.includes(f.value);
                    });
                } else if (field.tagName === 'SELECT' && field.multiple) {
                    const values = Array.isArray(value) ? value : [value];
                    Array.from(field.options).forEach(opt => {
                        opt.selected = values.includes(opt.value);
                    });
                } else {
                    field.value = value;
                }
            });

            // Trigger change events
            form.querySelectorAll('input, select, textarea').forEach(field => {
                field.dispatchEvent(new Event('change', { bubbles: true }));
            });
        });
    },

    /**
     * Clear form draft
     * @param {string} key - Draft key
     */
    clearDraft(key) {
        import('../utils/storage.js').then(({ draftStore }) => {
            draftStore.clear(key);
        });
    },

    /**
     * Handle form submit
     * @param {SubmitEvent} e - Submit event
     * @param {HTMLFormElement} form - Form element
     */
    handleSubmit(e, form) {
        // Add loading state to submit button
        const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.dataset.originalText = submitBtn.textContent;
            submitBtn.innerHTML = `
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Enregistrement...
            `;
        }
    },

    /**
     * Handle form reset
     * @param {HTMLFormElement} form - Form element
     */
    handleReset(form) {
        // Clear validation states
        form.querySelectorAll('.is-valid, .is-invalid').forEach(field => {
            field.classList.remove('is-valid', 'is-invalid');
        });
        form.querySelectorAll('.form-error').forEach(el => el.remove());

        // Clear draft
        if (form.dataset.autosave) {
            this.clearDraft(form.dataset.autosave);
        }
    },

    /**
     * Track dirty state
     * @param {HTMLFormElement} form - Form element
     */
    trackDirty(form) {
        const initialData = new FormData(form);

        form.dataset.pristine = 'true';

        form.addEventListener('change', () => {
            form.dataset.pristine = 'false';
        });

        // Warn on beforeunload if dirty
        window.addEventListener('beforeunload', (e) => {
            if (form.dataset.pristine === 'false' && form.dataset.warnOnLeave !== 'false') {
                e.preventDefault();
                e.returnValue = '';
            }
        });
    },

    /**
     * Initialize number inputs with stepper
     */
    initNumberInputs() {
        document.querySelectorAll('input[type="number"][data-stepper]').forEach(input => {
            const wrapper = document.createElement('div');
            wrapper.className = 'relative flex';
            input.parentNode.insertBefore(wrapper, input);
            wrapper.appendChild(input);

            input.classList.add('pr-10');

            const step = input.step || '1';
            const min = input.min !== undefined ? input.min : null;
            const max = input.max !== undefined ? input.max : null;

            const decrement = document.createElement('button');
            decrement.type = 'button';
            decrement.className = 'absolute right-0 top-1/2 -translate-y-1/2 h-6 w-6 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-r-lg';
            decrement.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>';
            decrement.addEventListener('click', () => {
                const val = parseFloat(input.value) || 0;
                const newVal = val - parseFloat(step);
                if (min === null || newVal >= min) {
                    input.value = newVal;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });

            const increment = document.createElement('button');
            increment.type = 'button';
            increment.className = 'absolute right-0 bottom-1/2 translate-y-1/2 h-6 w-6 flex items-center justify-center text-gray-500 hover:text-gray-700 hover:bg-gray-100 rounded-r-lg border-t border-gray-200';
            increment.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>';
            increment.addEventListener('click', () => {
                const val = parseFloat(input.value) || 0;
                const newVal = val + parseFloat(step);
                if (max === null || newVal <= max) {
                    input.value = newVal;
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                }
            });

            wrapper.appendChild(decrement);
            wrapper.appendChild(increment);
        });
    },

    /**
     * Initialize date inputs
     */
    initDateInputs() {
        // Flatpickr-like initialization would go here
        // For now, just ensure proper formatting
        document.querySelectorAll('input[type="date"]').forEach(input => {
            // Set max to today if not specified
            if (!input.max && input.dataset.maxToday === 'true') {
                input.max = new Date().toISOString().split('T')[0];
            }
        });
    },

    /**
     * Initialize select2-like selects
     */
    initSelect2() {
        document.querySelectorAll('select[data-searchable]').forEach(select => {
            // Simple searchable select implementation
            this.makeSearchable(select);
        });
    },

    /**
     * Make select searchable
     * @param {HTMLSelectElement} select - Select element
     */
    makeSearchable(select) {
        // This would be a full select2 replacement
        // For now, just mark as enhanced
        select.classList.add('select-searchable');
    },

    /**
     * Initialize autocomplete inputs
     */
    initAutocomplete() {
        document.querySelectorAll('input[data-autocomplete]').forEach(input => {
            this.setupAutocomplete(input);
        });
    },

    /**
     * Setup autocomplete for input
     * @param {HTMLInputElement} input - Input element
     */
    setupAutocomplete(input) {
        const url = input.dataset.autocomplete;
        const minChars = parseInt(input.dataset.minChars) || 2;
        let debounceTimer;
        let dropdown;

        input.setAttribute('autocomplete', 'off');
        input.setAttribute('aria-autocomplete', 'list');
        input.setAttribute('aria-controls', 'autocomplete-' + Math.random().toString(36).substr(2, 9));

        dropdown = document.createElement('div');
        dropdown.id = input.getAttribute('aria-controls');
        dropdown.className = 'autocomplete-dropdown hidden absolute z-50 w-full bg-white rounded-lg shadow-lg border border-gray-200 mt-1 max-h-60 overflow-auto';
        input.parentNode.style.position = 'relative';
        input.parentNode.appendChild(dropdown);

        input.addEventListener('input', () => {
            clearTimeout(debounceTimer);
            const query = input.value.trim();

            if (query.length < minChars) {
                dropdown.classList.add('hidden');
                return;
            }

            debounceTimer = setTimeout(async () => {
                try {
                    const response = await fetch(`${url}?q=${encodeURIComponent(query)}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                        },
                    });

                    if (response.ok) {
                        const data = await response.json();
                        this.renderAutocomplete(dropdown, data, input);
                    }
                } catch (error) {
                    console.error('Autocomplete error:', error);
                }
            }, 300);
        });

        input.addEventListener('focus', () => {
            if (input.value.trim().length >= minChars) {
                dropdown.classList.remove('hidden');
            }
        });

        document.addEventListener('click', (e) => {
            if (!input.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
            }
        });

        input.addEventListener('keydown', (e) => {
            const items = dropdown.querySelectorAll('[role="option"]');
            const currentIndex = Array.from(items).findIndex(item => item === document.activeElement);

            switch (e.key) {
                case 'ArrowDown':
                    e.preventDefault();
                    if (currentIndex < items.length - 1) {
                        items[currentIndex + 1]?.focus();
                    }
                    break;
                case 'ArrowUp':
                    e.preventDefault();
                    if (currentIndex > 0) {
                        items[currentIndex - 1]?.focus();
                    }
                    break;
                case 'Enter':
                    if (document.activeElement.hasAttribute('role')) {
                        e.preventDefault();
                        document.activeElement.click();
                    }
                    break;
                case 'Escape':
                    dropdown.classList.add('hidden');
                    break;
            }
        });
    },

    /**
     * Render autocomplete results
     * @param {HTMLElement} dropdown - Dropdown element
     * @param {Array} results - Results array
     * @param {HTMLInputElement} input - Input element
     */
    renderAutocomplete(dropdown, results, input) {
        if (!results.length) {
            dropdown.classList.add('hidden');
            return;
        }

        dropdown.innerHTML = results.map(item => `
            <button type="button"
                    class="autocomplete-item w-full text-left px-3 py-2 hover:bg-gray-50 focus:bg-gray-50 focus:outline-none"
                    role="option"
                    tabindex="-1"
                    data-value="${this.escapeHtml(item.value)}"
                    data-label="${this.escapeHtml(item.label)}">
                ${item.icon ? `<svg class="w-4 h-4 inline mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><use href="#heroicon-${item.icon}"></use></svg>` : ''}
                <span>${this.escapeHtml(item.label)}</span>
                ${item.subtitle ? `<span class="ml-2 text-xs text-gray-500">${this.escapeHtml(item.subtitle)}</span>` : ''}
            </button>
        `).join('');

        dropdown.querySelectorAll('.autocomplete-item').forEach(item => {
            item.addEventListener('click', () => {
                input.value = item.dataset.label;
                input.dataset.value = item.dataset.value;
                input.dispatchEvent(new Event('change', { bubbles: true }));
                dropdown.classList.add('hidden');
            });
        });

        dropdown.classList.remove('hidden');
    },

    /**
     * Initialize file uploads
     */
    initFileUploads() {
        document.querySelectorAll('input[type="file"][data-preview]').forEach(input => {
            this.setupFilePreview(input);
        });

        document.querySelectorAll('.file-drop-zone').forEach(zone => {
            this.setupDropZone(zone);
        });
    },

    /**
     * Setup file preview
     * @param {HTMLInputElement} input - File input
     */
    setupFilePreview(input) {
        const previewContainer = document.querySelector(input.dataset.preview);
        if (!previewContainer) return;

        input.addEventListener('change', () => {
            previewContainer.innerHTML = '';

            Array.from(input.files).forEach(file => {
                if (!file.type.startsWith('image/')) return;

                const reader = new FileReader();
                reader.onload = (e) => {
                    const preview = document.createElement('div');
                    preview.className = 'relative w-20 h-20 rounded-lg overflow-hidden border border-gray-200';
                    preview.innerHTML = `
                        <img src="${e.target.result}" class="w-full h-full object-cover">
                        <button type="button" class="absolute top-1 right-1 w-5 h-5 bg-red-500 text-white rounded-full flex items-center justify-center text-xs" data-remove-file="${file.name}">
                            ×
                        </button>
                    `;
                    previewContainer.appendChild(preview);
                };
                reader.readAsDataURL(file);
            });
        });

        // Handle remove buttons
        previewContainer.addEventListener('click', (e) => {
            const btn = e.target.closest('[data-remove-file]');
            if (btn) {
                // Note: Can't actually remove from FileList, would need to use DataTransfer
                console.warn('File removal requires DataTransfer API implementation');
            }
        });
    },

    /**
     * Setup drop zone
     * @param {HTMLElement} zone - Drop zone element
     */
    setupDropZone(zone) {
        const input = zone.querySelector('input[type="file"]');
        if (!input) return;

        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(event => {
            zone.addEventListener(event, (e) => {
                e.preventDefault();
                e.stopPropagation();
            });
        });

        ['dragenter', 'dragover'].forEach(event => {
            zone.addEventListener(event, () => zone.classList.add('drag-over'));
        });

        ['dragleave', 'drop'].forEach(event => {
            zone.addEventListener(event, () => zone.classList.remove('drag-over'));
        });

        zone.addEventListener('drop', (e) => {
            input.files = e.dataTransfer.files;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });

        zone.addEventListener('click', () => input.click());
    },

    /**
     * Initialize color pickers
     */
    initColorPickers() {
        document.querySelectorAll('input[type="color"]').forEach(input => {
            input.style.width = '50px';
            input.style.height = '36px';
            input.style.padding = '2px';
            input.style.borderRadius = '0.375rem';
            input.style.border = '1px solid #d1d5db';
            input.style.cursor = 'pointer';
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
     * Get form data as object
     * @param {HTMLFormElement} form - Form element
     * @returns {Object}
     */
    getFormData(form) {
        const data = new FormData(form);
        const result = {};

        for (const [name, value] of data.entries()) {
            if (result[name]) {
                if (!Array.isArray(result[name])) {
                    result[name] = [result[name]];
                }
                result[name].push(value);
            } else {
                result[name] = value;
            }
        }

        return result;
    },

    /**
     * Set form data from object
     * @param {HTMLFormElement} form - Form element
     * @param {Object} data - Data object
     */
    setFormData(form, data) {
        Object.entries(data).forEach(([name, value]) => {
            const field = form.querySelector(`[name="${name}"]`);
            if (!field) return;

            if (field.type === 'checkbox' || field.type === 'radio') {
                const values = Array.isArray(value) ? value : [value];
                form.querySelectorAll(`[name="${name}"]`).forEach(f => {
                    f.checked = values.includes(f.value);
                });
            } else if (field.tagName === 'SELECT' && field.multiple) {
                const values = Array.isArray(value) ? value : [value];
                Array.from(field.options).forEach(opt => {
                    opt.selected = values.includes(opt.value);
                });
            } else {
                field.value = value;
            }
        });

        // Trigger changes
        form.querySelectorAll('input, select, textarea').forEach(field => {
            field.dispatchEvent(new Event('change', { bubbles: true }));
        });
    },

    /**
     * Reset form to pristine state
     * @param {HTMLFormElement} form - Form element
     */
    resetForm(form) {
        form.reset();
        form.dataset.pristine = 'true';

        form.querySelectorAll('.is-valid, .is-invalid').forEach(field => {
            field.classList.remove('is-valid', 'is-invalid');
        });
        form.querySelectorAll('.form-error').forEach(el => el.remove());
    },
};

// Initialize on DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => Form.init());
} else {
    Form.init();
}

// Export for global access
window.Form = Form;

export default Form;