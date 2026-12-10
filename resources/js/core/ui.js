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

    const MONTH_NAMES = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
    const SHORT_MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    const pad2 = n => String(n).padStart(2, '0');
    const todayIso = () => {
        const now = new Date();
        return `${now.getFullYear()}-${pad2(now.getMonth() + 1)}-${pad2(now.getDate())}`;
    };

    Alpine.data('uiDatePicker', (config = {}) => ({
        open: false,
        mode: config.mode === 'datetime' ? 'datetime' : 'date',
        min: config.min || '',
        max: config.max || '',
        required: Boolean(config.required),
        value: '',
        disabled: false,
        viewMode: 'days',
        viewYear: new Date().getFullYear(),
        viewMonth: new Date().getMonth(),
        yearPageStart: Math.floor(new Date().getFullYear() / 12) * 12,
        timeHour12: 9,
        timeMinute: 0,
        timePeriod: 'AM',
        modelName: null,
        observer: null,
        resetHandler: null,
        syncOverlay,
        init() {
            this.sync();
            this.observer = new MutationObserver(() => this.syncFromModel());
            this.observer.observe(this.$refs.native, { attributes: true });
            this.resetHandler = () => this.$nextTick(() => this.sync());
            this.$refs.native.form?.addEventListener('reset', this.resetHandler);
            const model = Array.from(this.$refs.native.attributes).find(attr => attr.name.startsWith('wire:model'));
            this.modelName = model?.value ?? null;
            if (model) this.$watch('$wire.' + model.value, () => this.$nextTick(() => this.syncFromModel()));
            const alpineModel = this.$refs.native.getAttribute('x-model');
            if (alpineModel) this.$watch(alpineModel, () => this.$nextTick(() => this.sync()));
            this.$nextTick(() => this.syncFromModel());
        },
        destroy() {
            this.observer?.disconnect();
            this.$refs.native.form?.removeEventListener('reset', this.resetHandler);
        },
        sync() {
            const native = this.$refs.native;
            this.value = native.value || '';
            this.disabled = native.disabled;
            if (native.min) this.min = native.min.slice(0, 10);
            if (native.max) this.max = native.max.slice(0, 10);
            this.parseValueIntoView();
            if (this.disabled) this.close();
        },
        syncFromModel() {
            if (this.modelName) {
                const val = this.$wire.$get(this.modelName);
                if (val !== undefined) this.$refs.native.value = val ?? '';
            }
            this.sync();
        },
        parseValueIntoView() {
            const datePart = this.selectedDate;
            if (/^\d{4}-\d{2}-\d{2}$/.test(datePart)) {
                const [y, m] = datePart.split('-').map(Number);
                this.viewYear = y;
                this.viewMonth = m - 1;
            }
            if (this.mode === 'datetime' && this.value.includes('T')) {
                const timePart = this.value.split('T')[1] || '';
                const [hStr, mStr] = timePart.split(':');
                const h24 = parseInt(hStr, 10);
                const mins = parseInt(mStr, 10);
                if (!Number.isNaN(h24)) {
                    this.timePeriod = h24 >= 12 ? 'PM' : 'AM';
                    this.timeHour12 = h24 % 12 === 0 ? 12 : h24 % 12;
                }
                if (!Number.isNaN(mins)) {
                    this.timeMinute = mins;
                }
            }
        },
        get selectedDate() {
            return this.value ? this.value.slice(0, 10) : '';
        },
        get monthLabel() {
            return MONTH_NAMES[this.viewMonth];
        },
        get yearRangeLabel() {
            return `${this.yearPageStart} – ${this.yearPageStart + 11}`;
        },
        get monthOptions() {
            const minYm = this.min ? this.min.slice(0, 7) : '';
            const maxYm = this.max ? this.max.slice(0, 7) : '';
            return SHORT_MONTHS.map((label, index) => {
                const ym = `${this.viewYear}-${pad2(index + 1)}`;
                const disabled = (minYm && ym < minYm) || (maxYm && ym > maxYm);
                return {
                    index,
                    label,
                    isSelected: index === this.viewMonth,
                    disabled: Boolean(disabled),
                };
            });
        },
        get yearOptions() {
            const minYear = this.min ? parseInt(this.min.slice(0, 4), 10) : null;
            const maxYear = this.max ? parseInt(this.max.slice(0, 4), 10) : null;
            const years = [];
            for (let y = this.yearPageStart; y < this.yearPageStart + 12; y++) {
                const disabled = (minYear !== null && y < minYear) || (maxYear !== null && y > maxYear);
                years.push({
                    year: y,
                    isSelected: y === this.viewYear,
                    disabled,
                });
            }
            return years;
        },
        get displayValue() {
            const datePart = this.selectedDate;
            if (!/^\d{4}-\d{2}-\d{2}$/.test(datePart)) return '';
            const [y, m, d] = datePart.split('-').map(Number);
            const formattedDate = `${SHORT_MONTHS[m - 1]} ${d}, ${y}`;
            if (this.mode !== 'datetime') return formattedDate;
            return `${formattedDate} · ${pad2(this.timeHour12)}:${pad2(this.timeMinute)} ${this.timePeriod}`;
        },
        get calendarCells() {
            const firstDow = new Date(this.viewYear, this.viewMonth, 1).getDay();
            const daysInMonth = new Date(this.viewYear, this.viewMonth + 1, 0).getDate();
            const today = todayIso();
            const cells = [];
            for (let i = 0; i < firstDow; i++) cells.push(null);
            for (let day = 1; day <= daysInMonth; day++) {
                const iso = `${this.viewYear}-${pad2(this.viewMonth + 1)}-${pad2(day)}`;
                const disabled = (this.min && iso < this.min) || (this.max && iso > this.max);
                cells.push({
                    iso,
                    day,
                    isToday: iso === today,
                    isSelected: iso === this.selectedDate,
                    disabled: Boolean(disabled),
                });
            }
            while (cells.length % 7 !== 0) cells.push(null);
            return cells;
        },
        toggle() {
            this.sync();
            if (this.disabled) return;
            this.open = !this.open;
            if (this.open) this.$dispatch('ui-date-open', { id: this.$refs.native.id });
        },
        close(focus = false) {
            this.open = false;
            this.viewMode = 'days';
            if (focus) this.$refs.trigger?.focus();
        },
        toggleMonths() {
            this.viewMode = this.viewMode === 'months' ? 'days' : 'months';
        },
        toggleYears() {
            this.yearPageStart = Math.floor(this.viewYear / 12) * 12;
            this.viewMode = this.viewMode === 'years' ? 'days' : 'years';
        },
        selectMonth(monthIndex) {
            this.viewMonth = monthIndex;
            this.viewMode = 'days';
        },
        selectYear(year) {
            this.viewYear = year;
            this.viewMode = 'days';
        },
        stepPrev() {
            if (this.viewMode === 'years') {
                this.yearPageStart -= 12;
            } else if (this.viewMode === 'months') {
                this.viewYear -= 1;
            } else {
                this.prevMonth();
            }
        },
        stepNext() {
            if (this.viewMode === 'years') {
                this.yearPageStart += 12;
            } else if (this.viewMode === 'months') {
                this.viewYear += 1;
            } else {
                this.nextMonth();
            }
        },
        prevMonth() {
            if (this.viewMonth === 0) {
                this.viewMonth = 11;
                this.viewYear -= 1;
            } else {
                this.viewMonth -= 1;
            }
        },
        nextMonth() {
            if (this.viewMonth === 11) {
                this.viewMonth = 0;
                this.viewYear += 1;
            } else {
                this.viewMonth += 1;
            }
        },
        commit(newValue) {
            const native = this.$refs.native;
            if (native.disabled) return;
            const changed = native.value !== newValue;
            native.value = newValue;
            this.value = newValue;
            if (changed) {
                native.dispatchEvent(new Event('input', { bubbles: true }));
                native.dispatchEvent(new Event('change', { bubbles: true }));
            }
        },
        buildDateTime(dateIso) {
            let h24 = this.timeHour12 % 12;
            if (this.timePeriod === 'PM') h24 += 12;
            return `${dateIso}T${pad2(h24)}:${pad2(this.timeMinute)}`;
        },
        selectDay(cell) {
            if (!cell || cell.disabled) return;
            if (this.mode === 'datetime') {
                this.commit(this.buildDateTime(cell.iso));
            } else {
                this.commit(cell.iso);
                this.close(true);
            }
        },
        updateTime() {
            const baseDate = /^\d{4}-\d{2}-\d{2}$/.test(this.selectedDate) ? this.selectedDate : todayIso();
            this.commit(this.buildDateTime(baseDate));
        },
        setHour(h) {
            this.timeHour12 = Number(h);
            this.updateTime();
        },
        setMinute(m) {
            this.timeMinute = Number(m);
            this.updateTime();
        },
        setPeriod(p) {
            this.timePeriod = p;
            this.updateTime();
        },
        selectToday() {
            const iso = todayIso();
            if ((this.min && iso < this.min) || (this.max && iso > this.max)) return;
            const now = new Date();
            this.viewYear = now.getFullYear();
            this.viewMonth = now.getMonth();
            if (this.mode === 'datetime') {
                this.timePeriod = now.getHours() >= 12 ? 'PM' : 'AM';
                this.timeHour12 = now.getHours() % 12 === 0 ? 12 : now.getHours() % 12;
                this.timeMinute = now.getMinutes();
                this.commit(this.buildDateTime(iso));
            } else {
                this.commit(iso);
                this.close(true);
            }
        },
        clear() {
            if (this.required) return;
            this.commit('');
            this.close(true);
        },
    }));
}
