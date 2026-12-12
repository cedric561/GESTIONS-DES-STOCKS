/**
 * Dashboard Page Module
 * Handles chart initialization with ApexCharts and real-time data updates
 */

import ApexCharts from 'apexcharts';

document.addEventListener('DOMContentLoaded', () => {
    initSalesChart();
    initStatAnimations();
});

/**
 * Initialize the sales chart using ApexCharts
 */
function initSalesChart() {
    const chartEl = document.getElementById('sales-chart');
    if (!chartEl) return;

    // Get chart data from window variables (set by Blade template)
    const labels = window.dashboardSalesLabels || ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'];
    const data = window.dashboardSalesData || [0, 0, 0, 0, 0, 0, 0];

    const options = {
        series: [{
            name: 'CA (FCFA)',
            data: data
        }],
        chart: {
            type: 'area',
            height: 280,
            toolbar: { show: false },
            fontFamily: 'Instrument Sans, sans-serif',
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800,
                animateGradually: { enabled: true, delay: 150 }
            }
        },
        colors: ['#2563eb'],
        fill: {
            type: 'gradient',
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.3,
                opacityTo: 0.05,
                stops: [0, 90, 100],
                colorStops: [
                    { offset: 0, color: '#2563eb', opacity: 0.3 },
                    { offset: 100, color: '#2563eb', opacity: 0.02 }
                ]
            }
        },
        stroke: {
            curve: 'smooth',
            width: 2,
            lineCap: 'round'
        },
        dataLabels: { enabled: false },
        markers: {
            size: 0,
            hover: { size: 6, sizeOffset: 3 }
        },
        xaxis: {
            categories: labels,
            labels: {
                style: { colors: '#64748b', fontSize: '12px', fontFamily: 'Instrument Sans, sans-serif' }
            },
            axisBorder: { show: false },
            axisTicks: { show: false },
            crosshairs: { show: false }
        },
        yaxis: {
            labels: {
                style: { colors: '#64748b', fontSize: '12px', fontFamily: 'Instrument Sans, sans-serif' },
                formatter: (val) => formatNumber(val) + ' FCFA'
            },
            axisBorder: { show: false },
            axisTicks: { show: false }
        },
        grid: {
            show: true,
            borderColor: '#e2e8f0',
            strokeDashArray: 4,
            padding: { top: -10, right: 0, bottom: 0, left: 0 }
        },
        tooltip: {
            theme: 'light',
            style: { fontFamily: 'Instrument Sans, sans-serif' },
            x: { show: true, format: 'dd MMM' },
            y: {
                formatter: (val) => formatNumber(val) + ' FCFA',
                title: { formatter: () => 'Chiffre d\'affaires:' }
            },
            marker: { show: true }
        },
        legend: { show: false },
        responsive: [{
            breakpoint: 768,
            options: {
                chart: { height: 240 },
                grid: { padding: { right: -10 } }
            }
        }]
    };

    const chart = new ApexCharts(chartEl, options);
    chart.render();

    // Store reference for potential updates
    window.dashboardSalesChart = chart;
}

/**
 * Animate stat cards on load
 */
function initStatAnimations() {
    const statCards = document.querySelectorAll('#stats-cards > *');
    statCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';

        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, 100 * index);
    });
}

/**
 * Format number with space as thousand separator
 */
function formatNumber(num) {
    if (num >= 1000000) {
        return (num / 1000000).toFixed(1) + 'M';
    }
    if (num >= 1000) {
        return (num / 1000).toFixed(1) + 'k';
    }
    return num.toLocaleString('fr-FR');
}

// Export for potential external use
export { initSalesChart, initStatAnimations };