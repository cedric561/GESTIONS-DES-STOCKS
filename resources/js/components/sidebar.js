// /**
//  * Sidebar Component
//  * Handles sidebar navigation, collapse/expand, mobile toggle
//  */

// const Sidebar = {
//     /**
//      * Initialize sidebar
//      */
//     init() {
//         this.bindEvents();
//         this.handleActiveState();
//         this.handleResponsive();
//     },

//     /**
//      * Bind event listeners
//      */
//     bindEvents() {
//         const sidebar = document.querySelector('#sidebar');
//         if (!sidebar) return;

//         // Handle submenu toggles
//         sidebar.querySelectorAll('.sidebar-submenu-toggle').forEach(toggle => {
//             toggle.addEventListener('click', (e) => {
//                 e.preventDefault();
//                 e.stopPropagation();
//                 this.toggleSubmenu(toggle);
//             });
//         });

//         // Handle keyboard navigation
//         sidebar.addEventListener('keydown', (e) => this.handleKeydown(e));
//     },

//     /**
//      * Toggle submenu
//      * @param {HTMLElement} toggle - Toggle button
//      */
//     toggleSubmenu(toggle) {
//         const submenu = toggle.nextElementSibling;
//         const isOpen = submenu?.classList.contains('open');

//         // Close all other submenus at same level
//         toggle.closest('.sidebar-item').querySelectorAll('.sidebar-submenu.open').forEach(openSubmenu => {
//             if (openSubmenu !== submenu) {
//                 openSubmenu.classList.remove('open');
//                 openSubmenu.previousElementSibling?.setAttribute('aria-expanded', 'false');
//             }
//         });

//         if (submenu) {
//             submenu.classList.toggle('open');
//             toggle.setAttribute('aria-expanded', !isOpen);

//             // Update icon
//             const icon = toggle.querySelector('.submenu-icon');
//             if (icon) {
//                 icon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(90deg)';
//             }
//         }
//     },

//     /**
//      * Handle keyboard navigation
//      * @param {KeyboardEvent} e - Keyboard event
//      */
//     handleKeydown(e) {
//         const sidebar = document.querySelector('#sidebar');
//         if (!sidebar) return;

//         const focusableElements = sidebar.querySelectorAll(
//             'a[href], button:not(:disabled), [tabindex]:not([tabindex="-1"])'
//         );
//         const firstElement = focusableElements[0];
//         const lastElement = focusableElements[focusableElements.length - 1];

//         switch (e.key) {
//             case 'Tab':
//                 if (e.shiftKey && document.activeElement === firstElement) {
//                     e.preventDefault();
//                     lastElement.focus();
//                 } else if (!e.shiftKey && document.activeElement === lastElement) {
//                     e.preventDefault();
//                     firstElement.focus();
//                 }
//                 break;
//             case 'Escape':
//                 // Close mobile sidebar
//                 if (window.innerWidth < 1024) {
//                     sidebar.classList.remove('open');
//                     document.querySelector('#sidebar-overlay')?.classList.remove('active');
//                 }
//                 break;
//             case 'ArrowDown':
//                 e.preventDefault();
//                 this.focusNext(focusableElements, document.activeElement);
//                 break;
//             case 'ArrowUp':
//                 e.preventDefault();
//                 this.focusPrev(focusableElements, document.activeElement);
//                 break;
//             case 'Home':
//                 e.preventDefault();
//                 firstElement?.focus();
//                 break;
//             case 'End':
//                 e.preventDefault();
//                 lastElement?.focus();
//                 break;
//         }
//     },

//     /**
//      * Focus next focusable element
//      * @param {NodeList} elements - Focusable elements
//      * @param {HTMLElement} current - Current active element
//      */
//     focusNext(elements, current) {
//         const index = Array.from(elements).indexOf(current);
//         const next = elements[(index + 1) % elements.length];
//         next?.focus();
//     },

//     /**
//      * Focus previous focusable element
//      * @param {NodeList} elements - Focusable elements
//      * @param {HTMLElement} current - Current active element
//      */
//     focusPrev(elements, current) {
//         const index = Array.from(elements).indexOf(current);
//         const prev = elements[(index - 1 + elements.length) % elements.length];
//         prev?.focus();
//     },

//     /**
//      * Handle active state based on current URL
//      */
//     handleActiveState() {
//         const currentPath = window.location.pathname;
//         const sidebar = document.querySelector('#sidebar');
//         if (!sidebar) return;

//         sidebar.querySelectorAll('.sidebar-link').forEach(link => {
//             const href = link.getAttribute('href');
//             if (!href) return;

//             // Exact match or prefix match for nested routes
//             const isActive = currentPath === href ||
//                 (href !== '/' && currentPath.startsWith(href + '/'));

//             if (isActive) {
//                 link.classList.add('active');
//                 link.setAttribute('aria-current', 'page');

//                 // Open parent submenus
//                 let parent = link.closest('.sidebar-submenu');
//                 while (parent) {
//                     parent.classList.add('open');
//                     const toggle = parent.previousElementSibling;
//                     if (toggle?.classList.contains('sidebar-submenu-toggle')) {
//                         toggle.setAttribute('aria-expanded', 'true');
//                         const icon = toggle.querySelector('.submenu-icon');
//                         if (icon) icon.style.transform = 'rotate(90deg)';
//                     }
//                     parent = parent.closest('.sidebar-submenu');
//                 }
//             } else {
//                 link.classList.remove('active');
//                 link.removeAttribute('aria-current');
//             }
//         });
//     },

//     /**
//      * Handle responsive behavior
//      */
//     handleResponsive() {
//         const sidebar = document.querySelector('#sidebar');
//         const overlay = document.querySelector('#sidebar-overlay');
//         if (!sidebar) return;

//         // Handle resize
//         let resizeTimer;
//         window.addEventListener('resize', () => {
//             clearTimeout(resizeTimer);
//             resizeTimer = setTimeout(() => {
//                 if (window.innerWidth >= 1024) {
//                     sidebar.classList.remove('open');
//                     overlay?.classList.remove('active');
//                 }
//             }, 250);
//         });

//         // Handle sidebar toggle button
//         const toggle = document.querySelector('#sidebar-toggle');
//         if (toggle) {
//             toggle.addEventListener('click', () => {
//                 sidebar.classList.toggle('collapsed');
//                 document.documentElement.classList.toggle('sidebar-collapsed');

//                 // Save state
//                 import('../utils/storage.js').then(({ sidebarStore }) => {
//                     sidebarStore.set(sidebar.classList.contains('collapsed'));
//                 });
//             });
//         }

//         // Mobile menu button
//         const mobileToggle = document.querySelector('#mobile-sidebar-toggle');
//         if (mobileToggle) {
//             mobileToggle.addEventListener('click', () => {
//                 sidebar.classList.add('open');
//                 overlay?.classList.add('active');
//             });
//         }

//         // Close on overlay click
//         if (overlay) {
//             overlay.addEventListener('click', () => {
//                 sidebar.classList.remove('open');
//                 overlay.classList.remove('active');
//             });
//         }
//     },

//     /**
//      * Open sidebar (mobile)
//      */
//     open() {
//         const sidebar = document.querySelector('#sidebar');
//         const overlay = document.querySelector('#sidebar-overlay');
//         sidebar?.classList.add('open');
//         overlay?.classList.add('active');
//     },

//     /**
//      * Close sidebar (mobile)
//      */
//     close() {
//         const sidebar = document.querySelector('#sidebar');
//         const overlay = document.querySelector('#sidebar-overlay');
//         sidebar?.classList.remove('open');
//         overlay?.classList.remove('active');
//     },

//     /**
//      * Toggle sidebar collapse (desktop)
//      */
//     toggleCollapse() {
//         const sidebar = document.querySelector('#sidebar');
//         if (!sidebar) return;

//         sidebar.classList.toggle('collapsed');
//         document.documentElement.classList.toggle('sidebar-collapsed');

//         import('../utils/storage.js').then(({ sidebarStore }) => {
//             sidebarStore.set(sidebar.classList.contains('collapsed'));
//         });
//     },
// };

// // Initialize on DOM ready
// if (document.readyState === 'loading') {
//     document.addEventListener('DOMContentLoaded', () => Sidebar.init());
// } else {
//     Sidebar.init();
// }

// // Export for global access
// window.Sidebar = Sidebar;

// export default Sidebar;

/**
 * Sidebar Component
 * Gestion moderne de la sidebar (fixe + mobile drawer)
 * Compatible avec Tailwind CSS
 */

const Sidebar = {
    sidebar: null,
    overlay: null,
    openBtn: null,
    closeBtn: null,

    /**
     * Initialisation
     */
    init() {
        this.sidebar = document.getElementById('sidebar');
        this.overlay = document.getElementById('sidebar-overlay');
        this.openBtn = document.getElementById('sidebar-toggle');
        this.closeBtn = document.getElementById('sidebar-close');

        if (!this.sidebar) return;

        this.bindEvents();
        this.handleResize();
        this.handleActiveState();
    },

    /**
     * Attache les événements
     */
    bindEvents() {
        // Ouvrir (mobile)
        this.openBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            this.open();
        });

        // Fermer via bouton X
        this.closeBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            this.close();
        });

        // Fermer via overlay
        this.overlay?.addEventListener('click', () => {
            this.close();
        });

        // Fermer en cliquant sur un lien (mobile uniquement)
        this.sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    this.close();
                }
            });
        });

        // Touche Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.isOpen()) {
                this.close();
            }
        });

        // Resize
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => this.handleResize(), 150);
        });
    },

    /**
     * Ouvrir la sidebar (mobile)
     */
    open() {
        this.sidebar.classList.remove('-translate-x-full');
        this.overlay?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');

        // Accessibilité
        this.openBtn?.setAttribute('aria-expanded', 'true');
        this.sidebar.setAttribute('aria-hidden', 'false');
    },

    /**
     * Fermer la sidebar (mobile)
     */
    close() {
        this.sidebar.classList.add('-translate-x-full');
        this.overlay?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');

        // Accessibilité
        this.openBtn?.setAttribute('aria-expanded', 'false');
        this.sidebar.setAttribute('aria-hidden', 'true');
    },

    /**
     * Vérifie si la sidebar est ouverte
     */
    isOpen() {
        return !this.sidebar.classList.contains('-translate-x-full');
    },

    /**
     * Gère le comportement responsive
     */
    handleResize() {
        if (window.innerWidth >= 1024) {
            // Desktop : toujours visible, pas d'overlay
            this.sidebar.classList.remove('-translate-x-full');
            this.overlay?.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            this.sidebar.setAttribute('aria-hidden', 'false');
        } else {
            // Mobile : fermée par défaut
            if (this.isOpen()) {
                // On laisse ouverte si l'utilisateur l'a ouverte
            } else {
                this.close();
            }
        }
    },

    /**
     * Active le lien correspondant à la page courante
     * (optionnel - utile si tu n'utilises pas request()->routeIs() côté Blade)
     */
    handleActiveState() {
        // On laisse Laravel gérer via request()->routeIs() dans le Blade
        // Cette méthode est là pour d'éventuelles améliorations futures
    }
};

// Exposition globale
window.Sidebar = Sidebar;

export default Sidebar;
