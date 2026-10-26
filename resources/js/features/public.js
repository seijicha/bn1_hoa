export function registerPublicComponents(Alpine) {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let seen = reducedMotion;
    try { seen ||= sessionStorage.getItem('bn1_hero_intro_seen') === 'true'; } catch {}
    Alpine.store('publicIntro', { active: !seen && Boolean(document.querySelector('[data-hero-section]')) });

    Alpine.data('publicHero', () => ({
        paused: reducedMotion,
        timer: null,
        init() {
            this.timer = setTimeout(() => this.finishIntro(), 5000);
            if (!reducedMotion) this.$refs.video.play().catch(() => { this.paused = true; });
        },
        finishIntro() {
            this.$store.publicIntro.active = false;
            clearTimeout(this.timer);
            try { sessionStorage.setItem('bn1_hero_intro_seen', 'true'); } catch {}
        },
        toggleVideo() {
            this.finishIntro();
            if (this.$refs.video.paused) {
                this.$refs.video.play().then(() => { this.paused = false; }).catch(() => { this.paused = true; });
            } else {
                this.$refs.video.pause();
                this.paused = true;
            }
        },
        destroy() { clearTimeout(this.timer); },
    }));

    Alpine.data('publicRental', facilities => ({
        facilities,
        facility: Object.keys(facilities)[0],
        date: '',
        duration: '4 hours',
        slot: '6:00 AM',
        init() { this.date = this.$root.querySelector('#rentalDateInput').value; },
        get headline() {
            return `${this.facilities[this.facility].name} · ${this.date || 'Choose a date'} · ${this.duration} · ${this.slot}`;
        },
        chooseFacility(key) {
            if (!this.facilities[key]) return;
            this.facility = key;
            this.$nextTick(() => {
                this.$root.querySelector('#reservation-checker').scrollIntoView({ behavior: reducedMotion ? 'instant' : 'smooth', block: 'start' });
                this.$root.querySelector('#rentalFacilitySelect-trigger').focus({ preventScroll: true });
            });
        },
    }));
}
