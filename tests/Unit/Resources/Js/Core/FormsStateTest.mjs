import test from 'node:test';
import assert from 'node:assert/strict';
import { registerCommonComponents } from '../../../../../resources/js/core/commons.js';

function providers() {
    const factories = new Map();
    registerCommonComponents({ data: (name, factory) => factories.set(name, factory) });
    return factories;
}

test('page-size changes keep filters and reset the correct named paginator', () => {
    const previousWindow = globalThis.window;
    let destination;
    globalThis.window = { location: { href: 'http://localhost/users?q=Maria&role=resident&residentsPage=4#records', assign: url => { destination = new URL(url); } } };
    try {
        const pagination = providers().get('paginationControls')('residentsPage');
        pagination.changeSize({ target: { matches: () => true, value: '25' } });
        assert.equal(destination.searchParams.get('per_page'), '25');
        assert.equal(destination.searchParams.get('q'), 'Maria');
        assert.equal(destination.searchParams.get('role'), 'resident');
        assert.equal(destination.searchParams.get('residentsPage'), '1');
        assert.equal(destination.hash, '#records');
        destination = null;
        pagination.changeSize({ target: { matches: () => true, value: '500' } });
        assert.equal(destination, null);
    } finally { globalThis.window = previousWindow; }
});

test('scoped search submits native search inputs without a global date listener', () => {
    let submitted = 0;
    const search = providers().get('searchFilterForm')();
    search.$el = { requestSubmit() { submitted++; } };
    search.search({ target: { matches: () => true } });
    search.search({ target: { matches: () => false } });
    assert.equal(submitted, 1);
    search.submit();
    assert.equal(submitted, 2);
});
