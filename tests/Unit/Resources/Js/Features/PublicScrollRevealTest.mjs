import test from 'node:test';
import assert from 'node:assert/strict';
import { registerPublicComponents } from '../../../../../resources/js/features/public.js';

function createReveal({ reducedMotion = false } = {}) {
    const previous = {
        window: globalThis.window,
        document: globalThis.document,
        IntersectionObserver: globalThis.IntersectionObserver,
    };

    const observers = [];
    globalThis.window = {
        matchMedia: () => ({ matches: reducedMotion }),
    };
    globalThis.document = {
        querySelector: () => null,
    };
    globalThis.IntersectionObserver = class FakeIntersectionObserver {
        constructor(callback, options) {
            this.callback = callback;
            this.options = options;
            this.observed = [];
            this.disconnected = false;
            observers.push(this);
        }
        observe(el) {
            this.observed.push(el);
        }
        disconnect() {
            this.disconnected = true;
        }
        trigger(entries) {
            this.callback(entries);
        }
    };

    const factories = new Map();
    registerPublicComponents({
        store: () => {},
        data: (name, factory) => factories.set(name, factory),
    });

    const reveal = factories.get('publicScrollReveal')();
    reveal.$root = { id: 'section-root' };

    return {
        reveal,
        observers,
        restore() {
            Object.assign(globalThis, previous);
        },
    };
}

test('publicScrollReveal reveals once on intersection and disconnects its observer', () => {
    const env = createReveal({ reducedMotion: false });
    try {
        env.reveal.init();
        assert.equal(env.reveal.ready, true);
        assert.equal(env.reveal.revealed, false);
        assert.equal(env.observers.length, 1);
        assert.equal(env.observers[0].observed.length, 1);

        env.observers[0].trigger([{ isIntersecting: false }]);
        assert.equal(env.reveal.revealed, false);
        assert.equal(env.observers[0].disconnected, false);

        env.observers[0].trigger([{ isIntersecting: true }]);
        assert.equal(env.reveal.revealed, true);
        assert.equal(env.observers[0].disconnected, true);
    } finally {
        env.restore();
    }
});

test('publicScrollReveal immediately reveals under reduced motion and cleans up on destroy', () => {
    const reduced = createReveal({ reducedMotion: true });
    try {
        reduced.reveal.init();
        assert.equal(reduced.reveal.ready, false);
        assert.equal(reduced.reveal.revealed, true);
        assert.equal(reduced.observers.length, 0);
    } finally {
        reduced.restore();
    }

    const normal = createReveal({ reducedMotion: false });
    try {
        normal.reveal.init();
        assert.equal(normal.observers[0].disconnected, false);
        normal.reveal.destroy();
        assert.equal(normal.observers[0].disconnected, true);
    } finally {
        normal.restore();
    }
});

test('publicRental pulses preview highlight on updates and clears timer on destroy', () => {
    const previous = {
        window: globalThis.window,
        document: globalThis.document,
        setTimeout: globalThis.setTimeout,
        clearTimeout: globalThis.clearTimeout,
    };
    let clearedId = null;
    let scheduledFn = null;
    globalThis.window = { matchMedia: () => ({ matches: false }) };
    globalThis.document = { querySelector: () => null };
    globalThis.setTimeout = fn => { scheduledFn = fn; return 99; };
    globalThis.clearTimeout = id => { clearedId = id; };
    try {
        const factories = new Map();
        registerPublicComponents({
            store: () => {},
            data: (name, factory) => factories.set(name, factory),
        });
        const rental = factories.get('publicRental')({
            clubhouse: { name: 'Main Clubhouse', rate: 'PHP 3,500' },
            'function-hall': { name: 'Function Hall', rate: 'PHP 1,800' },
        });
        rental.$root = { querySelector: () => ({ value: '2026-11-25', scrollIntoView() {}, focus() {} }) };
        rental.init();
        assert.equal(rental.previewPulse, false);
        rental.chooseFacility('function-hall');
        assert.equal(rental.facility, 'function-hall');
        assert.equal(rental.previewPulse, true);
        scheduledFn();
        assert.equal(rental.previewPulse, false);
        rental.pulsePreview();
        rental.destroy();
        assert.equal(clearedId, 99);
    } finally {
        Object.assign(globalThis, previous);
    }
});
