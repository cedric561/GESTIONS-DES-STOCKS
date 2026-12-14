/**
 * Sidebar Component - Version stable et professionnelle
 */

const Sidebar = {
    sidebar: null,
    overlay: null,
    openBtn: null,
    closeBtn: null,
    collapseBtn: null,
    mainContent: null,

    init() {
        this.sidebar = document.getElementById('sidebar');
        this.overlay = document.getElementById('sidebar-overlay');
        this.openBtn = document.getElementById('sidebar-toggle');
        this.closeBtn = document.getElementById('sidebar-close');
        this.collapseBtn = document.getElementById('sidebar-collapse');
        this.mainContent = document.getElementById('main-content');

        if (!this.sidebar) return;

        this.applySavedState();
        this.bindEvents();
    },

    applySavedState() {
        const isCollapsed = localStorage.getItem('sidebar-collapsed') === 'true';

        if (isCollapsed && window.innerWidth >= 1024) {
            this.collapse();
        } else {
            this.expand();
        }
    },

    bindEvents() {
        // Mobile open
        this.openBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            this.openMobile();
        });

        // Mobile close
        this.closeBtn?.addEventListener('click', (e) => {
            e.preventDefault();
            this.closeMobile();
        });

        // Overlay
        this.overlay?.addEventListener('click', () => this.closeMobile());

        // Desktop collapse
        this.collapseBtn?.addEventListener('click', () => {
            const isCollapsed = document.documentElement.classList.contains('sidebar-collapsed');
            isCollapsed ? this.expand() : this.collapse();
        });

        // Close mobile after click on link
        this.sidebar.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                if (window.innerWidth < 1024) {
                    this.closeMobile();
                }
            });
        });

        // Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                this.closeMobile();
            }
        });

        // Resize
        window.addEventListener('resize', () => {
            if (window.innerWidth < 1024) {
                this.expand(); // force expanded on mobile
                this.closeMobile();
            } else {
                this.applySavedState();
            }
        });
    },

    // ========== MOBILE ==========
    openMobile() {
        this.sidebar.classList.remove('-translate-x-full');
        this.overlay?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    },

    closeMobile() {
        this.sidebar.classList.add('-translate-x-full');
        this.overlay?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    },

    // ========== DESKTOP COLLAPSE ==========
    collapse() {
        document.documentElement.classList.add('sidebar-collapsed');
        this.sidebar.dataset.collapsed = 'true';

        // Largeur sidebar
        this.sidebar.classList.remove('w-72');
        this.sidebar.classList.add('w-20');

        // Padding contenu
        this.mainContent?.classList.remove('lg:pl-72');
        this.mainContent?.classList.add('lg:pl-20');

        // Cacher les textes
        this.sidebar.querySelectorAll('.sidebar-text').forEach(el => {
            el.classList.add('hidden');
        });

        // Centrer les liens
        this.sidebar.querySelectorAll('.sidebar-link').forEach(link => {
            link.classList.add('justify-center');
            link.classList.remove('gap-3');
        });

        // Icône
        const icon = document.getElementById('collapse-icon');
        if (icon) icon.style.transform = 'rotate(180deg)';

        localStorage.setItem('sidebar-collapsed', 'true');
    },

    expand() {
        document.documentElement.classList.remove('sidebar-collapsed');
        this.sidebar.dataset.collapsed = 'false';

        this.sidebar.classList.remove('w-20');
        this.sidebar.classList.add('w-72');

        this.mainContent?.classList.remove('lg:pl-20');
        this.mainContent?.classList.add('lg:pl-72');

        this.sidebar.querySelectorAll('.sidebar-text').forEach(el => {
            el.classList.remove('hidden');
        });

        this.sidebar.querySelectorAll('.sidebar-link').forEach(link => {
            link.classList.remove('justify-center');
            link.classList.add('gap-3');
        });

        const icon = document.getElementById('collapse-icon');
        if (icon) icon.style.transform = 'rotate(0deg)';

        localStorage.setItem('sidebar-collapsed', 'false');
    }
};

window.Sidebar = Sidebar;
export default Sidebar;