<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;

beforeEach(function () {
    View::share('errors', new ViewErrorBag);
});

it('preserves caller content and attributes across common components', function (string $markup, string $content) {
    $html = Blade::render($markup);

    expect($html)->toContain($content, 'data-caller="kept"');
})->with([
    'accordion' => ['<x-commons.accordion-item question="Dues" data-caller="kept">Pay at the office.</x-commons.accordion-item>', 'Pay at the office.'],
    'advisory' => ['<x-commons.advisory-card title="Meeting" data-caller="kept" summary="Assembly on Saturday." />', 'Assembly on Saturday.'],
    'banner' => ['<x-commons.cta-banner title="Contact the office" buttonText="Contact" buttonHref="/contact" data-caller="kept" />', 'href="/contact"'],
    'feed' => ['<x-commons.feed-panel title="Activity" data-caller="kept">Payment received.<x-slot:footer>View all activity</x-slot:footer></x-commons.feed-panel>', 'View all activity'],
    'pill' => ['<x-commons.filter-pill label="Security" data-caller="kept" />', 'Security'],
    'notice' => ['<x-commons.notice-box title="Office hours" data-caller="kept">Open on Saturday.</x-commons.notice-box>', 'Open on Saturday.'],
    'hero' => ['<x-commons.page-hero title="Community notices" subtitle="Latest updates" tag="ADVISORIES" data-caller="kept" />', 'Latest updates'],
    'profile' => ['<x-commons.profile-card name="Maria Santos" role="Secretary" data-caller="kept">Committee member</x-commons.profile-card>', 'Committee member'],
    'search' => ['<x-commons.search-filter searchLabel="Find residents" data-caller="kept"><x-slot:filters>Filter controls</x-slot:filters></x-commons.search-filter>', 'Filter controls'],
    'heading' => ['<x-commons.section-header title="Community" subtitle="Our story" data-caller="kept" />', 'Our story'],
    'stat' => ['<x-commons.stat-card label="Collected" value="500" description="This month" trend="Increased" data-caller="kept"><x-slot:extra>Paid today</x-slot:extra></x-commons.stat-card>', 'Paid today'],
    'step' => ['<x-commons.step-card step="2" title="Submit" data-caller="kept">Bring your documents.</x-commons.step-card>', 'Bring your documents.'],
]);

it('gives each accordion independent accessible trigger and panel ids', function () {
    $html = Blade::render('<x-commons.accordion-item question="First" group="faq">First answer</x-commons.accordion-item><x-commons.accordion-item question="Second" group="faq" :open="true">Second answer</x-commons.accordion-item>');
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $buttons = $document->getElementsByTagName('button');
    $first = $buttons->item(0);
    $second = $buttons->item(1);

    expect($first->getAttribute('aria-controls'))->not->toBe($second->getAttribute('aria-controls'));
    expect($document->getElementById($first->getAttribute('aria-controls'))->getAttribute('aria-labelledby'))->toBe($first->getAttribute('id'));
    expect($first->getAttribute('aria-expanded'))->toBe('false');
    expect($second->getAttribute('aria-expanded'))->toBe('true');
});

it('forwards search models to the input and submit actions to the form', function () {
    $html = Blade::render('<x-commons.search-filter wire:model.live.debounce.300ms="query" wire:submit="apply" searchLabel="Find accounts" formId="search" />');
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $input = $document->getElementsByTagName('input')->item(0);
    $form = $document->getElementById('search');

    expect($input->getAttribute('wire:model.live.debounce.300ms'))->toBe('query');
    expect($input->getAttribute('aria-label'))->toBe('Find accounts');
    expect($form->getAttribute('wire:submit'))->toBe('apply');
    expect($form->hasAttribute('data-auto-submit'))->toBeFalse();
    expect($form->hasAttribute('wire:model.live.debounce.300ms'))->toBeFalse();
});

it('preserves paging and role context for Alpine submitted searches', function () {
    app()->instance('request', Request::create('/users?per_page=25&role=resident&status=active'));
    $html = Blade::render('<x-commons.search-filter formId="search" />');
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $xpath = new DOMXPath($document);

    expect($document->getElementById('search')->getAttribute('x-data'))->toBe('searchFilterForm');
    expect($document->getElementById('search')->hasAttribute('data-auto-submit'))->toBeFalse();
    expect($xpath->query('//input[@name="per_page"]')->item(0)->getAttribute('value'))->toBe('25');
    expect($xpath->query('//input[@name="role"]')->item(0)->getAttribute('value'))->toBe('resident');
    expect($xpath->query('//input[@name="status"]')->item(0)->getAttribute('value'))->toBe('active');
});

it('keeps category searches local and announces their result count', function () {
    $html = Blade::render('<x-commons.search-filter :categories="[[\'label\' => \'All\', \'active\' => true]]" countBadge="8 advisories" countId="results" />');
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $form = $document->getElementsByTagName('form')->item(0);
    $count = $document->getElementById('results');

    expect($form->hasAttribute('data-auto-submit'))->toBeFalse();
    expect($form->hasAttribute('x-on:submit.prevent'))->toBeTrue();
    expect($count->getAttribute('role'))->toBe('status');
    expect(trim($count->textContent))->toBe('8 advisories');
});

it('retains zero filter values and native disabled state', function () {
    $html = Blade::render('<x-commons.filter-pill label="Unassigned" :value="0" :count="0" active disabled wire:click="filter" />');
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $button = $document->getElementsByTagName('button')->item(0);

    expect($button->getAttribute('data-value'))->toBe('0');
    expect($button->getAttribute('aria-pressed'))->toBe('true');
    expect($button->hasAttribute('disabled'))->toBeTrue();
    expect($button->getAttribute('wire:click'))->toBe('filter');
});

it('uses singular feed counts for numeric strings', function () {
    $html = Blade::render('<x-commons.feed-panel count="1">Activity</x-commons.feed-panel>');

    expect($html)->toContain('1 item')->not->toContain('1 items');
});

it('escapes advisory copy while preserving the full details payload', function () {
    $title = '<script>alert(1)</script>';
    $content = '<p>Meeting details &amp; schedule</p>';
    $html = Blade::render('<x-commons.advisory-card :title="$title" :content="$content" :advisoryId="7" />', compact('title', 'content'));
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $button = $document->getElementsByTagName('button')->item(0);

    expect($document->getElementsByTagName('script')->length)->toBe(0);
    expect($button->getAttribute('data-title'))->toBe($title);
    expect($button->getAttribute('data-content'))->toBe($content);
    expect((new DOMXPath($document))->query('//*[@data-advisory-id="7"]')->length)->toBe(1);
});
