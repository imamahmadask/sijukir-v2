// SIJUKIR Modern Frontend Application Logic

// Safe Focus Trap Implementation
function safeFocusTrap(element) {
    if (!element) return () => {};

    const getFocusable = (el) => [
        ...el.querySelectorAll('a, button, details, input, select, textarea, [tabindex]:not([tabindex="-1"])')
    ].filter(e => !e.hasAttribute('disabled') && e.offsetParent !== null);

    const focusables = getFocusable(element);
    if (focusables.length > 0) {
        setTimeout(() => focusables[0].focus(), 60);
    }

    function handleKey(e) {
        if (e.key !== 'Tab' && e.keyCode !== 9) return;
        const currentFocusables = getFocusable(element);
        if (currentFocusables.length === 0) return;

        const first = currentFocusables[0];
        const last = currentFocusables[currentFocusables.length - 1];

        if (e.shiftKey && document.activeElement === first) {
            last.focus();
            e.preventDefault();
        } else if (!e.shiftKey && document.activeElement === last) {
            first.focus();
            e.preventDefault();
        }
    }

    element.addEventListener('keydown', handleKey);
    return () => element.removeEventListener('keydown', handleKey);
}

// On-demand Vite chunk loaders (replaces external CDN script/style tags)
let chartJsPromise = null;
window.loadChartJs = function () {
    if (window.Chart) {
        return Promise.resolve(window.Chart);
    }
    if (!chartJsPromise) {
        chartJsPromise = import('chart.js/auto').then((mod) => {
            window.Chart = mod.Chart || mod.default;
            return window.Chart;
        });
    }
    return chartJsPromise;
};

let leafletPromise = null;
let leafletFullscreenPromise = null;
let leafletHeatPromise = null;
let leafletClusterPromise = null;

window.loadLeaflet = function ({ fullscreen = false, heat = false, cluster = false } = {}) {
    if (!leafletPromise) {
        leafletPromise = Promise.all([
            import('leaflet'),
            import('leaflet/dist/leaflet.css'),
        ]).then(([mod]) => {
            window.L = mod.default || mod;
            return window.L;
        });
    }

    const loaders = [leafletPromise];

    if (fullscreen) {
        if (!leafletFullscreenPromise) {
            leafletFullscreenPromise = leafletPromise.then(async (L) => {
                await Promise.all([
                    import('leaflet.fullscreen'),
                    import('leaflet.fullscreen/Control.FullScreen.css'),
                ]);
                return L;
            });
        }
        loaders.push(leafletFullscreenPromise);
    }

    if (heat) {
        if (!leafletHeatPromise) {
            leafletHeatPromise = leafletPromise.then(async (L) => {
                await import('leaflet.heat');
                return L;
            });
        }
        loaders.push(leafletHeatPromise);
    }

    if (cluster) {
        if (!leafletClusterPromise) {
            leafletClusterPromise = leafletPromise.then(async (L) => {
                await Promise.all([
                    import('leaflet.markercluster'),
                    import('leaflet.markercluster/dist/MarkerCluster.css'),
                    import('leaflet.markercluster/dist/MarkerCluster.Default.css'),
                ]);
                return L;
            });
        }
        loaders.push(leafletClusterPromise);
    }

    return Promise.all(loaders).then(([L]) => L);
};

let pusherPromise = null;
window.loadPusher = function () {
    if (window.Pusher) {
        return Promise.resolve(window.Pusher);
    }
    if (!pusherPromise) {
        pusherPromise = import('pusher-js').then((mod) => {
            window.Pusher = mod.default || mod;
            return window.Pusher;
        });
    }
    return pusherPromise;
};

// Global Alpine Data Provider for Sijukir Layout
window.data = function () {
    const getInitialTheme = () => {
        const saved = window.localStorage.getItem('dark');
        if (saved !== null) {
            try {
                return JSON.parse(saved);
            } catch (e) {
                return false;
            }
        }
        return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
    };

    const initialDark = getInitialTheme();
    if (initialDark) {
        document.documentElement.classList.add('dark', 'theme-dark');
    } else {
        document.documentElement.classList.remove('dark', 'theme-dark');
    }

    return {
        dark: initialDark,
        toggleTheme() {
            this.dark = !this.dark;
            window.localStorage.setItem('dark', JSON.stringify(this.dark));
            if (this.dark) {
                document.documentElement.classList.add('dark', 'theme-dark');
            } else {
                document.documentElement.classList.remove('dark', 'theme-dark');
            }
            window.dispatchEvent(new CustomEvent('theme-changed', { detail: { dark: this.dark } }));
        },

        // Sidebar state
        isSideMenuOpen: false,
        toggleSideMenu() {
            this.isSideMenuOpen = !this.isSideMenuOpen;
        },
        closeSideMenu() {
            this.isSideMenuOpen = false;
        },

        // Desktop Sidebar collapse/expand state
        isDesktopSidebarOpen: (function () {
            try {
                const saved = window.localStorage.getItem('desktopSidebar');
                const isOpen = saved !== null ? JSON.parse(saved) : true;
                document.documentElement.classList.toggle('desktop-sidebar-collapsed', !isOpen);
                return isOpen;
            } catch (e) {
                return true;
            }
        })(),
        toggleDesktopSidebar() {
            this.isDesktopSidebarOpen = !this.isDesktopSidebarOpen;
            window.localStorage.setItem('desktopSidebar', JSON.stringify(this.isDesktopSidebarOpen));
            document.documentElement.classList.toggle('desktop-sidebar-collapsed', !this.isDesktopSidebarOpen);
            setTimeout(() => {
                window.dispatchEvent(new Event('resize'));
            }, 220);
        },

        // Profile menu state
        isProfileMenuOpen: false,
        toggleProfileMenu() {
            this.isProfileMenuOpen = !this.isProfileMenuOpen;
        },
        closeProfileMenu() {
            this.isProfileMenuOpen = false;
        },

        // Notifications menu state
        isNotificationsMenuOpen: false,
        toggleNotificationsMenu() {
            this.isNotificationsMenuOpen = !this.isNotificationsMenuOpen;
        },
        closeNotificationsMenu() {
            this.isNotificationsMenuOpen = false;
        },

        // Submenu state
        isPagesMenuOpen: window.location.pathname.startsWith('/admin/analisa'),
        togglePagesMenu() {
            this.isPagesMenuOpen = !this.isPagesMenuOpen;
        },

        // Modal state & safe trap
        isModalOpen: false,
        trapCleanup: null,
        openModal() {
            this.isModalOpen = true;
            this.$nextTick(() => {
                const modalEl = document.querySelector('#modal') || document.querySelector('[role="dialog"]');
                if (modalEl) {
                    this.trapCleanup = safeFocusTrap(modalEl);
                }
            });
        },
        closeModal() {
            this.isModalOpen = false;
            if (typeof this.trapCleanup === 'function') {
                this.trapCleanup();
                this.trapCleanup = null;
            }
        }
    };
};

// Sync theme class, pre-warm on-demand chunks if needed, and start standalone Alpine when Livewire is not on the page
function initPageRuntime() {
    const savedDark = window.localStorage.getItem('dark');
    const isDark = savedDark !== null ? JSON.parse(savedDark) : (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches);
    if (isDark) {
        document.documentElement.classList.add('dark', 'theme-dark');
    } else {
        document.documentElement.classList.remove('dark', 'theme-dark');
    }

    if (document.querySelector('canvas')) {
        window.loadChartJs();
    }

    const hasLivewire = Boolean(
        window.Livewire ||
        document.querySelector('[wire\\:id], [wire\\:snapshot], script[src*="livewire"]')
    );

    if (!hasLivewire && !window.Alpine) {
        import('alpinejs').then(({ default: Alpine }) => {
            if (!window.Livewire && !window.Alpine) {
                window.Alpine = Alpine;
                Alpine.start();
            }
        });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPageRuntime);
} else {
    initPageRuntime();
}
