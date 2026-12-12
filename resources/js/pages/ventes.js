/**
 * Ventes Page Module
 * Handles sales/invoices functionality: listing, creation, editing, printing
 */

const Ventes = {
    /**
     * Current vente being edited
     */
    currentVente: null,

    /**
     * Line items cache
     */
    lineItems: [],

    /**
     * Product search cache
     */
    productCache: new Map(),

    /**
     * Initialize ventes page
     */
    init() {
        this.initIndexPage();
        this.initCreatePage();
        this.initShowPage();
        this.initPrintPage();
    },

    /**
     * Initialize index page (listing)
     */
    initIndexPage() {
        const table = document.getElementById('ventes-table');
        if (!table) return;

        // Row click navigation
        table.querySelectorAll('tbody tr[data-href]').forEach(row => {
            row.style.cursor = 'pointer';
            row.addEventListener('click', (e) => {
                if (e.target.closest('a, button, .dropdown')) return;
                window.location.href = row.dataset.href;
            });
        });

        // Status filter
        const statusFilter = document.getElementById('filter-status');
        if (statusFilter) {
            statusFilter.addEventListener('change', () => this.applyFilters());
        }

        // Date range filter
        const dateFrom = document.getElementById('filter-date-from');
        const dateTo = document.getElementById('filter-date-to');
        [dateFrom, dateTo].forEach(input => {
            if (input) input.addEventListener('change', () => this.applyFilters());
        });

        // Boutique filter
        const boutiqueFilter = document.getElementById('filter-boutique');
        if (boutiqueFilter) {
            boutiqueFilter.addEventListener('change', () => this.applyFilters());
        }

        // Search
        const search = document.getElementById('filter-search');
        if (search) {
            let debounceTimer;
            search.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => this.applyFilters(), 300);
            });
        }

        // Bulk actions
        this.initBulkActions(table);

        // Print invoice buttons
        table.querySelectorAll('[data-print-invoice]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.printInvoice(btn.dataset.printInvoice);
            });
        });

        // Duplicate vente
        table.querySelectorAll('[data-duplicate]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                this.duplicateVente(btn.dataset.duplicate);
            });
        });
    },

    /**
     * Apply table filters
     */
    applyFilters() {
        const form = document.getElementById('filter-form');
        if (form) {
            form.submit();
        }
    },

    /**
     * Initialize bulk actions
     * @param {HTMLTableElement} table - Table element
     */
    initBulkActions(table) {
        const selectAll = table.querySelector('thead input[type="checkbox"]');
        const rowCheckboxes = table.querySelectorAll('tbody input[type="checkbox"]');
        const bulkActions = document.getElementById('bulk-actions');
        const bulkCount = document.getElementById('bulk-count');

        if (!selectAll || !bulkActions) return;

        const updateBulkUI = () => {
            const checked = table.querySelectorAll('tbody input[type="checkbox"]:checked').length;
            bulkCount.textContent = `${checked} sélectionnée(s)`;
            bulkActions.classList.toggle('hidden', checked === 0);
            selectAll.indeterminate = checked > 0 && checked < rowCheckboxes.length;
            selectAll.checked = checked === rowCheckboxes.length && checked > 0;
        };

        selectAll.addEventListener('change', () => {
            rowCheckboxes.forEach(cb => { cb.checked = selectAll.checked; });
            updateBulkUI();
        });

        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', updateBulkUI);
        });

        // Bulk action buttons
        document.getElementById('bulk-print')?.addEventListener('click', () => this.bulkPrint(table));
        document.getElementById('bulk-validate')?.addEventListener('click', () => this.bulkValidate(table));
        document.getElementById('bulk-cancel')?.addEventListener('click', () => this.bulkCancel(table));
    },

    /**
     * Bulk print selected invoices
     * @param {HTMLTableElement} table - Table element
     */
    async bulkPrint(table) {
        const ids = Array.from(table.querySelectorAll('tbody input[type="checkbox"]:checked'))
            .map(cb => cb.value);

        if (!ids.length) return;

        if (await Confirm.danger(`Imprimer ${ids.length} facture(s) ?`)) {
            window.open(`/ventes/print-bulk?ids=${ids.join(',')}`, '_blank');
        }
    },

    /**
     * Bulk validate selected ventes
     * @param {HTMLTableElement} table - Table element
     */
    async bulkValidate(table) {
        const ids = Array.from(table.querySelectorAll('tbody input[type="checkbox"]:checked'))
            .map(cb => cb.value);

        if (!ids.length) return;

        if (await Confirm.ask(`Valider ${ids.length} vente(s) ?`)) {
            try {
                const response = await fetch('/ventes/bulk-validate', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ ids }),
                });

                if (response.ok) {
                    Toast.success(`${ids.length} vente(s) validée(s)`);
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    Toast.error('Erreur lors de la validation');
                }
            } catch (error) {
                Toast.error('Erreur de connexion');
            }
        }
    },

    /**
     * Bulk cancel selected ventes
     * @param {HTMLTableElement} table - Table element
     */
    async bulkCancel(table) {
        const ids = Array.from(table.querySelectorAll('tbody input[type="checkbox"]:checked'))
            .map(cb => cb.value);

        if (!ids.length) return;

        const reason = await Confirm.withInput(
            `Annuler ${ids.length} vente(s)`,
            { label: 'Motif d\'annulation', required: true, placeholder: 'Raison...' }
        );

        if (reason.confirmed) {
            try {
                const response = await fetch('/ventes/bulk-cancel', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ ids, reason: reason.value }),
                });

                if (response.ok) {
                    Toast.success(`${ids.length} vente(s) annulée(s)`);
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    Toast.error('Erreur lors de l\'annulation');
                }
            } catch (error) {
                Toast.error('Erreur de connexion');
            }
        }
    },

    /**
     * Initialize create/edit page
     */
    initCreatePage() {
        const form = document.getElementById('vente-form');
        if (!form) return;

        this.currentVente = JSON.parse(form.dataset.vente || 'null');
        this.lineItems = JSON.parse(form.dataset.lines || '[]');

        // Client selection
        this.initClientSelection(form);

        // Product lines management
        this.initLineItems(form);

        // Payment methods
        this.initPaymentMethods(form);

        // Totals calculation
        this.initTotalsCalculation(form);

        // Form validation
        this.initFormValidation(form);

        // Auto-save draft
        if (form.dataset.autosave) {
            Form.initAutoSave(form);
        }

        // Keyboard shortcuts
        this.initKeyboardShortcuts(form);
    },

    /**
     * Initialize client selection with autocomplete
     * @param {HTMLFormElement} form - Form element
     */
    initClientSelection(form) {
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
     * Initialize line items management
     * @param {HTMLFormElement} form - Form element
     */
    initLineItems(form) {
        const container = form.querySelector('[data-lines-container]');
        const addBtn = form.querySelector('[data-add-line]');
        const template = form.querySelector('[data-line-template]');

        if (!container || !addBtn || !template) return;

        // Render existing lines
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

        // Product selection
        container.addEventListener('click', (e) => {
            if (!e.target.closest('[data-product-select]')) return;
            const btn = e.target.closest('[data-product-select]');
            const line = btn.closest('[data-line]');
            this.selectProduct(line, JSON.parse(btn.dataset.product));
        });
    },

    /**
     * Render line items
     * @param {HTMLElement} container - Container element
     * @param {HTMLTemplateElement} template - Template element
     */
    renderLines(container, template) {
        container.innerHTML = '';
        this.lineItems.forEach((line, index) => {
            this.addLine(container, template, line, index);
        });

        // Add empty line if no lines
        if (this.lineItems.length === 0) {
            this.addLine(container, template);
        }
    },

    /**
     * Add a new line
     * @param {HTMLElement} container - Container element
     * @param {HTMLTemplateElement} template - Template element
     * @param {Object} data - Line data
     * @param {number} index - Line index
     */
    addLine(container, template, data = null, index = null) {
        const clone = template.content.cloneNode(true);
        const line = clone.querySelector('[data-line]');

        if (index !== null) {
            line.dataset.index = index;
        } else {
            line.dataset.index = Date.now();
        }

        // Update input names with index
        const idx = line.dataset.index;
        line.querySelectorAll('input, select, textarea').forEach(input => {
            if (input.name) {
                input.name = input.name.replace('__INDEX__', idx);
            }
        });

        // Fill data if provided
        if (data) {
            Object.entries(data).forEach(([key, value]) => {
                const input = line.querySelector(`[name*="${key}"]`);
                if (input) input.value = value;
            });
            this.calculateLineTotal(line);
        }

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
            // Clear instead of remove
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
     * @param {HTMLFormElement} form - Form element
     */
    initPaymentMethods(form) {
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
     * @param {HTMLFormElement} form - Form element
     */
    initFormValidation(form) {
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
            if (!clientId && form.dataset.requireClient !== 'false') {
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
     * @param {HTMLFormElement} form - Form element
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

            // Alt+P = Print (on show page)
            if (e.altKey && e.key === 'p') {
                const printBtn = document.querySelector('[data-print-invoice]');
                if (printBtn) {
                    e.preventDefault();
                    printBtn.click();
                }
            }
        });
    },

    /**
     * Search products for line item
     * @param {HTMLInputElement} input - Search input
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
     * @param {HTMLInputElement} input - Search input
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
     * Initialize show page (view vente)
     */
    initShowPage() {
        const container = document.getElementById('vente-show');
        if (!container) return;

        // Print button
        container.querySelector('[data-print]')?.addEventListener('click', () => {
            this.printInvoice(container.dataset.venteId);
        });

        // Duplicate button
        container.querySelector('[data-duplicate]')?.addEventListener('click', () => {
            this.duplicateVente(container.dataset.venteId);
        });

        // Cancel button
        container.querySelector('[data-cancel]')?.addEventListener('click', async () => {
            const reason = await Confirm.withInput(
                'Annuler cette vente',
                { label: 'Motif d\'annulation', required: true }
            );

            if (reason.confirmed) {
                await this.cancelVente(container.dataset.venteId, reason.value);
            }
        });

        // Validate button
        container.querySelector('[data-validate]')?.addEventListener('click', async () => {
            if (await Confirm.ask('Valider cette vente ?')) {
                await this.validateVente(container.dataset.venteId);
            }
        });

        // Payment modal
        container.querySelector('[data-add-payment]')?.addEventListener('click', () => {
            this.openPaymentModal(container.dataset.venteId);
        });
    },

    /**
     * Initialize print page
     */
    initPrintPage() {
        const printBtn = document.getElementById('print-invoice');
        if (printBtn) {
            printBtn.addEventListener('click', () => window.print());
        }

        // Auto-print if requested
        if (window.location.search.includes('auto_print=1')) {
            setTimeout(() => window.print(), 500);
        }
    },

    /**
     * Print invoice
     * @param {string} venteId - Vente ID
     */
    printInvoice(venteId) {
        window.open(`/ventes/${venteId}/print`, '_blank');
    },

    /**
     * Duplicate vente
     * @param {string} venteId - Vente ID
     */
    duplicateVente(venteId) {
        window.location.href = `/ventes/create?duplicate=${venteId}`;
    },

    /**
     * Cancel vente
     * @param {string} venteId - Vente ID
     * @param {string} reason - Cancellation reason
     */
    async cancelVente(venteId, reason) {
        try {
            const response = await fetch(`/ventes/${venteId}/cancel`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ reason }),
            });

            if (response.ok) {
                Toast.success('Vente annulée');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                Toast.error('Erreur lors de l\'annulation');
            }
        } catch (error) {
            Toast.error('Erreur de connexion');
        }
    },

    /**
     * Validate vente
     * @param {string} venteId - Vente ID
     */
    async validateVente(venteId) {
        try {
            const response = await fetch(`/ventes/${venteId}/validate`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            if (response.ok) {
                Toast.success('Vente validée');
                setTimeout(() => window.location.reload(), 1000);
            } else {
                Toast.error('Erreur lors de la validation');
            }
        } catch (error) {
            Toast.error('Erreur de connexion');
        }
    },

    /**
     * Open payment modal
     * @param {string} venteId - Vente ID
     */
    openPaymentModal(venteId) {
        Modal.show({
            title: 'Enregistrer un paiement',
            url: `/ventes/${venteId}/payments/create?modal=1`,
            size: 'md',
            onConfirm: () => window.location.reload(),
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

// Debounce helper
function debounce(fn, delay) {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => fn(...args), delay);
    };
}

// Initialize on DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => Ventes.init());
} else {
    Ventes.init();
}

// Export for global access
window.Ventes = Ventes;

export default Ventes;