import test from 'node:test';
import assert from 'node:assert/strict';
import { registerLayoutComponents } from '../../../../../resources/js/core/layout.js';
import { registerUiComponents } from '../../../../../resources/js/core/ui.js';

function providers() {
    const factories = new Map();
    const Alpine = { data: (name, factory) => factories.set(name, factory) };
    registerLayoutComponents(Alpine);
    registerUiComponents(Alpine);
    return factories;
}

function mediaContext(desktop = false) {
    const handlers = new Set();
    const media = {
        matches: desktop,
        addEventListener: (_, handler) => handlers.add(handler),
        removeEventListener: (_, handler) => handlers.delete(handler),
        resize(matches) { this.matches = matches; handlers.forEach(handler => handler({ matches })); },
    };
    return { media, handlers };
}

test('mobile drawer focuses its close control and returns focus only after closing', () => {
    const previousWindow = globalThis.window;
    const { media, handlers } = mediaContext();
    globalThis.window = { matchMedia: () => media };
    try {
        let focused = '';
        const events = [];
        const shell = providers().get('layoutShell')();
        shell.$nextTick = callback => callback();
        shell.$refs = { sidebar: { querySelector: () => ({ focus: () => { focused = 'close'; } }) } };
        shell.$dispatch = event => events.push(event);
        shell.init();
        shell.openSidebar({ currentTarget: { focus: () => { focused = 'trigger'; } } });
        assert.equal(shell.sidebarOpen, true);
        assert.equal(focused, 'close');
        shell.closeSidebar();
        assert.equal(shell.sidebarOpen, false);
        assert.equal(focused, 'trigger');
        assert.deepEqual(events, ['ui-overlays-close']);
        shell.closeSidebar();
        assert.equal(events.length, 1);
        shell.destroy();
        assert.equal(handlers.size, 0);
    } finally { globalThis.window = previousWindow; }
});

test('desktop resize clears the mobile drawer without focusing a hidden trigger', () => {
    const previousWindow = globalThis.window;
    const { media } = mediaContext();
    globalThis.window = { matchMedia: () => media };
    try {
        let focused = 0;
        const shell = providers().get('layoutShell')();
        shell.$nextTick = callback => callback();
        shell.$refs = { sidebar: { querySelector: () => ({ focus() {} }) } };
        shell.$dispatch = () => {};
        shell.init();
        shell.openSidebar({ currentTarget: { focus: () => { focused++; } } });
        media.resize(true);
        assert.equal(shell.desktop, true);
        assert.equal(shell.sidebarOpen, false);
        assert.equal(focused, 0);
        shell.openSidebar({ currentTarget: {} });
        assert.equal(shell.sidebarOpen, false);
        media.resize(false);
        assert.equal(shell.sidebarOpen, false);
        shell.destroy();
    } finally { globalThis.window = previousWindow; }
});

test('public navigation closes at the desktop breakpoint and only returns focus when open', () => {
    const previousWindow = globalThis.window;
    const { media, handlers } = mediaContext();
    globalThis.window = { matchMedia: () => media };
    try {
        let focused = 0;
        const nav = providers().get('publicNav')();
        nav.$refs = { toggle: { focus: () => { focused++; } } };
        nav.init();
        nav.close(true);
        assert.equal(focused, 0);
        nav.open = true;
        nav.close(true);
        assert.equal(focused, 1);
        nav.open = true;
        media.resize(true);
        assert.equal(nav.open, false);
        assert.equal(focused, 1);
        nav.destroy();
        assert.equal(handlers.size, 0);
    } finally { globalThis.window = previousWindow; }
});

test('public navigation tracks scroll elevation and removes its scroll listener on destroy', () => {
    const previousWindow = globalThis.window;
    const { media } = mediaContext();
    const scrollHandlers = new Set();
    globalThis.window = {
        scrollY: 0,
        matchMedia: () => media,
        addEventListener: (event, handler) => { if (event === 'scroll') scrollHandlers.add(handler); },
        removeEventListener: (event, handler) => { if (event === 'scroll') scrollHandlers.delete(handler); },
    };
    try {
        const nav = providers().get('publicNav')();
        nav.init();
        assert.equal(nav.scrolled, false);
        assert.equal(scrollHandlers.size, 1);
        globalThis.window.scrollY = 24;
        scrollHandlers.forEach(handler => handler());
        assert.equal(nav.scrolled, true);
        nav.destroy();
        assert.equal(scrollHandlers.size, 0);
    } finally { globalThis.window = previousWindow; }
});

test('active navigation stays expanded and saves its own group when invoked from a child', () => {
    const previousDocument = globalThis.document;
    globalThis.document = { cookie: 'bn1_hoa_sidebar_state=' + encodeURIComponent(JSON.stringify({ residents: false, finance: true })) };
    try {
        const nav = providers().get('uiDropdown')(true, true, true);
        nav.$root = { dataset: { navId: 'residents' } };
        nav.$el = { dataset: {} };
        nav.init();
        assert.equal(nav.open, true);
        nav.toggle();
        const saved = JSON.parse(decodeURIComponent(document.cookie.split('=')[1].split(';')[0]));
        assert.deepEqual(saved, { residents: false, finance: true });
        assert.equal(Object.hasOwn(saved, 'undefined'), false);
    } finally { globalThis.document = previousDocument; }
});

test('malformed saved navigation state falls back to the supplied initial state', () => {
    const previousDocument = globalThis.document;
    globalThis.document = { cookie: 'bn1_hoa_sidebar_state=%broken' };
    try {
        const nav = providers().get('uiDropdown')(true, true);
        nav.$root = { dataset: { navId: 'residents' } };
        nav.init();
        assert.equal(nav.open, true);
    } finally { globalThis.document = previousDocument; }
});

test('Manila clock formats an instant in the correct timezone and disposes its timer', () => {
    const original = { Date, setInterval, clearInterval };
    let tick;
    let cleared;
    globalThis.Date = class extends original.Date { constructor() { super('2026-10-22T23:30:00Z'); } };
    globalThis.setInterval = callback => { tick = callback; return 42; };
    globalThis.clearInterval = timer => { cleared = timer; };
    try {
        const clock = providers().get('layoutClock')();
        clock.init();
        assert.match(clock.date, /Oct 23, 2026/);
        assert.match(clock.time, /07:30:00.*am/i);
        assert.equal(clock.iso, '2026-10-22T23:30:00.000Z');
        tick();
        clock.destroy();
        assert.equal(cleared, 42);
    } finally { Object.assign(globalThis, original); }
});
