/**
 * Ventes Create Page Module
 * Handles sales invoice creation functionality
 */

const VentesCreate = {
    /**
     * Initialize create page
     */
    init() {
        this.initLineItems();
        this.initPaymentMethods();
        this.initTotalsCalculation();
        this.initFormValidation();
        this.initKeyboardShortcuts();
        this.initAddLineButton();
        this.initClientSearch();
        this.initQuickPayments();
        this.initBrouillonSave();
    },

    /**
     * Initialize line items management
     */
    initLineItems() {
        const form = document.getElementById('vente-form');
        if (!form) return;

        const container = form.querySelector('[data-lines-container]');
        const addBtn = form.querySelector('[data-add-line]');
        const template = form.querySelector('[data-line-template]');

        if (!container || !addBtn || !template) return;

        // Render existing lines (none for create)
        this.renderLines(container, template);

        // Add line button
        addBtn.addEventListener('click', () => {
            this.addLine(container, template);
        });

        // Event delegation for line actions
        container.addEventListener('click', (e) => {
            const line = e.target.closest('[data-line]');
            if (!line) return;

            if (e.target.closest('[data-remove-line]')) {
                this.removeLine(line);
            } else if (e.target.closest('[data-duplicate-line]')) {
                this.duplicateLine(line, container, template);
            }
        });

        // Quantity/price changes
        container.addEventListener('input', (e) => {
            const line = e.target.closest('[data-line]');
            if (!line) return;

            if (e.target.matches('[data-qty], [data-price], [data-discount]')) {
                this.calculateLineTotal(line);
                this.calculateTotals(form);
            }
        });

        // Product search
        container.addEventListener('input', debounce((e) => {
            if (!e.target.matches('[data-product-search]')) return;
            this.searchProducts(e.target);
        }, 300));
    },

    /**
     * Render line items
     * @param {HTMLElement} container - Container element
     * @param {HTMLTemplateElement} template - Template element
     */
    renderLines(container, template) {
        container.innerHTML = '';
        // No existing lines for create page
        if (this.lineItems.length === 0) {
            this.addLine(container, template);
        }
    },

    /**
     * Add a new line
     * @param {HTMLElement} container - Container element
     * @param {HTMLTemplateElement} template - Template element
     */
    addLine(container, template) {
        const clone = template.content.cloneNode(true);
        const line = clone.querySelector('[data-line]');

        line.dataset.index = Date.now();

        // Update input names with index
        const idx = line.dataset.index;
        line.querySelectorAll('input, select, textarea').forEach(input => {
            if (input.name) {
                input.name = input.name.replace('__INDEX__', idx);
            }
        });

        container.appendChild(clone);

        // Focus first input
        const firstInput = line.querySelector('input:not([type="hidden"])');
        firstInput?.focus();
    },

    /**
     * Remove line
     * @param {HTMLElement} line - Line element
     */
    removeLine(line) {
        const container = line.parentNode;
        const lines = container.querySelectorAll('[data-line]');

        if (lines.length <= 1) {
            line.querySelectorAll('input, select').forEach(input => {
                if (input.type !== 'hidden') input.value = '';
            });
            this.calculateLineTotal(line);
        } else {
            line.remove();
        }

        this.calculateTotals(line.closest('form'));
    },

    /**
     * Duplicate line
     * @param {HTMLElement} line - Line element
     * @param {HTMLElement} container - Container element
     * @param {HTMLTemplateElement} template - Template element
     */
    duplicateLine(line, container, template) {
        const data = {};
        line.querySelectorAll('input, select').forEach(input => {
            const match = input.name.match(/lines\[(\d+)\]\[(\w+)\]/);
            if (match) data[match[2]] = input.value;
        });
        this.addLine(container, template, data);
        this.calculateTotals(line.closest('form'));
    },

    /**
     * Calculate line total
     * @param {HTMLElement} line - Line element
     */
    calculateLineTotal(line) {
        const qty = parseFloat(line.querySelector('[data-qty]')?.value) || 0;
        const price = parseFloat(line.querySelector('[data-price]')?.value) || 0;
        const discount = parseFloat(line.querySelector('[data-discount]')?.value) || 0;

        const subtotal = qty * price;
        const discountAmount = subtotal * (discount / 100);
        const total = subtotal - discountAmount;

        const totalEl = line.querySelector('[data-line-total]');
        if (totalEl) {
            totalEl.textContent = Format.currency(total);
            totalEl.dataset.value = total;
        }

        const subtotalEl = line.querySelector('[data-line-subtotal]');
        if (subtotalEl) {
            subtotalEl.textContent = Format.currency(subtotal);
        }
    },

    /**
     * Calculate form totals
     * @param {HTMLFormElement} form - Form element
     */
    calculateTotals(form) {
        const lines = form.querySelectorAll('[data-line]');
        let subtotal = 0;
        let totalDiscount = 0;

        lines.forEach(line => {
            const qty = parseFloat(line.querySelector('[data-qty]')?.value) || 0;
            const price = parseFloat(line.querySelector('[data-price]')?.value) || 0;
            const discount = parseFloat(line.querySelector('[data-discount]')?.value) || 0;

            const lineSubtotal = qty * price;
            const lineDiscount = lineSubtotal * (discount / 100);

            subtotal += lineSubtotal;
            totalDiscount += lineDiscount;
        });

        const globalDiscount = parseFloat(form.querySelector('[data-global-discount]')?.value) || 0;
        const globalDiscountAmount = (subtotal - totalDiscount) * (globalDiscount / 100);

        const taxRate = parseFloat(form.querySelector('[data-tax-rate]')?.value) || 0;
        const taxableAmount = subtotal - totalDiscount - globalDiscountAmount;
        const taxAmount = taxableAmount * (taxRate / 100);
        const grandTotal = taxableAmount + taxAmount;

        // Update display
        const updateEl = (selector, value) => {
            const el = form.querySelector(selector);
            if (el) el.textContent = Format.currency(value);
        };

        updateEl('[data-subtotal]', subtotal);
        updateEl('[data-total-discount]', totalDiscount + globalDiscountAmount);
        updateEl('[data-tax-amount]', taxAmount);
        updateEl('[data-grand-total]', grandTotal);

        // Update hidden inputs
        const subtotalInput = form.querySelector('[name="subtotal"]');
        const totalDiscountInput = form.querySelector('[name="total_discount"]');
        const taxAmountInput = form.querySelector('[name="tax_amount"]');
        const grandTotalInput = form.querySelector('[name="grand_total"]');

        if (subtotalInput) subtotalInput.value = subtotal.toFixed(2);
        if (totalDiscountInput) totalDiscountInput.value = (totalDiscount + globalDiscountAmount).toFixed(2);
        if (taxAmountInput) taxAmountInput.value = taxAmount.toFixed(2);
        if (grandTotalInput) grandTotalInput.value = grandTotal.toFixed(2);
    },

    /**
     * Initialize payment methods
     */
    initPaymentMethods() {
        const form = document.getElementById('vente-form');
        if (!form) return;

        const container = form.querySelector('[data-payments-container]');
        const addBtn = form.querySelector('[data-add-payment]');
        const template = form.querySelector('[data-payment-template]');
        const grandTotal = parseFloat(form.querySelector('[name="grand_total"]')?.value) || 0;

        if (!container || !addBtn || !template) return;

        let paidTotal = 0;

        const updateRemaining = () => {
            const remaining = grandTotal - paidTotal;
            const remainingEl = form.querySelector('[data-remaining]');
            const remainingInput = form.querySelector('[name="remaining"]');
            if (remainingEl) remainingEl.textContent = Format.currency(remaining);
            if (remainingInput) remainingInput.value = remaining.toFixed(2);

            // Enable/disable validate button
            const validateBtn = form.querySelector('[data-validate-vente]');
            if (validateBtn) {
                validateBtn.disabled = remaining > 0.01;
            }
        };

        addBtn.addEventListener('click', () => {
            const clone = template.content.cloneNode(true);
            const payment = clone.querySelector('[data-payment]');
            payment.dataset.index = Date.now();

            // Update names
            payment.querySelectorAll('input, select').forEach(input => {
                if (input.name) {
                    input.name = input.name.replace('__INDEX__', payment.dataset.index);
                }
            });

            container.appendChild(clone);

            // Focus amount
            payment.querySelector('[data-amount]')?.focus();
        });

        container.addEventListener('input', (e) => {
            if (!e.target.matches('[data-amount]')) return;

            paidTotal = 0;
            container.querySelectorAll('[data-amount]').forEach(input => {
                paidTotal += parseFloat(input.value) || 0;
            });

            updateRemaining();
        });

        container.addEventListener('click', (e) => {
            if (e.target.closest('[data-remove-payment]')) {
                const payment = e.target.closest('[data-payment]');
                payment.remove();

                paidTotal = 0;
                container.querySelectorAll('[data-amount]').forEach(input => {
                    paidTotal += parseFloat(input.value) || 0;
                });
                updateRemaining();
            }
        });

        // Quick payment buttons
        form.querySelectorAll('[data-quick-payment]').forEach(btn => {
            btn.addEventListener('click', () => {
                const amount = parseFloat(btn.dataset.amount) || 0;
                const method = btn.dataset.method;

                const payment = container.querySelector('[data-payment]') || template.content.cloneNode(true).querySelector('[data-payment]');
                if (!payment.parentNode) {
                    container.appendChild(payment);
                }

                const amountEl = payment.querySelector('[data-amount]');
                const methodEl = payment.querySelector('[data-method]');
                if (amountEl) amountEl.value = amount;
                if (methodEl) methodEl.value = method;
                if (amountEl) amountEl.dispatchEvent(new Event('input'));
            });
        });

        updateRemaining();
    },

    /**
     * Initialize form validation
     */
    initFormValidation(form) {
        if (!form) return;

        form.addEventListener('submit', (e) => {
            // Check at least one line item
            const lines = form.querySelectorAll('[data-line]');
            const hasLines = Array.from(lines).some(line => {
                const qty = parseFloat(line.querySelector('[data-qty]')?.value) || 0;
                const productId = line.querySelector('[name*="product_id"]')?.value;
                return qty > 0 && productId;
            });

            if (!hasLines) {
                e.preventDefault();
                Toast.error('Veuillez ajouter au moins un article');
                return;
            }

            // Check client
            const clientId = form.querySelector('[name="client_id"]')?.value;
            if (!clientId) {
                e.preventDefault();
                Toast.error('Veuillez sélectionner un client');
                return;
            }

            // Check payment for validation
            const validateBtn = e.submitter;
            if (validateBtn?.dataset.validate === 'true') {
                const remaining = parseFloat(form.querySelector('[name="remaining"]')?.value) || 0;
                if (remaining > 0.01) {
                    e.preventDefault();
                    Toast.error('Le paiement ne couvre pas le total');
                    return;
                }
            }
        });
    },

    /**
     * Initialize keyboard shortcuts
     */
    initKeyboardShortcuts(form) {
        document.addEventListener('keydown', (e) => {
            // Alt+N = New line
            if (e.altKey && e.key === 'n') {
                e.preventDefault();
                form.querySelector('[data-add-line]')?.click();
            }

            // Alt+S = Save
            if (e.altKey && e.key === 's') {
                e.preventDefault();
                form.querySelector('button[type="submit"]')?.click();
            }
        });
    },

    /**
     * Search products for line item
     */
    async searchProducts(input) {
        const query = input.value.trim();
        if (query.length < 2) return;

        const cacheKey = `products_${query}`;
        if (this.productCache.has(cacheKey)) {
            this.renderProductSuggestions(input, this.productCache.get(cacheKey));
            return;
        }

        try {
            const response = await fetch(`/produits/search?q=${encodeURIComponent(query)}&stock=true`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
            });

            if (response.ok) {
                const products = await response.json();
                this.productCache.set(cacheKey, products);
                this.renderProductSuggestions(input, products);
            }
        } catch (error) {
            console.error('Product search error:', error);
        }
    },

    /**
     * Render product suggestions
     * @param {HTMLElement} input - Search input
     * @param {Array} products - Product list
     */
    renderProductSuggestions(input, products) {
        const line = input.closest('[data-line]');
        let dropdown = line.querySelector('.product-suggestions');

        if (!dropdown) {
            dropdown = document.createElement('div');
            dropdown.className = 'product-suggestions absolute z-50 w-full bg-white rounded-lg shadow-lg border border-gray-200 mt-1 max-h-60 overflow-auto hidden';
            input.parentNode.style.position = 'relative';
            input.parentNode.appendChild(dropdown);
        }

        if (!products.length) {
            dropdown.classList.add('hidden');
            return;
        }

        dropdown.innerHTML = products.map(product => `
            <button type="button" class="w-full text-left px-3 py-2 hover:bg-gray-50 border-b border-gray-100 last:border-0" data-product-select='${JSON.stringify(product)}'>
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-medium">${this.escapeHtml(product.nom)}</div>
                        <div class="text-sm text-gray-500">${this.escapeHtml(product.reference || '')} - Stock: ${product.stock_disponible || 0} ${product.unite?.symbole || ''}</div>
                    </div>
                    <div class="text-right">
                        <div class="font-medium text-green-600">${Format.currency(product.prix_vente)}</div>
                    </div>
                </div>
            </button>
        `).join('');

        dropdown.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', () => {
                this.selectProduct(line, JSON.parse(btn.dataset.productSelect));
                dropdown.classList.add('hidden');
            });
        });

        dropdown.classList.remove('hidden');
    },

    /**
     * Select product for line
     * @param {HTMLElement} line - Line element
     * @param {Object} product - Product data
     */
    selectProduct(line, product) {
        const productIdEl = line.querySelector('[name*="product_id"]');
        const productSearchEl = line.querySelector('[data-product-search]');
        const priceEl = line.querySelector('[data-price]');
        const stockAvailableEl = line.querySelector('[data-stock-available]');
        const qtyEl = line.querySelector('[data-qty]');

        if (productIdEl) productIdEl.value = product.id;
        if (productSearchEl) productSearchEl.value = product.nom;
        if (priceEl) priceEl.value = product.prix_vente;
        if (stockAvailableEl) stockAvailableEl.textContent = `Stock: ${product.stock_disponible || 0}`;

        // Trigger calculations
        if (qtyEl) {
            qtyEl.dispatchEvent(new Event('input'));
            qtyEl.focus();
        }
    },

    /**
     * Initialize client search
     */
    initClientSearch() {
        const form = document.getElementById('vente-form');
        if (!form) return;

        const clientInput = form.querySelector('[name="client_id"]');
        const clientSearch = form.querySelector('[data-client-search]');

        if (clientSearch) {
            clientSearch.addEventListener('input', debounce(async (e) => {
                const query = e.target.value.trim();
                if (query.length < 2) return;

                try {
                    const response = await fetch(`/clients/search?q=${encodeURIComponent(query)}`, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    });

                    if (response.ok) {
                        const clients = await response.json();
                        this.renderClientSuggestions(clientSearch, clients);
                    }
                } catch (error) {
                    console.error('Client search error:', error);
                }
            }, 300));
        }

        // New client button
        form.querySelector('[data-new-client]')?.addEventListener('click', () => {
            this.openClientModal(form);
        });
    },

    /**
     * Render client suggestions
     * @param {HTMLElement} input - Search input
     * @param {Array} clients - Client list
     */
    renderClientSuggestions(input, clients) {
        let dropdown = input.parentNode.querySelector('.client-suggestions');
        if (!dropdown) {
            dropdown = document.createElement('div');
            dropdown.className = 'client-suggestions absolute z-50 w-full bg-white rounded-lg shadow-lg border border-gray-200 mt-1 max-h-60 overflow-auto hidden';
            input.parentNode.style.position = 'relative';
            input.parentNode.appendChild(dropdown);
        }

        if (!clients.length) {
            dropdown.classList.add('hidden');
            return;
        }

        dropdown.innerHTML = clients.map(client => `
            <button type="button" class="w-full text-left px-3 py-2 hover:bg-gray-50 border-b border-gray-100 last:border-0" data-client-id="${client.id}">
                <div class="font-medium">${this.escapeHtml(client.nom)}</div>
                <div class="text-sm text-gray-500">${this.escapeHtml(client.telephone || client.email || 'Sans contact')}</div>
            </button>
        `).join('');

        dropdown.querySelectorAll('button').forEach(btn => {
            btn.addEventListener('click', () => {
                this.selectClient(input, btn.dataset.clientId, btn.textContent.trim());
                dropdown.classList.add('hidden');
            });
        });

        dropdown.classList.remove('hidden');
    },

    /**
     * Select client
     * @param {HTMLInputElement} input - Hidden input
     * @param {string} clientId - Client ID
     * @param {string} clientName - Client name
     */
    selectClient(input, clientId, clientName) {
        input.value = clientId;
        const displayInput = input.parentNode.querySelector('[data-client-display]');
        if (displayInput) displayInput.value = clientName;
        input.dispatchEvent(new Event('change', { bubbles: true }));
    },

    /**
     * Open new client modal
     * @param {HTMLFormElement} form - Parent form
     */
    openClientModal(form) {
        const modal = Modal.show({
            title: 'Nouveau Client',
            url: '/clients/create?modal=1',
            size: 'lg',
            onConfirm: (client) => {
                this.selectClient(
                    form.querySelector('[name="client_id"]'),
                    client.id,
                    client.nom
                );
            },
        });
    },

    /**
     * Initialize quick payment buttons
     */
    initQuickPayments() {
        const form = document.getElementById('vente-form');
        if (!form) return;

        form.querySelectorAll('[data-quick-payment]').forEach(btn => {
            btn.addEventListener('click', () => {
                const amount = parseFloat(btn.dataset.amount) || 0;
                const method = btn.dataset.method;

                const payment = form.querySelector('[data-payment]') || document.createElement('div');
                if (payment.dataset.index === undefined) {
                    payment.dataset.index = Date.now();
                }

                const amountEl = payment.querySelector('[data-amount]') || document.createElement('input');
                const methodEl = payment.querySelector('[data-method]') || document.createElement('input');

                if (!amountEl.name) amountEl.name = 'paiements[__INDEX__][montant]';
                if (!methodEl.name) methodEl.name = 'paiements[__INDEX__][mode_paiement_id]';

                if (amountEl) amountEl.value = amount;
                if (methodEl) methodEl.value = method;

                // Replace __INDEX__ with actual index
                if (amountEl.name) amountEl.name = amountEl.name.replace('__INDEX__', payment.dataset.index);
                if (methodEl.name) methodEl.name = methodEl.name.replace('__INDEX__', payment.dataset.index);

                // Append if not already in DOM
                const container = form.querySelector('[data-payments-container]');
                if (container && !container.querySelector('[data-payment][data-index="' + payment.dataset.index + '"]')) {
                    container.appendChild(payment);
                }

                if (amountEl) amountEl.dispatchEvent(new Event('input'));
            });
        });
    },

    /**
     * Initialize brouillon save
     */
    initBrouillonSave() {
        const form = document.getElementById('vente-form');
        if (!form) return;

        const btnBrouillon = form.querySelector('#btn-brouillon');
        if (btnBrouillon) {
            btnBrouillon.addEventListener('click', (e) => {
                e.preventDefault();
                // Submit as draft
                const clientId = form.querySelector('[name="client_id"]')?.value;
                if (!clientId) {
                    Toast.error('Veuillez sélectionner un client');
                    return;
                }
                form.submit();
            });
        }
    },
};

/**
 * Debounce helper
 */
function debounce(fn, delay) {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), delay);
    };
}

// Initialize on DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => VentesCreate.init());
} else {
    VentesCreate.init();
}

// Export for global access
window.VentesCreate = VentesCreate;

export default VentesCreate;