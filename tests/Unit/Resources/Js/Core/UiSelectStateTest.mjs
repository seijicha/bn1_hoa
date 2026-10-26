import test from 'node:test';
import assert from 'node:assert/strict';
import { registerUiComponents } from '../../../../../resources/js/core/ui.js';

function selectContext(model = 'resident') {
    const factories = new Map();
    registerUiComponents({ data: (name, factory) => factories.set(name, factory), nextTick: callback => callback() });
    const select = factories.get('uiSelect')();
    const options = [{ value: 'admin', textContent: 'Administrator' }, { value: 'staff', textContent: 'HOA Staff' }, { value: 'resident', textContent: 'Resident' }];
    let selected = 'admin';
    let modelValue = model;
    const events = [];
    const ticks = [];
    const watchers = new Map();
    const native = {
        attributes: model === null ? [] : [{ name: 'wire:model.live', value: 'form.fields.role' }],
        options,
        disabled: false,
        get value() { return selected; },
        set value(value) { selected = value; },
        get selectedOptions() { return options.filter(option => option.value === selected); },
        form: { addEventListener() {}, removeEventListener() {} },
        getAttribute() { return null; },
        dispatchEvent(event) { events.push(event.type); modelValue = selected; },
    };
    select.$refs = { native, trigger: { dataset: { placeholder: 'Choose role' }, offsetWidth: 200, focus() {} } };
    select.$el = { addEventListener() {} };
    select.$wire = { $get: () => modelValue };
    select.$nextTick = callback => ticks.push(callback);
    select.$watch = (key, callback) => watchers.set(key, callback);
    let observerCallback;
    const previousObserver = globalThis.MutationObserver;
    globalThis.MutationObserver = class {
        constructor(callback) { observerCallback = callback; }
        observe() {}
        disconnect() {}
    };
    return {
        select, native, events,
        init() { try { select.init(); } finally { globalThis.MutationObserver = previousObserver; } },
        flush() { while (ticks.length) ticks.shift()(); },
        hydrate(value) { modelValue = value; watchers.get('$wire.form.fields.role')?.(); },
        morph(value) { native.value = value; observerCallback(); },
    };
}

test('initial Livewire hydration replaces the first option label with the actual role', () => {
    const context = selectContext();
    context.init();
    context.flush();

    assert.equal(context.native.value, 'resident');
    assert.equal(context.select.label, 'Resident');
});

test('Livewire updates and option morphing keep the native value and label aligned', () => {
    const context = selectContext();
    context.init();
    context.flush();
    context.hydrate('staff');
    context.flush();
    context.morph('admin');

    assert.equal(context.native.value, 'staff');
    assert.equal(context.select.label, 'HOA Staff');
});

test('a user choice reaches Livewire without being replaced by the previous model value', () => {
    const context = selectContext();
    context.init();
    context.flush();
    context.select.choose('admin');
    context.morph('resident');

    assert.equal(context.native.value, 'admin');
    assert.equal(context.select.label, 'Administrator');
    assert.deepEqual(context.events, ['input', 'change']);
});

test('native selects retain selection without requiring a Livewire model', () => {
    const context = selectContext(null);
    context.init();
    context.native.value = 'staff';
    context.flush();

    assert.equal(context.select.label, 'HOA Staff');
    context.morph('resident');
    assert.equal(context.select.label, 'Resident');
});
