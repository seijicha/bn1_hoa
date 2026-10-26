<?php

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;

beforeEach(function () {
    View::share('errors', new ViewErrorBag);
});

it('renders unnamed alpine inputs without treating all old input as a value', function () {
    session()->flashInput(['email' => 'old@example.test']);

    $html = Blade::render('<x-ui.input label="Temporary password" x-bind:value="temporaryPassword" readonly />');

    expect($html)->toContain('value=""', 'x-bind:value="temporaryPassword"');
    expect($html)->not->toContain('old@example.test');
});

it('renders unnamed alpine selects without treating all old input as a selected value', function () {
    session()->flashInput(['email' => 'old@example.test']);

    $html = Blade::render('<x-ui.select x-model="preset"><option value="">Choose a reason</option><option value="blurred">Blurred document</option></x-ui.select>');

    expect($html)->toContain('x-model="preset"', 'Choose a reason');
    expect($html)->not->toContain('old@example.test');
});

it('forwards livewire models and external form attributes to the select control', function () {
    $html = Blade::render('<x-ui.select id="status" name="status" wire:model.live="status" form="filters" :options="$options" />', [
        'options' => [['value' => 'draft', 'label' => 'Draft'], ['value' => 'approved', 'label' => 'Approved']],
    ]);
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $native = $document->getElementsByTagName('select')->item(0);

    expect($native->getAttribute('wire:model.live'))->toBe('status');
    expect($native->getAttribute('form'))->toBe('filters');
    expect($document->getElementById('status-trigger')->getAttribute('aria-controls'))->toBe('status-options');
});

it('shows livewire field validation errors without requiring a name prop', function (string $component) {
    $errors = (new ViewErrorBag)->put('default', new MessageBag(['title' => 'A title is required.']));
    View::share('errors', $errors);

    $html = Blade::render('<x-ui.'.$component.' wire:model="title" label="Title" />', ['errors' => $errors]);

    expect($html)->toContain('A title is required.', 'data-invalid="true"');
})->with(['input', 'textarea', 'select', 'date', 'checkbox', 'toggle']);

it('associates field errors with the control while preserving caller descriptions', function (string $component) {
    $html = Blade::render('<x-ui.'.$component.' id="title" wire:model="title" label="Title" error="A title is required." aria-describedby="instructions" />');
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $control = $document->getElementById($component === 'select' ? 'title-trigger' : 'title');

    expect($control->getAttribute('aria-describedby'))->toBe('instructions title-error');
    expect($control->getAttribute('aria-invalid'))->toBe('true');
    expect(trim($document->getElementById('title-error')->textContent))->toBe('A title is required.');
})->with(['input', 'textarea', 'select', 'date', 'checkbox', 'toggle']);

it('associates helper text and labels with unnamed controls', function (string $component) {
    $html = Blade::render('<x-ui.'.$component.' label="Title" helper="Use a short title." />');
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $control = $document->getElementsByTagName($component === 'textarea' ? 'textarea' : 'input')->item(0);

    expect($control->getAttribute('id'))->not->toBeEmpty();
    expect($document->getElementsByTagName('label')->item(0)->getAttribute('for'))->toBe($control->getAttribute('id'));
    expect(trim($document->getElementById($control->getAttribute('aria-describedby'))->textContent))->toBe('Use a short title.');
})->with(['input', 'textarea', 'date']);

it('prevents disabled and loading button links from navigating', function (string $state) {
    $html = Blade::render('<x-ui.button href="/users" '.$state.'>Users</x-ui.button>');
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $link = $document->getElementsByTagName('a')->item(0);

    expect($link->hasAttribute('href'))->toBeFalse();
    expect($link->getAttribute('aria-disabled'))->toBe('true');
    expect($link->getAttribute('tabindex'))->toBe('-1');
})->with(['disabled', 'loading']);

it('disables loading submit buttons without losing the action label', function () {
    $html = Blade::render('<x-ui.button type="submit" wire:click="save" loading>Save changes</x-ui.button>');
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $button = $document->getElementsByTagName('button')->item(0);

    expect($button->hasAttribute('disabled'))->toBeTrue();
    expect($button->getAttribute('aria-busy'))->toBe('true');
    expect($button->getAttribute('wire:click'))->toBe('save');
    expect(trim($button->textContent))->toBe('Save changes');
});

it('preserves disabled choices and escaped text in select slots', function () {
    $html = Blade::render('<x-ui.select name="status"><option value="" disabled selected>Choose an option</option><option value="r&amp;d">Research &amp; development</option></x-ui.select>');
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $options = $document->getElementsByTagName('option');

    expect($options->item(0)->hasAttribute('disabled'))->toBeTrue();
    expect($options->item(1)->getAttribute('value'))->toBe('r&d');
    expect(trim($options->item(1)->textContent))->toBe('Research & development');
    expect($html)->toContain('aria-disabled="true"');
});

it('preserves the existing props and slots of every UI primitive', function (string $markup, string $expected) {
    expect(Blade::render($markup))->toContain($expected);
})->with([
    'button' => ['<x-ui.button wire:click="save">Save</x-ui.button>', 'wire:click="save"'],
    'badge' => ['<x-ui.badge>Approved</x-ui.badge>', 'Approved'],
    'card' => ['<x-ui.card overflow="hidden">Content</x-ui.card>', 'overflow-hidden'],
    'alert' => ['<x-ui.alert>Saved</x-ui.alert>', 'Saved'],
    'checkbox' => ['<x-ui.checkbox wire:model="enabled" label="Enabled" />', 'wire:model="enabled"'],
    'date' => ['<x-ui.date wire:model="date" />', 'wire:model="date"'],
    'dropdown' => ['<x-ui.dropdown title="Actions">Content</x-ui.dropdown>', 'Actions'],
    'icon' => ['<x-ui.icon name="check" />', 'data-icon="check"'],
    'input' => ['<x-ui.input wire:model="title" />', 'wire:model="title"'],
    'label' => ['<x-ui.label for="title">Title</x-ui.label>', 'for="title"'],
    'modal' => ['<x-ui.modal id="test-dialog" size="xl">Body</x-ui.modal>', 'max-w-5xl'],
    'nav-link' => ['<x-ui.nav-link href="/users" label="Users" />', 'href="/users"'],
    'select' => ['<x-ui.select name="status"><option value="draft">Draft</option></x-ui.select>', 'value="draft"'],
    'stat-card' => ['<x-ui.stat-card title="Progress" :progress="125" />', 'value="100"'],
    'table' => ['<x-ui.table :headers="[[\'label\' => \'Name\', \'align\' => \'center\']]">Rows</x-ui.table>', 'text-center'],
    'tabs' => ['<x-ui.tabs>Navigation</x-ui.tabs>', 'Navigation'],
    'textarea' => ['<x-ui.textarea wire:model="notes" />', 'wire:model="notes"'],
    'toggle' => ['<x-ui.toggle wire:model="enabled" label="Enabled" />', 'role="switch"'],
    'tooltip' => ['<x-ui.tooltip text="Help">Button</x-ui.tooltip>', 'role="tooltip"'],
]);

it('escapes select labels and values supplied by callers', function () {
    $html = Blade::render('<x-ui.select name="status" :options="$options" />', [
        'options' => [['value' => '"><script>alert(1)</script>', 'label' => '<script>alert(1)</script>']],
    ]);

    expect($html)->not->toContain('<script>alert(1)</script>');
});
