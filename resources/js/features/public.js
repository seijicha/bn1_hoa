export function registerPublicComponents(Alpine) {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isReload = window.performance?.getEntriesByType?.('navigation')?.[0]?.type === 'reload';
    let seen = reducedMotion || isReload;
    try { seen ||= sessionStorage.getItem('bn1_hero_intro_seen') === 'true'; } catch {}
    const hasHero = Boolean(document.querySelector('[data-hero-section]'));
    Alpine.store('publicIntro', {
        active: !seen && hasHero,
        transitioning: !seen && hasHero,
    });

    Alpine.data('publicHero', () => ({
        paused: reducedMotion,
        videoReady: seen || reducedMotion,
        timer: null,
        fallbackTimer: null,
        init() {
            if (this.$store.publicIntro.active) {
                try { sessionStorage.setItem('bn1_hero_intro_seen', 'true'); } catch {}
                window.scrollTo({ top: 0, behavior: 'instant' });
            }
            const startShowcase = () => {
                this.videoReady = true;
                clearTimeout(this.fallbackTimer);
                if (!this.timer && this.$store.publicIntro.active) {
                    this.timer = setTimeout(() => this.finishIntro(), 5000);
                }
            };
            if (!reducedMotion) {
                if (this.$refs.video.readyState >= 2) {
                    requestAnimationFrame(() => startShowcase());
                } else {
                    this.$refs.video.addEventListener('loadeddata', startShowcase, { once: true });
                    this.$refs.video.addEventListener('canplay', startShowcase, { once: true });
                    this.$refs.video.addEventListener('playing', startShowcase, { once: true });
                    this.$refs.video.addEventListener('error', startShowcase, { once: true });
                    this.fallbackTimer = setTimeout(startShowcase, 2500);
                }
                this.$refs.video.play().catch(() => {
                    this.paused = true;
                    startShowcase();
                });
            } else {
                this.finishIntro();
            }
        },
        finishIntro() {
            this.videoReady = true;
            this.$store.publicIntro.active = false;
            clearTimeout(this.timer);
            clearTimeout(this.fallbackTimer);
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
        destroy() {
            clearTimeout(this.timer);
            clearTimeout(this.fallbackTimer);
        },
    }));

    Alpine.data('publicRental', facilities => ({
        facilities,
        facility: Object.keys(facilities)[0],
        date: '',
        duration: '4 hours',
        slot: '6:00 AM',
        previewPulse: false,
        _pulseTimer: null,
        init() {
            this.date = this.$root?.querySelector?.('#rentalDateInput')?.value ?? '';
            ['facility', 'date', 'duration', 'slot'].forEach(prop => {
                this.$watch?.(prop, () => this.pulsePreview());
            });
        },
        pulsePreview() {
            if (reducedMotion) return;
            this.previewPulse = true;
            clearTimeout(this._pulseTimer);
            this._pulseTimer = setTimeout(() => {
                this.previewPulse = false;
            }, 600);
        },
        get headline() {
            return `${this.facilities[this.facility].name} · ${this.date || 'Choose a date'} · ${this.duration} · ${this.slot}`;
        },
        chooseFacility(key) {
            if (!this.facilities[key]) return;
            this.facility = key;
            this.pulsePreview();
            this.$nextTick?.(() => {
                const selectEl = this.$root?.querySelector?.('#rentalFacilitySelect') ?? document.getElementById('rentalFacilitySelect');
                if (selectEl) {
                    selectEl.value = key;
                    selectEl.dispatchEvent(new Event('change', { bubbles: true }));
                }
                const target = this.$root?.querySelector?.('#reservation-checker') ?? document.getElementById('reservation-checker');
                target?.scrollIntoView({ behavior: reducedMotion ? 'instant' : 'smooth', block: 'start' });
                const trigger = this.$root?.querySelector?.('#rentalFacilitySelect-trigger') ?? document.getElementById('rentalFacilitySelect-trigger');
                trigger?.focus({ preventScroll: true });
            });
        },
        destroy() {
            clearTimeout(this._pulseTimer);
            this._pulseTimer = null;
        },
    }));

    Alpine.data('publicRegister', (initialStep = 1) => ({
        step: Number(initialStep) || 1,
        totalSteps: 3,
        validateStep(stepNumber) {
            const container = this.$root.querySelector(`[data-register-step="${stepNumber}"]`);
            if (!container) return true;
            const controls = container.querySelectorAll('input, select, textarea');
            for (const control of controls) {
                if (!control.checkValidity()) {
                    if (this.step !== stepNumber) {
                        this.step = stepNumber;
                        this.$nextTick(() => control.reportValidity());
                    } else {
                        control.reportValidity();
                    }
                    return false;
                }
            }
            return true;
        },
        nextStep() {
            if (this.step < this.totalSteps && this.validateStep(this.step)) {
                this.step += 1;
                this.focusCurrentStep();
            }
        },
        prevStep() {
            if (this.step > 1) {
                this.step -= 1;
                this.focusCurrentStep();
            }
        },
        goToStep(target) {
            if (target === this.step || target < 1 || target > this.totalSteps) return;
            if (target < this.step) {
                this.step = target;
                this.focusCurrentStep();
                return;
            }
            for (let s = this.step; s < target; s += 1) {
                if (!this.validateStep(s)) return;
            }
            this.step = target;
            this.focusCurrentStep();
        },
        focusCurrentStep() {
            this.$nextTick(() => {
                const container = this.$root.querySelector(`[data-register-step="${this.step}"]`);
                const firstControl = container?.querySelector('input:not([type="hidden"]), button[data-custom-select-trigger], select, textarea');
                firstControl?.focus({ preventScroll: true });
            });
        },
        handleSubmit(event) {
            for (let s = 1; s <= this.totalSteps; s += 1) {
                if (!this.validateStep(s)) {
                    event.preventDefault();
                    return;
                }
            }
        },
    }));

    Alpine.data('aboutScrollytelling', (totalChapters = 6) => ({
        activeChapter: 0,
        totalChapters: Number(totalChapters) || 6,
        chronicleProgress: 0,
        activeCharter: 'vision',
        activeTier: 'executive',
        interactive: false,
        reducedMotion: false,
        _observers: [],
        _onScroll: null,
        _rafId: null,
        init() {
            this.reducedMotion = Boolean(window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches);
            this.interactive = !this.reducedMotion;
            this.updateProgress();

            if (typeof IntersectionObserver === 'function') {
                const steps = Array.from(this.$root?.querySelectorAll?.('[data-chronicle-step]') ?? []);
                if (steps.length > 0) {
                    const stepObserver = new IntersectionObserver(entries => {
                        const visible = entries
                            .filter(entry => entry.isIntersecting)
                            .sort((a, b) => b.intersectionRatio - a.intersectionRatio);
                        if (visible.length > 0) {
                            const next = Number(visible[0].target.dataset.chronicleStep);
                            if (!Number.isNaN(next)) {
                                this.activeChapter = Math.min(Math.max(next, 0), this.totalChapters - 1);
                            }
                        }
                    }, { rootMargin: '-32% 0px -48% 0px', threshold: [0, 0.25, 0.5] });
                    steps.forEach(step => stepObserver.observe(step));
                    this._observers.push(stepObserver);
                }

                const stanzas = Array.from(this.$root?.querySelectorAll?.('[data-charter-stanza]') ?? []);
                if (stanzas.length > 0) {
                    const charterObserver = new IntersectionObserver(entries => {
                        const visible = entries
                            .filter(entry => entry.isIntersecting)
                            .sort((a, b) => b.intersectionRatio - a.intersectionRatio);
                        if (visible.length > 0) {
                            const stanza = visible[0].target.dataset.charterStanza;
                            if (stanza) {
                                this.activeCharter = stanza;
                            }
                        }
                    }, { rootMargin: '-35% 0px -45% 0px', threshold: [0, 0.35] });
                    stanzas.forEach(stanza => charterObserver.observe(stanza));
                    this._observers.push(charterObserver);
                }

                const tiers = Array.from(this.$root?.querySelectorAll?.('[data-leadership-tier]') ?? []);
                if (tiers.length > 0) {
                    const tierObserver = new IntersectionObserver(entries => {
                        const visible = entries
                            .filter(entry => entry.isIntersecting)
                            .sort((a, b) => b.intersectionRatio - a.intersectionRatio);
                        if (visible.length > 0) {
                            const tier = visible[0].target.dataset.leadershipTier;
                            if (tier) {
                                this.activeTier = tier;
                            }
                        }
                    }, { rootMargin: '-25% 0px -55% 0px', threshold: [0, 0.15] });
                    tiers.forEach(tier => tierObserver.observe(tier));
                    this._observers.push(tierObserver);
                }
            }

            this._onScroll = () => {
                if (this._rafId !== null) return;
                this._rafId = window.requestAnimationFrame(() => {
                    this._rafId = null;
                    this.updateProgress();
                });
            };
            window.addEventListener?.('scroll', this._onScroll, { passive: true });
            window.addEventListener?.('resize', this._onScroll, { passive: true });
        },
        updateProgress() {
            const track = this.$root?.querySelector?.('[data-chronicle-track]');
            if (!track || typeof track.getBoundingClientRect !== 'function') {
                this.chronicleProgress = Math.round(((this.activeChapter + 1) / Math.max(1, this.totalChapters)) * 100);
                return;
            }
            const rect = track.getBoundingClientRect();
            const viewportHeight = window.innerHeight || 800;
            const travel = Math.max(1, rect.height - viewportHeight * 0.25);
            const raw = ((viewportHeight * 0.45) - rect.top) / travel;
            this.chronicleProgress = Math.round(Math.min(1, Math.max(0, raw)) * 100);
        },
        spineFillClass() {
            const classes = ['h-1/6', 'h-2/6', 'h-3/6', 'h-4/6', 'h-5/6', 'h-full'];
            return classes[Math.min(Math.max(this.activeChapter, 0), classes.length - 1)];
        },
        jumpToChapter(index) {
            const next = Math.min(Math.max(Number(index) || 0, 0), this.totalChapters - 1);
            this.activeChapter = next;
            this.chronicleProgress = Math.round(((next + 1) / Math.max(1, this.totalChapters)) * 100);
            const target = this.$root?.querySelector?.(`[data-chronicle-step="${next}"]`);
            target?.scrollIntoView?.({ behavior: this.reducedMotion ? 'instant' : 'smooth', block: 'center' });
        },
        handleChapterKeydown(event, index) {
            let next = null;
            if (event.key === 'ArrowRight' || event.key === 'ArrowDown') {
                next = Math.min(index + 1, this.totalChapters - 1);
            } else if (event.key === 'ArrowLeft' || event.key === 'ArrowUp') {
                next = Math.max(index - 1, 0);
            } else if (event.key === 'Home') {
                next = 0;
            } else if (event.key === 'End') {
                next = this.totalChapters - 1;
            }
            if (next === null || next === index) return;
            event.preventDefault();
            this.jumpToChapter(next);
            const container = event.currentTarget?.closest?.('[data-chapter-nav]');
            container?.querySelector?.(`[data-chapter-button="${next}"]`)?.focus?.({ preventScroll: true });
        },
        jumpToSection(id, tier = null) {
            if (tier) {
                this.activeTier = tier;
            }
            const target = this.$root?.querySelector?.(`#${id}`) ?? document.getElementById?.(id);
            target?.scrollIntoView?.({ behavior: this.reducedMotion ? 'instant' : 'smooth', block: 'start' });
        },
        destroy() {
            this._observers.forEach(observer => observer.disconnect?.());
            this._observers = [];
            if (this._onScroll) {
                window.removeEventListener?.('scroll', this._onScroll);
                window.removeEventListener?.('resize', this._onScroll);
                this._onScroll = null;
            }
            if (this._rafId !== null) {
                window.cancelAnimationFrame?.(this._rafId);
                this._rafId = null;
            }
        },
    }));

    Alpine.data('publicScrollReveal', () => ({
        ready: false,
        revealed: false,
        _observer: null,
        init() {
            const prefersReduced = Boolean(window.matchMedia?.('(prefers-reduced-motion: reduce)')?.matches);
            if (prefersReduced || typeof IntersectionObserver !== 'function') {
                this.revealed = true;
                return;
            }
            this.ready = true;
            this._observer = new IntersectionObserver(entries => {
                if (entries.some(entry => entry.isIntersecting)) {
                    this.revealed = true;
                    this._observer?.disconnect();
                    this._observer = null;
                }
            }, { threshold: 0.2, rootMargin: '0px 0px -8% 0px' });
            if (this.$root) {
                this._observer.observe(this.$root);
            }
        },
        destroy() {
            this._observer?.disconnect?.();
            this._observer = null;
        },
    }));

    Alpine.data('publicCommunityMap', (locations = []) => ({
        locations,
        activeId: locations[0]?.id ?? 'hoa-office',
        mapType: 'm',
        zoom: locations[0]?.zoom ?? 17,
        loading: false,
        _loadTimer: null,
        get activeLocation() {
            return this.locations.find(loc => loc.id === this.activeId) ?? this.locations[0] ?? null;
        },
        get embedUrl() {
            const loc = this.activeLocation;
            if (!loc) return '';
            const params = new URLSearchParams({
                q: loc.query,
                t: this.mapType,
                z: String(this.zoom),
                ie: 'UTF8',
                iwloc: '',
                output: 'embed',
            });
            return `https://maps.google.com/maps?${params.toString()}`;
        },
        get mapUrl() {
            const loc = this.activeLocation;
            if (!loc) return 'https://www.google.com/maps';
            const params = new URLSearchParams({
                api: '1',
                query: loc.query,
            });
            return `https://www.google.com/maps/search/?${params.toString()}`;
        },
        get directionsUrl() {
            const loc = this.activeLocation;
            if (!loc) return 'https://www.google.com/maps';
            const params = new URLSearchParams({
                api: '1',
                destination: loc.query,
            });
            return `https://www.google.com/maps/dir/?${params.toString()}`;
        },
        triggerLoading() {
            this.loading = true;
            clearTimeout(this._loadTimer);
            this._loadTimer = setTimeout(() => {
                this.loading = false;
            }, 2500);
        },
        onFrameLoad() {
            clearTimeout(this._loadTimer);
            this.loading = false;
        },
        selectLocation(id) {
            const next = this.locations.find(loc => loc.id === id);
            if (!next || this.activeId === id) return;
            this.activeId = id;
            this.zoom = next.zoom ?? 17;
            this.triggerLoading();
        },
        setMapType(type) {
            if ((type !== 'm' && type !== 'k') || this.mapType === type) return;
            this.mapType = type;
            this.triggerLoading();
        },
        zoomIn() {
            if (this.zoom >= 19) return;
            this.zoom += 1;
            this.triggerLoading();
        },
        zoomOut() {
            if (this.zoom <= 15) return;
            this.zoom -= 1;
            this.triggerLoading();
        },
        resetView() {
            const loc = this.activeLocation;
            const defaultZoom = loc?.zoom ?? 17;
            if (this.mapType === 'm' && this.zoom === defaultZoom) return;
            this.mapType = 'm';
            this.zoom = defaultZoom;
            this.triggerLoading();
        },
        destroy() {
            clearTimeout(this._loadTimer);
            this._loadTimer = null;
        },
    }));
}
