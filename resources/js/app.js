/**
 * Main Application Entry Point
 * Initializes all vanilla JavaScript components
 */

import './components/sidebar';
import './components/topbar';
import './components/modal';
import './components/dropdown';
import './components/table';
import './components/form';
import './components/toast';
import './components/confirm';

// Initialize components when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    // Initialize all components
    if (window.Sidebar) window.Sidebar.init();
    if (window.Topbar) window.Topbar.init();
    if (window.Modal) window.Modal.init();
    if (window.Dropdown) window.Dropdown.init();
    if (window.Table) window.Table.init();
    if (window.Form) window.Form.init();
    if (window.Toast) window.Toast.init();
    if (window.Confirm) window.Confirm.init();

    // Dispatch event for page-specific initialization
    document.dispatchEvent(new CustomEvent('app:ready'));
});

// Make components globally available
window.Sidebar = window.Sidebar || {};
window.Topbar = window.Topbar || {};
window.Modal = window.Modal || {};
window.Dropdown = window.Dropdown || {};
window.Table = window.Table || {};
window.Form = window.Form || {};
window.Toast = window.Toast || {};
window.Confirm = window.Confirm || {};

export {};