/**
 * Table Component
 * Handles data tables with sorting, pagination, selection, and responsive behavior
 */

const Table = {
    /**
     * Initialize all tables on page
     */
    init() {
        document.querySelectorAll('.data-table').forEach(table => {
            this.enhanceTable(table);
        });
    },

    /**
     * Enhance a table with interactive features
     * @param {HTMLTableElement} table - Table element
     */
    enhanceTable(table) {
        this.initSorting(table);
        this.initSelection(table);
        this.initRowActions(table);
        this.initResponsive(table);
        this.loadPreferences(table);
    },

    /**
     * Initialize column sorting
     * @param {HTMLTableElement} table - Table element
     */
    initSorting(table) {
        table.querySelectorAll('th[data-sort]').forEach(th => {
            th.style.cursor = 'pointer';
            th.classList.add('sortable');
            th.setAttribute('tabindex', '0');
            th.setAttribute('role', 'columnheader');
            th.setAttribute('aria-sort', 'none');

            // Add sort indicator
            const indicator = document.createElement('span');
            indicator.className = 'sort-indicator ml-1 inline-block w-4 h-4';
            indicator.innerHTML = `
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4M17 8l4 4m0 0l-4 4m4-4v12"/>
                </svg>
            `;
            th.appendChild(indicator);

            th.addEventListener('click', () => this.sort(table, th));
            th.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    this.sort(table, th);
                }
            });
        });
    },

    /**
     * Sort table by column
     * @param {HTMLTableElement} table - Table element
     * @param {HTMLTableHeaderCellElement} th - Header cell
     */
    sort(table, th) {
        const column = th.dataset.sort;
        const currentDirection = th.dataset.direction || 'none';
        const directions = ['none', 'asc', 'desc'];
        const currentIndex = directions.indexOf(currentDirection);
        const newDirection = directions[(currentIndex + 1) % directions.length];

        // Update all headers
        table.querySelectorAll('th[data-sort]').forEach(h => {
            h.dataset.direction = 'none';
            h.setAttribute('aria-sort', 'none');
            h.classList.remove('sort-asc', 'sort-desc');
            const indicator = h.querySelector('.sort-indicator svg');
            if (indicator) {
                indicator.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4M17 8l4 4m0 0l-4 4m4-4v12"/>
                `;
            }
        });

        // Update current header
        if (newDirection !== 'none') {
            th.dataset.direction = newDirection;
            th.setAttribute('aria-sort', newDirection === 'asc' ? 'ascending' : 'descending');
            th.classList.add(`sort-${newDirection}`);
            const indicator = th.querySelector('.sort-indicator svg');
            if (indicator) {
                indicator.innerHTML = newDirection === 'asc'
                    ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>'
                    : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 9l7 7 7-7"/>';
            }
        }

        // Sort rows
        const tbody = table.querySelector('tbody');
        if (!tbody) return;

        const rows = Array.from(tbody.querySelectorAll('tr'));

        rows.sort((a, b) => {
            const aCell = a.querySelector(`[data-column="${column}"]`);
            const bCell = b.querySelector(`[data-column="${column}"]`);
            const aVal = aCell?.textContent?.trim() || '';
            const bVal = bCell?.textContent?.trim() || '';

            // Try numeric comparison
            const aNum = parseFloat(aVal.replace(/[^\d.-]/g, ''));
            const bNum = parseFloat(bVal.replace(/[^\d.-]/g, ''));

            let result;
            if (!isNaN(aNum) && !isNaN(bNum)) {
                result = aNum - bNum;
            } else {
                // Try date comparison
                const aDate = Date.parse(aVal);
                const bDate = Date.parse(bVal);
                if (!isNaN(aDate) && !isNaN(bDate)) {
                    result = aDate - bDate;
                } else {
                    result = aVal.localeCompare(bVal, 'fr', { numeric: true, sensitivity: 'base' });
                }
            }

            return newDirection === 'asc' ? result : -result;
        });

        rows.forEach(row => tbody.appendChild(row));

        // Save preference
        const tableId = table.id || table.dataset.tableId;
        if (tableId && newDirection !== 'none') {
            import('../utils/storage.js').then(({ tableStore }) => {
                tableStore.setSort(tableId, { column, direction: newDirection });
            });
        }

        // Dispatch event
        table.dispatchEvent(new CustomEvent('table:sort', {
            detail: { table, column, direction: newDirection }
        }));
    },

    /**
     * Initialize row selection
     * @param {HTMLTableElement} table - Table element
     */
    initSelection(table) {
        const selectAll = table.querySelector('thead th input[type="checkbox"][data-select-all]');
        const rowCheckboxes = table.querySelectorAll('tbody tr input[type="checkbox"][data-row-select]');

        if (!selectAll) return;

        selectAll.addEventListener('change', () => {
            const checked = selectAll.checked;
            rowCheckboxes.forEach(cb => {
                if (!cb.disabled) {
                    cb.checked = checked;
                    this.toggleRowSelection(cb.closest('tr'), checked);
                }
            });
            this.updateSelectionState(table);
        });

        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', () => {
                this.toggleRowSelection(cb.closest('tr'), cb.checked);
                this.updateSelectAllState(table);
                this.updateSelectionState(table);
            });
        });
    },

    /**
     * Toggle row selection visual state
     * @param {HTMLTableRowElement} row - Table row
     * @param {boolean} selected - Whether selected
     */
    toggleRowSelection(row, selected) {
        if (selected) {
            row.classList.add('selected', 'bg-primary-50');
        } else {
            row.classList.remove('selected', 'bg-primary-50');
        }
    },

    /**
     * Update select all checkbox state
     * @param {HTMLTableElement} table - Table element
     */
    updateSelectAllState(table) {
        const selectAll = table.querySelector('thead th input[type="checkbox"][data-select-all]');
        const rowCheckboxes = table.querySelectorAll('tbody tr input[type="checkbox"][data-row-select]:not(:disabled)');
        const checkedCount = Array.from(rowCheckboxes).filter(cb => cb.checked).length;

        if (checkedCount === 0) {
            selectAll.checked = false;
            selectAll.indeterminate = false;
        } else if (checkedCount === rowCheckboxes.length) {
            selectAll.checked = true;
            selectAll.indeterminate = false;
        } else {
            selectAll.checked = false;
            selectAll.indeterminate = true;
        }
    },

    /**
     * Update selection state (enable/disable bulk actions)
     * @param {HTMLTableElement} table - Table element
     */
    updateSelectionState(table) {
        const selectedCount = table.querySelectorAll('tbody tr input[type="checkbox"][data-row-select]:checked').length;
        const bulkActions = document.querySelectorAll('[data-bulk-action]');

        bulkActions.forEach(action => {
            const minSelection = parseInt(action.dataset.minSelection) || 1;
            action.disabled = selectedCount < minSelection;
            action.style.opacity = selectedCount < minSelection ? '0.5' : '1';
        });

        // Update counter if exists
        const counter = document.querySelector('[data-selection-counter]');
        if (counter) {
            counter.textContent = `${selectedCount} sélectionné${selectedCount > 1 ? 's' : ''}`;
        }
    },

    /**
     * Get selected row IDs
     * @param {HTMLTableElement} table - Table element
     * @returns {Array} Selected row IDs
     */
    getSelectedIds(table) {
        return Array.from(table.querySelectorAll('tbody tr input[type="checkbox"][data-row-select]:checked'))
            .map(cb => cb.value);
    },

    /**
     * Initialize row click actions
     * @param {HTMLTableElement} table - Table element
     */
    initRowActions(table) {
        // Row click navigation
        table.querySelectorAll('tbody tr[data-href]').forEach(row => {
            row.style.cursor = 'pointer';
            row.addEventListener('click', (e) => {
                // Don't navigate if clicking on interactive elements
                if (e.target.closest('a, button, input, select, label, .no-nav')) return;
                window.location.href = row.dataset.href;
            });

            // Keyboard support
            row.setAttribute('tabindex', '0');
            row.setAttribute('role', 'button');
            row.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    window.location.href = row.dataset.href;
                }
            });
        });

        // Action buttons
        table.querySelectorAll('[data-action]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const action = btn.dataset.action;
                const row = btn.closest('tr');
                const id = row?.dataset.id || btn.dataset.id;

                table.dispatchEvent(new CustomEvent('table:action', {
                    detail: { table, action, id, row, button: btn }
                }));
            });
        });
    },

    /**
     * Initialize responsive behavior
     * @param {HTMLTableElement} table - Table element
     */
    initResponsive(table) {
        // Stack table on mobile if needed
        const wrapper = table.closest('.table-responsive');
        if (!wrapper) return;

        // Check if horizontal scroll is needed
        const checkOverflow = () => {
            const hasOverflow = table.scrollWidth > wrapper.clientWidth;
            wrapper.classList.toggle('overflow-x-auto', hasOverflow);
        };

        checkOverflow();
        window.addEventListener('resize', checkOverflow);
    },

    /**
     * Load table preferences from storage
     * @param {HTMLTableElement} table - Table element
     */
    loadPreferences(table) {
        const tableId = table.id || table.dataset.tableId;
        if (!tableId) return;

        import('../utils/storage.js').then(({ tableStore }) => {
            // Load sort preference
            const sort = tableStore.getSort(tableId);
            if (sort.column) {
                const th = table.querySelector(`th[data-sort="${sort.column}"]`);
                if (th) {
                    th.dataset.direction = sort.direction;
                    th.click(); // Trigger sort
                }
            }

            // Load column visibility
            const columns = tableStore.getColumns(tableId);
            Object.entries(columns).forEach(([column, visible]) => {
                const th = table.querySelector(`th[data-column="${column}"]`);
                const tdIndex = Array.from(table.querySelectorAll('thead th')).indexOf(th);
                if (th && tdIndex >= 0) {
                    this.toggleColumn(table, tdIndex, visible);
                }
            });
        });
    },

    /**
     * Toggle column visibility
     * @param {HTMLTableElement} table - Table element
     * @param {number} columnIndex - Column index
     * @param {boolean} visible - Whether visible
     */
    toggleColumn(table, columnIndex, visible) {
        const cells = table.querySelectorAll(`thead th:nth-child(${columnIndex + 1}), tbody tr td:nth-child(${columnIndex + 1})`);
        cells.forEach(cell => {
            cell.style.display = visible ? '' : 'none';
        });
    },

    /**
     * Refresh table data (for AJAX tables)
     * @param {HTMLTableElement} table - Table element
     * @param {Object} params - Query parameters
     */
    async refresh(table, params = {}) {
        const url = table.dataset.url || table.dataset.refreshUrl;
        if (!url) return;

        const tbody = table.querySelector('tbody');
        const loadingRow = tbody?.querySelector('.loading-row');

        if (loadingRow) loadingRow.style.display = '';

        try {
            const queryString = new URLSearchParams(params).toString();
            const response = await fetch(`${url}?${queryString}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                },
            });

            if (response.ok) {
                const html = await response.text();
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                const newTbody = doc.querySelector('tbody');

                if (newTbody && tbody) {
                    tbody.innerHTML = newTbody.innerHTML;
                    this.initRowActions(table);
                    this.initSelection(table);
                }
            }
        } catch (error) {
            console.error('Error refreshing table:', error);
        } finally {
            if (loadingRow) loadingRow.style.display = 'none';
        }
    },

    /**
     * Export table to CSV
     * @param {HTMLTableElement} table - Table element
     * @param {string} filename - Export filename
     */
    exportCSV(table, filename = 'export.csv') {
        const rows = Array.from(table.querySelectorAll('tr'));
        const csv = rows.map(row => {
            const cells = Array.from(row.querySelectorAll('th, td'));
            return cells.map(cell => {
                const text = cell.textContent.trim().replace(/"/g, '""');
                return `"${text}"`;
            }).join(',');
        }).join('\n');

        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = filename;
        link.click();
        URL.revokeObjectURL(link.href);
    },
};

// Initialize on DOM ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => Table.init());
} else {
    Table.init();
}

// Export for global access
window.Table = Table;

export default Table;