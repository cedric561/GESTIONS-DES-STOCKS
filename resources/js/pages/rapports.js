/**
 * Rapports Page Module
 * Handles reports, exports, charts
 */

const Rapports = {
    /**
     * Current report type
     */
    currentReport: null,

    /**
     * Chart instances
     */
    charts: {},

    /**
     * Initialize rapports pages
     */
    init() {
        const page = document.body.dataset.page;

        switch (page) {
            case 'rapports.index':
                this.initDashboard();
                break;
            case 'rapports.ventes':
                this.initVentesReport();
                break;
            case 'rapports.stock':
                this.initStockReport();
                break;
            case 'rapports.financier':
                this.initFinancierReport();
                break;
            case 'rapports.produits':
                this.initProduitsReport();
                break;
            case 'rapports.clients':
                this.initClientsReport();
                break;
            case 'rapports.fournisseurs':
                this.initFournisseursReport();
                break;
        }
    },

    /**
     * Initialize reports dashboard
     */
    initDashboard() {
        // Report cards click
        document.querySelectorAll('[data-report]').forEach(card => {
            card.addEventListener('click', () => {
                window.location.href = `/rapports/${card.dataset.report}`;
            });
        });

        // Quick period selectors
        document.querySelectorAll('[data-quick-period]').forEach(btn => {
            btn.addEventListener('click', () => {
                this.setQuickPeriod(btn.dataset.quickPeriod);
            });
        });
    },

    /**
     * Set quick period
     */
    setQuickPeriod(period) {
        const dateFrom = document.querySelector('[name="date_from"]');
        const dateTo = document.querySelector('[name="date_to"]');
        const today = new Date();
        let from, to = Format.date(today, 'YYYY-MM-DD');

        switch (period) {
            case 'today':
                from = to;
                break;
            case 'week':
                from = Format.date(new Date(today.setDate(today.getDate() - today.getDay())), 'YYYY-MM-DD');
                break;
            case 'month':
                from = Format.date(new Date(today.getFullYear(), today.getMonth(), 1), 'YYYY-MM-DD');
                break;
            case 'quarter':
                from = Format.date(new Date(today.getFullYear(), Math.floor(today.getMonth() / 3) * 3, 1), 'YYYY-MM-DD');
                break;
            case 'year':
                from = Format.date(new Date(today.getFullYear(), 0, 1), 'YYYY-MM-DD');
                break;
        }

        if (dateFrom) dateFrom.value = from;
        if (dateTo) dateTo.value = to;

        const form = document.getElementById('filter-form');
        form?.submit();
    },

    /**
     * Initialize ventes report
     */
    initVentesReport() {
        this.currentReport = 'ventes';
        this.initReportFilters();
        this.initCharts('ventes');
        this.initExportButtons();
    },

    /**
     * Initialize stock report
     */
    initStockReport() {
        this.currentReport = 'stock';
        this.initReportFilters();
        this.initCharts('stock');
        this.initExportButtons();
    },

    /**
     * Initialize financier report
     */
    initFinancierReport() {
        this.currentReport = 'financier';
        this.initReportFilters();
        this.initCharts('financier');
        this.initExportButtons();
    },

    /**
     * Initialize produits report
     */
    initProduitsReport() {
        this.currentReport = 'produits';
        this.initReportFilters();
        this.initCharts('produits');
        this.initExportButtons();
    },

    /**
     * Initialize clients report
     */
    initClientsReport() {
        this.currentReport = 'clients';
        this.initReportFilters();
        this.initCharts('clients');
        this.initExportButtons();
    },

    /**
     * Initialize fournisseurs report
     */
    initFournisseursReport() {
        this.currentReport = 'fournisseurs';
        this.initReportFilters();
        this.initCharts('fournisseurs');
        this.initExportButtons();
    },

    /**
     * Initialize report filters
     */
    initReportFilters() {
        const form = document.getElementById('filter-form');
        if (!form) return;

        const filters = ['date_from', 'date_to', 'boutique_id', 'categorie_id', 'marque_id'];
        filters.forEach(name => {
            const input = form.querySelector(`[name="${name}"]`);
            input?.addEventListener('change', () => form.submit());
        });

        // Auto-submit on date change
        form.querySelectorAll('input[type="date"]').forEach(input => {
            input.addEventListener('change', () => form.submit());
        });
    },

    /**
     * Initialize charts
     */
    initCharts(type) {
        const canvas = document.getElementById(`${type}-chart`);
        if (!canvas) return;

        const chartData = JSON.parse(canvas.dataset.chartData || '{}');
        if (!chartData.labels?.length) return;

        const ctx = canvas.getContext('2d');

        // Destroy existing chart
        if (this.charts[type]) {
            this.charts[type].destroy();
        }

        let config;
        switch (type) {
            case 'ventes':
                config = this.getVentesChartConfig(chartData);
                break;
            case 'stock':
                config = this.getStockChartConfig(chartData);
                break;
            case 'financier':
                config = this.getFinancierChartConfig(chartData);
                break;
            case 'produits':
                config = this.getProduitsChartConfig(chartData);
                break;
            case 'clients':
                config = this.getClientsChartConfig(chartData);
                break;
            case 'fournisseurs':
                config = this.getFournisseursChartConfig(chartData);
                break;
        }

        if (config) {
            this.charts[type] = new Chart(ctx, config);
        }
    },

    /**
     * Get ventes chart config
     */
    getVentesChartConfig(data) {
        return {
            type: 'line',
            data: {
                labels: data.labels,
                datasets: [
                    {
                        label: 'Chiffre d\'affaires',
                        data: data.ca,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        fill: true,
                        tension: 0.3,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Nombre de ventes',
                        data: data.count,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: false,
                        tension: 0.3,
                        yAxisID: 'y1',
                    },
                ],
            },
            options: this.getCommonChartOptions({
                y: { beginAtZero: true, position: 'left', title: { display: true, text: 'CA (FCFA)' } },
                y1: { beginAtZero: true, position: 'right', title: { display: true, text: 'Nombre' }, grid: { drawOnChartArea: false } },
            }),
        };
    },

    /**
     * Get stock chart config
     */
    getStockChartConfig(data) {
        return {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [
                    {
                        label: 'Stock Actuel',
                        data: data.current,
                        backgroundColor: '#3b82f6',
                    },
                    {
                        label: 'Stock Minimum',
                        data: data.min,
                        backgroundColor: '#ef4444',
                    },
                    {
                        label: 'Stock Maximum',
                        data: data.max,
                        backgroundColor: '#10b981',
                    },
                ],
            },
            options: this.getCommonChartOptions({
                y: { beginAtZero: true, title: { display: true, text: 'Quantité' } },
            }),
        };
    },

    /**
     * Get financier chart config
     */
    getFinancierChartConfig(data) {
        return {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [
                    {
                        label: 'Recettes',
                        data: data.recettes,
                        backgroundColor: '#10b981',
                    },
                    {
                        label: 'Dépenses',
                        data: data.depenses,
                        backgroundColor: '#ef4444',
                    },
                    {
                        label: 'Bénéfice Net',
                        data: data.benefice,
                        backgroundColor: '#3b82f6',
                        type: 'line',
                        borderColor: '#3b82f6',
                        fill: false,
                        tension: 0.3,
                        yAxisID: 'y1',
                    },
                ],
            },
            options: this.getCommonChartOptions({
                y: { beginAtZero: true, position: 'left', title: { display: true, text: 'Montant (FCFA)' } },
                y1: { position: 'right', title: { display: true, text: 'Bénéfice (FCFA)' }, grid: { drawOnChartArea: false } },
            }),
        };
    },

    /**
     * Get produits chart config
     */
    getProduitsChartConfig(data) {
        return {
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{
                    label: 'Ventes par Produit',
                    data: data.values,
                    backgroundColor: this.generateColors(data.labels.length),
                    borderWidth: 1,
                    borderColor: '#fff',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'right', labels: { boxWidth: 12, padding: 15 } },
                    tooltip: {
                        callbacks: {
                            label: (context) => {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((context.raw / total) * 100).toFixed(1);
                                return `${context.label}: ${Format.number(context.raw)} (${percentage}%)`;
                            },
                        },
                    },
                },
            },
        };
    },

    /**
     * Get clients chart config
     */
    getClientsChartConfig(data) {
        return {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [
                    {
                        label: 'Total Achats',
                        data: data.total,
                        backgroundColor: '#8b5cf6',
                    },
                    {
                        label: 'Crédit Restant',
                        data: data.credit,
                        backgroundColor: '#f59e0b',
                    },
                ],
            },
            options: this.getCommonChartOptions({
                y: { beginAtZero: true, title: { display: true, text: 'Montant (FCFA)' } },
            }),
        };
    },

    /**
     * Get fournisseurs chart config
     */
    getFournisseursChartConfig(data) {
        return {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [
                    {
                        label: 'Total Commandes',
                        data: data.total,
                        backgroundColor: '#06b6d4',
                    },
                    {
                        label: 'Dû Fournisseur',
                        data: data.du,
                        backgroundColor: '#f59e0b',
                    },
                ],
            },
            options: this.getCommonChartOptions({
                y: { beginAtZero: true, title: { display: true, text: 'Montant (FCFA)' } },
            }),
        };
    },

    /**
     * Get common chart options
     */
    getCommonChartOptions(scales) {
        return {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: true, position: 'top', labels: { boxWidth: 12, padding: 15 } },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    titleFont: { size: 13 },
                    bodyFont: { size: 12 },
                    callbacks: {
                        label: (context) => {
                            const label = context.dataset.label || '';
                            const value = Format.currency(context.parsed.y);
                            return `${label}: ${value}`;
                        },
                    },
                },
            },
            scales,
        };
    },

    /**
     * Generate colors for charts
     */
    generateColors(count) {
        const baseColors = [
            '#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6',
            '#06b6d4', '#ec4899', '#84cc16', '#f97316', '#6366f1',
        ];

        const colors = [];
        for (let i = 0; i < count; i++) {
            colors.push(baseColors[i % baseColors.length]);
        }
        return colors;
    },

    /**
     * Initialize export buttons
     */
    initExportButtons() {
        // Excel export
        document.getElementById('export-excel')?.addEventListener('click', () => {
            this.exportReport('excel');
        });

        // PDF export
        document.getElementById('export-pdf')?.addEventListener('click', () => {
            this.exportReport('pdf');
        });

        // Print
        document.getElementById('print-report')?.addEventListener('click', () => {
            window.print();
        });
    },

    /**
     * Export report
     */
    exportReport(format) {
        const form = document.getElementById('filter-form');
        if (!form) return;

        const params = new URLSearchParams(new FormData(form));
        params.append('export', format);

        window.location.href = `/rapports/${this.currentReport}?${params.toString()}`;
    },

    /**
     * Refresh report data
     */
    refreshReport() {
        const form = document.getElementById('filter-form');
        form?.submit();
    },
};

// Load Chart.js if not loaded
if (typeof Chart === 'undefined') {
    const script = document.createElement('script');
    script.src = 'https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js';
    script.onload = () => {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => Rapports.init());
        } else {
            Rapports.init();
        }
    };
    document.head.appendChild(script);
} else {
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => Rapports.init());
    } else {
        Rapports.init();
    }
}

window.Rapports = Rapports;
export default Rapports;