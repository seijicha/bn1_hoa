<?php

use Illuminate\Support\Facades\Blade;

it('renders session notifications and Notify payloads through the shared Alpine component', function () {
    session()->flash('success', 'Resident updated successfully.');
    notify()->warning()->title('Review required')->message('Check the submitted document.')->duration(0)->send();

    $html = Blade::render('<x-commons.notifications />');
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $section = $document->getElementsByTagName('section')->item(0);

    expect($section->getAttribute('x-data'))->toContain('Resident updated successfully.', 'Check the submitted document.', 'warning', 'Review required');
    expect($section->getAttribute('x-on:ui-notify.window'))->toBe('add($event.detail)');
    expect($section->getAttribute('aria-label'))->toBe('Notifications');
    expect($html)->toContain('data-notification-dismiss')->not->toContain('notify.css', 'notify.js', '<script>');
});

it('keeps notification titles messages and action labels out of executable HTML', function () {
    session()->flash('notify', [
        'type' => 'error', 'title' => '<img src=x onerror=alert(1)>',
        'message' => '</section><script>alert(2)</script>',
        'actions' => [['label' => '<script>action()</script>', 'url' => 'javascript:alert(3)']],
    ]);

    $html = Blade::render('<x-commons.notifications />');

    expect($html)->not->toContain('<img src=x', '<script>alert(2)</script>', '<script>action()</script>', 'href="javascript:');
    expect($html)->toContain('x-text="item.message"', 'x-text="item.title"');
});

it('can skip messages already displayed inline without discarding other flash feedback', function () {
    session()->flash('error', 'Inline authentication error');
    session()->flash('warning', 'Office closure warning');

    $html = Blade::render('<x-commons.notifications :skipFlash="[\'error\']" />');

    expect($html)->not->toContain('Inline authentication error');
    expect($html)->toContain('Office closure warning');
});

it('loads only the application notification UI across every layout', function (string $layout) {
    $html = view($layout)->render();

    expect($html)->toContain('data-notifications', 'window.livewireScriptConfig');
    expect($html)->not->toContain('/vendor/mckenziearts/laravel-notify/', 'div.notify', 'window.Toast', 'window.jQuery');
})->with(['layouts.admin', 'layouts.app', 'layouts.guest']);
