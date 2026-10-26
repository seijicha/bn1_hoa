export function registerUiComponents(Alpine) {
    const syncOverlay = (element, open) => Alpine.nextTick(() => {
        if (!element.isConnected) return;
        if (open) element.showPopover?.();
        else element.hidePopover?.();
    });

    Alpine.data('uiSelect', () => ({
        open: false,
        value: '',
        label: '',
        disabled: false,
        menuWidth: 0,
        observer: null,
        resetHandler: null,
        modelName: null,
        search: '',
        searchTimer: null,
        syncOverlay,
        init() {
            this.sync();
            this.observer = new MutationObserver(() => this.syncFromModel());
            this.observer.observe(this.$refs.native, { attributes: true, childList: true, subtree: true });
            this.resetHandler = () => this.$nextTick(() => this.sync());
            this.$refs.native.form?.addEventListener('reset', this.resetHandler);
            const model = Array.from(this.$refs.native.attributes).find(attribute => attribute.name.startsWith('wire:model'));
            this.modelName = model?.value ?? null;
            if (model) this.$watch('$wire.' + model.value, () => this.$nextTick(() => this.syncFromModel()));
            const alpineModel = this.$refs.native.getAttribute('x-model');
            if (alpineModel) this.$watch(alpineModel, () => this.$nextTick(() => this.sync()));
            this.$nextTick(() => this.syncFromModel());
        },
        destroy() {
            this.observer?.disconnect();
            this.$refs.native.form?.removeEventListener('reset', this.resetHandler);
            clearTimeout(this.searchTimer);
        },
        sync() {
            const native = this.$refs.native;
            this.value = native.value;
            this.label = native.selectedOptions[0]?.textContent.trim() || this.$refs.trigger.dataset.placeholder;
            this.disabled = native.disabled;
            this.menuWidth = this.$refs.trigger.offsetWidth;
            if (this.disabled) this.close();
        },
        syncFromModel() {
            if (this.modelName) {
                const value = this.$wire.$get(this.modelName);
                if (value !== undefined) this.$refs.native.value = value ?? '';
            }
            this.sync();
        },
        toggle() {
            this.sync();
            if (this.$refs.native.disabled) return;
            this.open = !this.open;
            if (this.open) this.$dispatch('ui-select-open', { id: this.$refs.native.id });
        },
        close(focus = false) {
            this.open = false;
            if (focus) this.$refs.trigger.focus();
        },
        choose(value) {
            const native = this.$refs.native;
            const option = Array.from(native.options).find(option => option.value === value);
            if (native.disabled || !option || option.disabled) return;
            const changed = native.value !== value;
            native.value = value;
            this.sync();
            this.close(true);
            if (changed) {
                native.dispatchEvent(new Event('input', { bubbles: true }));
                native.dispatchEvent(new Event('change', { bubbles: true }));
            }
        },
        navigate(event) {
            if (event.key === 'Escape') {
                if (this.open) {
                    event.preventDefault();
                    event.stopPropagation();
                    this.close(true);
                }
                return;
            }
            if (event.key === 'Tab') {
                this.close();
                return;
            }
            if (this.disabled || event.altKey || event.ctrlKey || event.metaKey) return;
            const options = Array.from(this.$refs.menu.querySelectorAll('[data-custom-select-option]:not([aria-disabled="true"])'));
            if (event.key.length === 1 && event.key !== ' ') {
                event.preventDefault();
                this.search += event.key.toLocaleLowerCase();
                clearTimeout(this.searchTimer);
                this.searchTimer = setTimeout(() => { this.search = ''; }, 500);
                if (!this.open) this.toggle();
                const match = options.find(option => option.dataset.label.toLocaleLowerCase().startsWith(this.search));
                if (match) this.$nextTick(() => { this.$refs.menu.showPopover?.(); match.focus(); });
                return;
            }
            if (!['ArrowDown', 'ArrowUp', 'Home', 'End', 'Enter', ' '].includes(event.key)) return;
            event.preventDefault();
            if (!options.length) return;
            if (!this.open || event.target === this.$refs.trigger) {
                if (!this.open) this.toggle();
                const target = event.key === 'Home' ? options[0] : event.key === 'End' ? options.at(-1)
                    : options.find(option => option.dataset.value === this.value) || options[0];
                this.$nextTick(() => { this.$refs.menu.showPopover?.(); target.focus(); });
                return;
            }
            const index = options.indexOf(document.activeElement);
            if (event.key === 'Enter' || event.key === ' ') {
                if (index >= 0) this.choose(options[index].dataset.value);
                return;
            }
            const next = event.key === 'Home' ? 0 : event.key === 'End' ? options.length - 1
                : (index + (event.key === 'ArrowDown' ? 1 : -1) + options.length) % options.length;
            options[next].focus();
        },
    }));

    Alpine.data('uiDropdown', (initialOpen = false, nav = false, active = false) => ({
        open: initialOpen,
        syncOverlay,
        init() {
            if (!nav) {
                this.$nextTick(() => {
                    this.syncTrigger();
                    this.$watch('open', () => this.syncTrigger());
                });
                return;
            }
            try {
                const cookie = document.cookie.split('; ').find(item => item.startsWith('bn1_hoa_sidebar_state='));
                const state = cookie ? JSON.parse(decodeURIComponent(cookie.split('=').slice(1).join('='))) : {};
                this.open = active || (state[this.$root.dataset.navId] ?? initialOpen);
            } catch { this.open = active || initialOpen; }
        },
        trigger() {
            return this.$refs.trigger.matches('button, a, [tabindex]') ? this.$refs.trigger
                : this.$refs.trigger.querySelector('button, a, [tabindex]');
        },
        syncTrigger() {
            const trigger = this.trigger();
            trigger?.setAttribute('aria-expanded', String(this.open));
            trigger?.setAttribute('aria-controls', this.$refs.menu.id);
        },
        toggle() {
            if (!nav && this.trigger()?.matches(':disabled, [aria-disabled="true"]')) return;
            this.open = !this.open;
            if (nav) {
                try {
                    const cookie = document.cookie.split('; ').find(item => item.startsWith('bn1_hoa_sidebar_state='));
                    const state = cookie ? JSON.parse(decodeURIComponent(cookie.split('=').slice(1).join('='))) : {};
                    state[this.$root.dataset.navId] = this.open;
                    document.cookie = `bn1_hoa_sidebar_state=${encodeURIComponent(JSON.stringify(state))};path=/;max-age=31536000;SameSite=Lax`;
                } catch { /* Cookie storage is optional. */ }
            } else if (this.open) {
                this.$dispatch('ui-dropdown-open', { id: this.$id('dropdown') });
            }
        },
        close(focus = false) {
            if (nav) return;
            this.open = false;
            if (focus) this.trigger()?.focus();
        },
        navigate(event) {
            if (nav) return;
            if (event.key === 'Escape' && this.open) {
                event.preventDefault();
                event.stopPropagation();
                this.close(true);
                return;
            }
            if (event.key === 'Tab') {
                // Keep native tab order, then dismiss once focus leaves the disclosure.
                setTimeout(() => { if (!this.$el.contains(document.activeElement)) this.close(); }, 0);
                return;
            }
            if (!['ArrowDown', 'ArrowUp', 'Home', 'End'].includes(event.key)
                || event.target.matches('input, textarea, select')) return;
            event.preventDefault();
            const items = Array.from(this.$refs.menu.querySelectorAll('a[href], button:not(:disabled), [tabindex="0"]'))
                .filter(item => item.getAttribute('aria-disabled') !== 'true' && !item.closest('[hidden]'));
            if (!items.length) return;
            const wasOpen = this.open;
            if (!wasOpen) this.toggle();
            const index = items.indexOf(document.activeElement);
            const next = event.key === 'Home' ? 0 : event.key === 'End' ? items.length - 1
                : !wasOpen || index < 0 ? (event.key === 'ArrowUp' ? items.length - 1 : 0)
                : (index + (event.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length;
            this.$nextTick(() => { this.$refs.menu.showPopover?.(); items[next].focus(); });
        },
    }));

    Alpine.data('uiTooltip', () => ({
        open: false,
        trigger: null,
        previousDescription: null,
        syncOverlay,
        init() {
            this.$nextTick(() => {
                this.trigger = this.$el.querySelector('button, a[href], input, [tabindex]');
                if (!this.trigger || !this.$refs.tip) return;
                this.previousDescription = this.trigger.getAttribute('aria-describedby');
                this.trigger.setAttribute('aria-describedby', [this.previousDescription, this.$refs.tip.id].filter(Boolean).join(' '));
            });
        },
        destroy() {
            if (!this.trigger) return;
            if (this.previousDescription) this.trigger.setAttribute('aria-describedby', this.previousDescription);
            else this.trigger.removeAttribute('aria-describedby');
        },
    }));

    const openModals = new Set();
    let previousOverflow = '';
    let lastClosedOpener = null;
    const releaseScroll = modal => {
        openModals.delete(modal);
        if (!openModals.size) document.body.style.overflow = previousOverflow;
    };

    Alpine.data('uiModal', () => ({
        open: false,
        returnFocus: null,
        destroy() {
            if (this.open) releaseScroll(this.$el);
        },
        show() {
            if (this.open) return;
            const active = document.activeElement;
            const activeModal = active?.closest?.('[data-ui-modal]');
            this.returnFocus = activeModal && !openModals.has(activeModal) ? lastClosedOpener : active;
            if (!openModals.size) previousOverflow = document.body.style.overflow;
            openModals.add(this.$el);
            document.body.style.overflow = 'hidden';
            this.open = true;
            this.$nextTick(() => { if (this.open) this.$focus.first(); });
        },
        close() {
            if (!this.open) return;
            this.open = false;
            lastClosedOpener = this.returnFocus;
            releaseScroll(this.$el);
            this.$dispatch('ui-overlays-close');
            this.$nextTick(() => {
                if (!openModals.size && this.returnFocus?.isConnected) this.returnFocus.focus();
            });
        },
    }));
}
