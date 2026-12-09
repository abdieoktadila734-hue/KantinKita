import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

// Setup awal Alpine.js, Chart.js, sama helper tema dan UI global.
const THEME_STORAGE_KEY = 'kantinkita_theme';
let themeTransitionTimer = null;

document.addEventListener('alpine:init', () => {
    // Store buat ngatur mode terang/gelap dan nyimpan pilihannya di localStorage.
    Alpine.store('theme', {
        dark: document.documentElement.classList.contains('dark'),

        init() {
            const saved = localStorage.getItem(THEME_STORAGE_KEY);
            if (saved === 'dark') {
                this.set(true, false);
            } else if (saved === 'light') {
                this.set(false, false);
            } else {
                this.set(window.matchMedia('(prefers-color-scheme: dark)').matches, false);
            }
        },

        toggle() {
            this.set(!this.dark, true);
        },

        set(isDark, persist = true) {
            const root = document.documentElement;

            if (persist) {
                window.clearTimeout(themeTransitionTimer);
                root.classList.add('theme-transitioning');
            }

            this.dark = isDark;
            root.classList.toggle('dark', isDark);
            if (persist) {
                localStorage.setItem(THEME_STORAGE_KEY, isDark ? 'dark' : 'light');
                themeTransitionTimer = window.setTimeout(() => {
                    root.classList.remove('theme-transitioning');
                }, 260);
            }
            window.dispatchEvent(new CustomEvent('kantinkita:theme-changed', { detail: { dark: isDark } }));
        },
    });

    // Store buat nampilin notifikasi toast sementara di layar.
    Alpine.store('toast', {
        items: [],

        push(type, message, duration = 4200) {
            const id = Date.now() + Math.random();
            this.items.push({ id, type, message });
            if (duration > 0) {
                setTimeout(() => this.remove(id), duration);
            }
        },

        remove(id) {
            this.items = this.items.filter((item) => item.id !== id);
        },
    });

    // Store buat nyimpan data stok menu dan status kantin biar bisa update real-time.
    Alpine.store('stock', {
        map: {},
        kantins: {},
        updatedAt: null,

        hydrate(payload) {
            const menus = payload.menus || {};
            this.map = Object.fromEntries(
                Object.entries(menus).map(([id, value]) => [Number(id), value])
            );

            const kantins = payload.kantins || {};
            this.kantins = Object.fromEntries(
                Object.entries(kantins).map(([id, value]) => [Number(id), value])
            );

            this.updatedAt = payload.updated_at || new Date().toISOString();
        },

        menu(id) {
            return this.map[Number(id)] || null;
        },

        kantin(id) {
            return this.kantins[Number(id)] || null;
        },

        get updatedLabel() {
            if (!this.updatedAt) {
                return '—';
            }

            return new Intl.DateTimeFormat('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                timeZone: 'Asia/Jakarta',
            }).format(new Date(this.updatedAt));
        },
    });

    // Komponen popup konfirmasi yang udah ada focus trap-nya.
    Alpine.data('confirmDialog', (config = {}) => ({
        open: false,
        action: '',
        method: 'DELETE',
        customTitle: config.title || 'Konfirmasi Tindakan',
        customMessage: config.message || '',
        submitting: false,
        lastFocused: null,

        showModal(detail = {}) {
            this.action = detail.action || '';
            this.method = detail.method || 'DELETE';
            this.customTitle = detail.title || config.title || this.customTitle;
            this.customMessage = detail.message || config.message || this.customMessage;
            this.submitting = false;
            this.lastFocused = document.activeElement;
            this.open = true;
            this.$nextTick(() => this.focusables()[0]?.focus());
        },

        close() {
            this.open = false;
            this.submitting = false;
            this.$nextTick(() => this.lastFocused?.focus?.());
        },

        focusables() {
            if (!this.$refs.panel) {
                return [];
            }

            return [...this.$refs.panel.querySelectorAll(
                'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
            )].filter((element) => element.offsetParent !== null);
        },

        trapFocus(event) {
            const items = this.focusables();
            if (!items.length) {
                return;
            }

            const first = items[0];
            const last = items[items.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        },
    }));

    // Komponen papan stok yang nge-cek update stok berkala pas tab browser lagi aktif.
    Alpine.data('stockBoard', (config) => ({
        url: config.url,
        loading: true,
        failed: false,
        fetching: false,
        lastUpdatedAt: config.initialUpdatedAt || null,
        timer: null,
        visibilityHandler: null,

        async init() {
            await this.refresh();

            this.startPolling();
            this.visibilityHandler = () => {
                if (document.hidden) {
                    this.stopPolling();
                } else {
                    this.refresh().finally(() => this.startPolling());
                }
            };
            document.addEventListener('visibilitychange', this.visibilityHandler);
        },

        destroy() {
            this.stopPolling();
            if (this.visibilityHandler) {
                document.removeEventListener('visibilitychange', this.visibilityHandler);
            }
        },

        async refresh() {
            if (this.fetching) {
                return;
            }

            this.fetching = true;

            try {
                const response = await fetch(this.url, {
                    headers: { Accept: 'application/json' },
                    cache: 'no-store',
                });

                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                const payload = await response.json();
                this.$store.stock.hydrate(payload);
                this.lastUpdatedAt = payload.updated_at;
                this.failed = false;
            } catch {
                this.failed = true;
            } finally {
                this.fetching = false;
                this.loading = false;
            }
        },

        startPolling() {
            this.stopPolling();
            this.timer = setInterval(() => {
                if (!document.hidden) {
                    this.refresh();
                }
            }, 30000);
        },

        stopPolling() {
            if (this.timer) {
                clearInterval(this.timer);
                this.timer = null;
            }
        },

        get updatedLabel() {
            const value = this.lastUpdatedAt || this.$store.stock.updatedAt;
            if (!value) {
                return '—';
            }

            return new Intl.DateTimeFormat('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                timeZone: 'Asia/Jakarta',
            }).format(new Date(value));
        },
    }));
});

// Helper global buat ngubah angka jadi format Rupiah.
window.formatRupiah = function (amount) {
    const n = Math.round(Number(amount || 0));
    return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
};

Alpine.start();
