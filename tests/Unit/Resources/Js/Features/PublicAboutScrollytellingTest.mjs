import test from 'node:test';
import assert from 'node:assert/strict';
import { registerPublicComponents } from '../../../../../resources/js/features/public.js';

function setupEnv({ reducedMotion = false, trackRect = { top: 200, height: 1200 }, innerHeight = 800 } = {}) {
    const previous = {
        window: globalThis.window,
        document: globalThis.document,
        IntersectionObserver: globalThis.IntersectionObserver,
    };

    const listeners = new Map();
    const observers = [];
    let rafCallbacks = [];
    let rafCounter = 0;

    globalThis.window = {
        innerHeight,
        matchMedia: () => ({ matches: reducedMotion }),
        addEventListener: (type, handler) => {
            if (!listeners.has(type)) listeners.set(type, new Set());
            listeners.get(type).add(handler);
        },
        removeEventListener: (type, handler) => {
            listeners.get(type)?.delete(handler);
        },
        requestAnimationFrame: callback => {
            rafCounter += 1;
            rafCallbacks.push({ id: rafCounter, callback });
            return rafCounter;
        },
        cancelAnimationFrame: id => {
            rafCallbacks = rafCallbacks.filter(item => item.id !== id);
        },
    };

    globalThis.document = {
        querySelector: () => null,
        getElementById: () => null,
    };

    globalThis.IntersectionObserver = class FakeIntersectionObserver {
        constructor(callback, options) {
            this.callback = callback;
            this.options = options;
            this.elements = [];
            this.disconnected = false;
            observers.push(this);
        }
        observe(el) {
            this.elements.push(el);
        }
        disconnect() {
            this.disconnected = true;
            this.elements = [];
        }
        trigger(entries) {
            this.callback(entries);
        }
    };

    const factories = new Map();
    const Alpine = {
        store: () => {},
        data: (name, factory) => factories.set(name, factory),
    };
    registerPublicComponents(Alpine);

    const scrolledTo = [];
    const steps = Array.from({ length: 6 }, (_, index) => ({
        dataset: { chronicleStep: String(index) },
        scrollIntoView: options => scrolledTo.push({ type: 'step', index, options }),
    }));
    const stanzas = [
        { dataset: { charterStanza: 'vision' } },
        { dataset: { charterStanza: 'mission' } },
    ];
    const tiers = [
        { dataset: { leadershipTier: 'executive' } },
        { dataset: { leadershipTier: 'board' } },
        { dataset: { leadershipTier: 'clusters' } },
    ];
    const track = {
        getBoundingClientRect: () => trackRect,
    };
    const sectionTargets = {
        '#tier-clusters': {
            scrollIntoView: options => scrolledTo.push({ type: 'section', id: 'tier-clusters', options }),
        },
    };

    const root = {
        querySelectorAll: selector => {
            if (selector === '[data-chronicle-step]') return steps;
            if (selector === '[data-charter-stanza]') return stanzas;
            if (selector === '[data-leadership-tier]') return tiers;
            return [];
        },
        querySelector: selector => {
            if (selector === '[data-chronicle-track]') return track;
            const stepMatch = selector.match(/^\[data-chronicle-step="(\d+)"\]$/);
            if (stepMatch) return steps[Number(stepMatch[1])] ?? null;
            return sectionTargets[selector] ?? null;
        },
    };

    const component = factories.get('aboutScrollytelling')(6);
    component.$root = root;

    return {
        component,
        observers,
        listeners,
        scrolledTo,
        steps,
        stanzas,
        tiers,
        flushRaf() {
            const pending = rafCallbacks;
            rafCallbacks = [];
            pending.forEach(item => item.callback());
        },
        restore() {
            Object.assign(globalThis, previous);
        },
    };
}

test('aboutScrollytelling tracks chapters, charter stanzas, leadership tiers, and spine fill classes', () => {
    const env = setupEnv({ reducedMotion: false, trackRect: { top: -100, height: 1200 }, innerHeight: 800 });
    try {
        env.component.init();
        assert.equal(env.component.interactive, true);
        assert.equal(env.component.activeChapter, 0);
        assert.equal(env.component.spineFillClass(), 'h-1/6');
        assert.ok(env.component.chronicleProgress > 0 && env.component.chronicleProgress <= 100);

        env.observers[0].trigger([
            { isIntersecting: true, intersectionRatio: 0.2, target: env.steps[2] },
            { isIntersecting: true, intersectionRatio: 0.6, target: env.steps[3] },
        ]);
        assert.equal(env.component.activeChapter, 3);
        assert.equal(env.component.spineFillClass(), 'h-4/6');

        env.observers[1].trigger([
            { isIntersecting: true, intersectionRatio: 0.5, target: env.stanzas[1] },
        ]);
        assert.equal(env.component.activeCharter, 'mission');

        env.observers[2].trigger([
            { isIntersecting: true, intersectionRatio: 0.4, target: env.tiers[2] },
        ]);
        assert.equal(env.component.activeTier, 'clusters');

        env.component.jumpToChapter(5);
        assert.equal(env.component.activeChapter, 5);
        assert.equal(env.component.spineFillClass(), 'h-full');
        assert.equal(env.scrolledTo[0].index, 5);
        assert.equal(env.scrolledTo[0].options.behavior, 'smooth');
    } finally {
        env.restore();
    }
});

test('aboutScrollytelling supports keyboard chapter navigation and section jumps', () => {
    const env = setupEnv({ reducedMotion: false });
    try {
        env.component.init();
        let focusedIndex = null;
        const container = {
            querySelector: selector => ({
                focus: () => {
                    focusedIndex = selector;
                },
            }),
        };
        let prevented = false;
        env.component.handleChapterKeydown({
            key: 'ArrowRight',
            preventDefault: () => { prevented = true; },
            currentTarget: { closest: () => container },
        }, 1);

        assert.equal(prevented, true);
        assert.equal(env.component.activeChapter, 2);
        assert.equal(focusedIndex, '[data-chapter-button="2"]');

        env.component.jumpToSection('tier-clusters', 'clusters');
        assert.equal(env.component.activeTier, 'clusters');
        assert.equal(env.scrolledTo.at(-1).id, 'tier-clusters');
    } finally {
        env.restore();
    }
});

test('aboutScrollytelling respects reduced motion and disconnects observers/listeners on destroy', () => {
    const env = setupEnv({ reducedMotion: true });
    try {
        env.component.init();
        assert.equal(env.component.reducedMotion, true);
        assert.equal(env.component.interactive, false);

        env.component.jumpToChapter(2);
        assert.equal(env.scrolledTo[0].options.behavior, 'instant');

        env.component.destroy();
        assert.equal(env.observers.every(observer => observer.disconnected), true);
        assert.equal(env.listeners.get('scroll')?.size ?? 0, 0);
        assert.equal(env.listeners.get('resize')?.size ?? 0, 0);
    } finally {
        env.restore();
    }
});
