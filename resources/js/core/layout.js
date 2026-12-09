export function registerLayoutComponents(Alpine) {
    Alpine.data('layoutShell', () => ({
        sidebarOpen: false,
        desktop: typeof window !== 'undefined' && Boolean(window.matchMedia?.('(min-width: 64rem)')?.matches),
        trigger: null,
        media: null,
        onBreakpoint: null,
        init() {
            this.media = window.matchMedia('(min-width: 64rem)');
            this.desktop = this.media.matches;
            this.onBreakpoint = event => {
                this.desktop = event.matches;
                this.closeSidebar(false);
            };
            this.media.addEventListener('change', this.onBreakpoint);
        },
        openSidebar(event) {
            if (this.desktop) return;
            this.trigger = event.currentTarget;
            this.sidebarOpen = true;
            this.$nextTick(() => this.$refs.sidebar.querySelector('[data-sidebar-close]').focus());
        },
        closeSidebar(returnFocus = true) {
            const wasOpen = this.sidebarOpen;
            this.sidebarOpen = false;
            if (!wasOpen) return;
            this.$dispatch('ui-overlays-close');
            if (returnFocus && !this.desktop) this.$nextTick(() => this.trigger?.focus());
        },
        destroy() { this.media?.removeEventListener('change', this.onBreakpoint); },
    }));

    Alpine.data('publicNav', () => ({
        open: false,
        scrolled: false,
        media: null,
        onBreakpoint: null,
        onScroll: null,
        init() {
            this.media = window.matchMedia('(min-width: 64rem)');
            this.onBreakpoint = event => { if (event.matches) this.close(); };
            this.media.addEventListener('change', this.onBreakpoint);
            this.onScroll = () => { this.scrolled = (window.scrollY || 0) > 8; };
            this.onScroll();
            window.addEventListener?.('scroll', this.onScroll, { passive: true });
        },
        close(returnFocus = false) {
            const wasOpen = this.open;
            this.open = false;
            if (wasOpen && returnFocus) this.$refs.toggle.focus();
        },
        destroy() {
            this.media?.removeEventListener('change', this.onBreakpoint);
            if (this.onScroll) {
                window.removeEventListener?.('scroll', this.onScroll);
                this.onScroll = null;
            }
        },
    }));

    Alpine.data('layoutClock', () => ({
        date: '',
        time: '',
        iso: '',
        timer: null,
        init() {
            this.update();
            this.timer = setInterval(() => this.update(), 1000);
        },
        update() {
            const now = new Date();
            this.iso = now.toISOString();
            this.date = new Intl.DateTimeFormat('en-PH', { timeZone: 'Asia/Manila', month: 'short', day: 'numeric', year: 'numeric' }).format(now);
            this.time = new Intl.DateTimeFormat('en-PH', { timeZone: 'Asia/Manila', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true }).format(now);
        },
        destroy() { clearInterval(this.timer); },
    }));
}
