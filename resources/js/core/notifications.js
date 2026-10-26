export function registerNotificationComponents(Alpine) {
    Alpine.data('uiNotifications', (initial = []) => ({
        items: [],
        sequence: 0,
        timers: new Map(),
        init() { initial.forEach(item => this.add(item)); },
        destroy() {
            this.timers.forEach(timer => clearTimeout(timer));
            this.timers.clear();
        },
        normalizeAction(action) {
            if (!action || typeof action.label !== 'string') return null;
            const submit = Boolean(action.action);
            const destination = submit ? action.action : action.url;
            if (typeof destination !== 'string' || !destination.trim()) return null;
            try {
                const url = new URL(destination, window.location.href);
                if (!['http:', 'https:', 'mailto:', 'tel:'].includes(url.protocol)) return null;
                const method = String(action.method || 'POST').toUpperCase();
                if (submit && (url.origin !== window.location.origin || !['POST', 'PUT', 'PATCH', 'DELETE'].includes(method))) return null;
                return { label: action.label.slice(0, 100), href: url.href, submit, method, newTab: !submit && Boolean(action.openUrlInNewTab) };
            } catch { return null; }
        },
        add(payload) {
            if (!payload || typeof payload.message !== 'string' || !payload.message.trim()) return;
            const type = ['success', 'error', 'warning', 'info'].includes(payload.type) ? payload.type : 'info';
            const requestedDuration = Number(payload.duration ?? (type === 'error' || type === 'warning' ? 0 : 6000));
            const duration = Number.isFinite(requestedDuration) ? Math.min(60000, Math.max(0, requestedDuration)) : 6000;
            const item = {
                id: ++this.sequence,
                type,
                title: typeof payload.title === 'string' && payload.title.trim() ? payload.title.slice(0, 200) : ({ success: 'Success', error: 'Error', warning: 'Warning', info: 'Notification' })[type],
                message: payload.message.slice(0, 4000),
                remaining: duration,
                expiresAt: 0,
                actions: (Array.isArray(payload.actions) ? payload.actions : []).map(action => this.normalizeAction(action)).filter(Boolean).slice(0, 3),
            };
            while (this.items.length >= 5) this.dismiss(this.items[0].id);
            this.items.push(item);
            this.resume(item.id);
        },
        dismiss(id, returnFocus = false) {
            clearTimeout(this.timers.get(id));
            this.timers.delete(id);
            this.items = this.items.filter(item => item.id !== id);
            if (returnFocus) this.$nextTick(() => {
                (this.$el.querySelector('[data-notification-dismiss]') || document.querySelector('main'))?.focus();
            });
        },
        pause(id) {
            const item = this.items.find(item => item.id === id);
            if (!item || !this.timers.has(id)) return;
            item.remaining = Math.max(1, item.expiresAt - Date.now());
            clearTimeout(this.timers.get(id));
            this.timers.delete(id);
        },
        resume(id, interacting = false) {
            const item = this.items.find(item => item.id === id);
            if (!item || interacting || !item.remaining || this.timers.has(id)) return;
            item.expiresAt = Date.now() + item.remaining;
            this.timers.set(id, setTimeout(() => this.dismiss(id), item.remaining));
        },
    }));
}
