export function registerCommonComponents(Alpine) {
    Alpine.data('searchFilterForm', () => ({
        submit() { this.$el.requestSubmit(); },
        search(event) {
            if (event.target.matches('input[type="text"], input[type="search"]')) this.submit();
        },
    }));

    Alpine.data('paginationControls', (pageName = 'page') => ({
        changeSize(event) {
            if (!event.target.matches('[name="pagination_per_page"]')) return;
            const size = Number(event.target.value);
            if (![10, 15, 25, 50, 100].includes(size)) return;
            const url = new URL(window.location.href);
            url.searchParams.set('per_page', String(size));
            url.searchParams.set(pageName, '1');
            window.location.assign(url.toString());
        },
    }));

    Alpine.data('commonAccordion', (initialOpen = false, exclusive = true) => ({
        open: initialOpen,
        toggle() {
            this.open = !this.open;
            if (this.open && exclusive) {
                this.$dispatch('common-accordion-open', { id: this.$root.id, group: this.$root.dataset.accordionGroup });
            }
        },
        navigate(event) {
            if (!event.target.matches('[data-accordion-trigger]') || !['ArrowDown', 'ArrowUp', 'Home', 'End'].includes(event.key)) return;
            event.preventDefault();
            const triggers = Array.from(document.querySelectorAll('[data-alpine-accordion]'))
                .filter(item => item.dataset.accordionGroup === this.$root.dataset.accordionGroup)
                .map(item => item.querySelector('[data-accordion-trigger]'));
            const index = triggers.indexOf(event.target);
            const next = event.key === 'Home' ? 0 : event.key === 'End' ? triggers.length - 1
                : (index + (event.key === 'ArrowDown' ? 1 : -1) + triggers.length) % triggers.length;
            triggers[next]?.focus();
        },
    }));

    Alpine.data('commonFilterPill', (initialActive = false) => ({
        active: initialActive,
        choose() {
            const group = this.$el.closest('[data-filter-group]');
            if (!group) {
                this.active = !this.active;
                return;
            }
            group.querySelectorAll('[data-alpine-filter-pill]').forEach(pill => {
                pill.dispatchEvent(new CustomEvent('common-pill-state', { detail: { active: pill === this.$el } }));
            });
        },
    }));
}
