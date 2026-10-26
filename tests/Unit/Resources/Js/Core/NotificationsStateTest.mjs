import test from 'node:test';
import assert from 'node:assert/strict';
import { registerNotificationComponents } from '../../../../../resources/js/core/notifications.js';

function context() {
    const factories = new Map();
    registerNotificationComponents({ data: (name, factory) => factories.set(name, factory) });
    const pending = new Map();
    let sequence = 0, time = 0;
    const original = { setTimeout: globalThis.setTimeout, clearTimeout: globalThis.clearTimeout, now: Date.now, window: globalThis.window };
    globalThis.setTimeout = (callback, delay) => { const id = ++sequence; pending.set(id, { callback, delay }); return id; };
    globalThis.clearTimeout = id => pending.delete(id);
    Date.now = () => time;
    globalThis.window = { location: { href: 'http://localhost:8000/users', origin: 'http://localhost:8000' } };
    const notifications = factories.get('uiNotifications')();
    return {
        notifications, pending,
        time(value) { time = value; },
        restore() { globalThis.setTimeout = original.setTimeout; globalThis.clearTimeout = original.clearTimeout; Date.now = original.now; globalThis.window = original.window; },
    };
}

test('notification expiry pauses during interaction and resumes with remaining time', () => {
    const ctx = context();
    try {
        ctx.notifications.add({ type: 'success', message: 'Saved', duration: 6000 });
        const id = ctx.notifications.items[0].id;
        ctx.time(1000); ctx.notifications.pause(id);
        assert.equal(ctx.pending.size, 0);
        assert.equal(ctx.notifications.items[0].remaining, 5000);
        ctx.notifications.resume(id, true);
        assert.equal(ctx.pending.size, 0);
        ctx.time(5000); ctx.notifications.resume(id);
        const timer = [...ctx.pending.values()][0];
        assert.equal(timer.delay, 5000);
        timer.callback();
        assert.equal(ctx.notifications.items.length, 0);
        assert.equal(ctx.pending.size, 0);
    } finally { ctx.restore(); }
});

test('errors remain until dismissed and queued notifications are bounded with timer cleanup', () => {
    const ctx = context();
    try {
        ctx.notifications.add({ type: 'error', message: 'Fix the form' });
        assert.equal(ctx.pending.size, 0);
        for (let count = 0; count < 7; count++) ctx.notifications.add({ message: 'Message ' + count });
        assert.equal(ctx.notifications.items.length, 5);
        assert.equal(ctx.pending.size, 5);
        assert.equal(ctx.notifications.items[0].message, 'Message 2');
        ctx.notifications.destroy();
        assert.equal(ctx.pending.size, 0);
    } finally { ctx.restore(); }
});

test('notification actions reject executable URLs and cross-origin mutations', () => {
    const ctx = context();
    try {
        ctx.notifications.add({ message: '<script>stored as text</script>', actions: [
            { label: 'Unsafe', url: 'javascript:alert(1)' },
            { label: 'Data', url: 'data:text/html,unsafe' },
            { label: 'External mutation', action: 'https://example.com/collect', method: 'POST' },
            { label: 'Unsupported method', action: '/users/1', method: 'TRACE' },
            { label: 'Review', url: '/verifications', openUrlInNewTab: true },
            { label: 'Save', action: '/users/1', method: 'PATCH' },
        ] });
        const item = ctx.notifications.items[0];
        assert.equal(item.message, '<script>stored as text</script>');
        assert.deepEqual(item.actions.map(action => action.label), ['Review', 'Save']);
        assert.equal(item.actions[0].newTab, true);
        assert.equal(item.actions[1].submit, true);
        assert.equal(item.actions[1].method, 'PATCH');
    } finally { ctx.restore(); }
});

test('notification payloads ignore missing messages and normalize invalid type and duration', () => {
    const ctx = context();
    try {
        ctx.notifications.add(null); ctx.notifications.add({ message: '' }); ctx.notifications.add({ message: {} });
        assert.equal(ctx.notifications.items.length, 0);
        ctx.notifications.add({ message: 'Valid', type: 'unknown', duration: 'NaN' });
        assert.equal(ctx.notifications.items[0].type, 'info');
        assert.equal(ctx.notifications.items[0].remaining, 6000);
    } finally { ctx.restore(); }
});

test('user dismissal restores focus after the toast is removed', () => {
    const ctx = context();
    try {
        let focus = false;
        ctx.notifications.$nextTick = callback => callback();
        ctx.notifications.$el = { querySelector: () => ({ focus() { focus = true; } }) };
        ctx.notifications.add({ message: 'Saved' });
        ctx.notifications.dismiss(ctx.notifications.items[0].id, true);
        assert.equal(focus, true);
        assert.equal(ctx.pending.size, 0);
    } finally { ctx.restore(); }
});
