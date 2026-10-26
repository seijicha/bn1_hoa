import test from 'node:test';
import assert from 'node:assert/strict';
import { registerUiComponents } from '../../../../../resources/js/core/ui.js';

function context() {
    const factories = new Map();
    registerUiComponents({ data: (name, factory) => factories.set(name, factory) });
    const ticks = [];
    const events = [];
    let focused = '';
    const opener = { isConnected: true, focus() { focused = 'opener'; }, closest() { return null; } };
    const document = { body: { style: { overflow: 'scroll' } }, activeElement: opener };
    function modal(id) {
        const instance = factories.get('uiModal')();
        instance.$el = { id };
        instance.$nextTick = callback => ticks.push(callback);
        instance.$dispatch = event => events.push(event);
        instance.$focus = { first() { focused = id; } };
        return instance;
    }
    return { document, modal, events, focus: () => focused, flush() { while (ticks.length) ticks.shift()(); } };
}

test('modal owns visibility scroll locking and focus return without class observers', () => {
    const oldDocument = globalThis.document;
    const ctx = context();
    globalThis.document = ctx.document;
    try {
        const modal = ctx.modal('details');
        modal.show(); ctx.flush();
        assert.equal(modal.open, true);
        assert.equal(ctx.document.body.style.overflow, 'hidden');
        assert.equal(ctx.focus(), 'details');
        modal.close(); ctx.flush();
        assert.equal(modal.open, false);
        assert.equal(ctx.document.body.style.overflow, 'scroll');
        assert.equal(ctx.focus(), 'opener');
        assert.deepEqual(ctx.events, ['ui-overlays-close']);
        modal.close();
        assert.equal(ctx.events.length, 1);
    } finally { globalThis.document = oldDocument; }
});

test('switching from details to confirmation restores the original row trigger', () => {
    const oldDocument = globalThis.document;
    const ctx = context();
    globalThis.document = ctx.document;
    try {
        const details = ctx.modal('details'), confirm = ctx.modal('confirmation');
        details.show(); ctx.flush();
        ctx.document.activeElement = { isConnected: true, closest: () => details.$el, focus() { throw new Error('Focused the hidden details dialog'); } };
        details.close(); confirm.show(); ctx.flush();
        assert.equal(ctx.document.body.style.overflow, 'hidden');
        assert.equal(ctx.focus(), 'confirmation');
        confirm.close(); ctx.flush();
        assert.equal(ctx.focus(), 'opener');
        assert.equal(ctx.document.body.style.overflow, 'scroll');
    } finally { globalThis.document = oldDocument; }
});

test('destroying one of two open modal shells keeps scroll locked until both are gone', () => {
    const oldDocument = globalThis.document;
    const ctx = context();
    globalThis.document = ctx.document;
    try {
        const first = ctx.modal('first'), second = ctx.modal('second');
        first.show(); second.show();
        first.destroy();
        assert.equal(ctx.document.body.style.overflow, 'hidden');
        second.destroy();
        assert.equal(ctx.document.body.style.overflow, 'scroll');
    } finally { globalThis.document = oldDocument; }
});
