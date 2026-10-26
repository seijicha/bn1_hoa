<?php

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;

beforeEach(function () {
    View::share('errors', new ViewErrorBag);
});

it('renders full pagination with shared controls totals and preserved query filters', function () {
    $paginator = new LengthAwarePaginator(range(16, 30), 45, 15, 2, ['path' => '/records', 'pageName' => 'recordsPage']);
    $paginator->appends(['q' => 'Maria', 'status' => 'active']);
    $html = $paginator->links()->toHtml();
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $xpath = new DOMXPath($document);
    $navigation = $document->getElementsByTagName('nav')->item(0);

    expect($navigation->getAttribute('x-data'))->toContain('paginationControls', 'recordsPage');
    expect($xpath->query('//select[@name="pagination_per_page"]'))->toHaveCount(1);
    expect($xpath->query('//*[@aria-current="page"]')->item(0)->textContent)->toContain('2');
    expect($xpath->query('//a[@rel="next"]')->item(0)->getAttribute('href'))->toContain('recordsPage=3', 'q=Maria', 'status=active');
    expect(preg_replace('/\s+/', ' ', $navigation->textContent))->toContain('16 to 30 of 45 results');
});

it('renders simple pagination without inventing totals or calling full paginator methods', function () {
    $paginator = new Paginator(range(1, 16), 15, 2, ['path' => '/records']);
    $html = $paginator->links()->toHtml();
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $xpath = new DOMXPath($document);

    expect($xpath->query('//select[@name="pagination_per_page"]'))->toHaveCount(1);
    expect($xpath->query('//a[@rel="prev"]'))->toHaveCount(1);
    expect($xpath->query('//a[@rel="next"]'))->toHaveCount(1);
    expect($xpath->query('//*[@aria-current="page"]')->item(0)->textContent)->toBe('2');
    expect(preg_replace('/\s+/', ' ', $document->textContent))->toContain('Showing 16 to 30 results');
});

it('keeps empty pagination readable with a selected page size and disabled navigation', function () {
    $paginator = new LengthAwarePaginator([], 0, 25, 1, ['path' => '/records']);
    $html = $paginator->links()->toHtml();
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $xpath = new DOMXPath($document);

    expect(preg_replace('/\s+/', ' ', $document->textContent))->toContain('Showing 0 results');
    expect($xpath->query('//select/option[@value="25" and @selected]'))->toHaveCount(1);
    expect($xpath->query('//nav//a'))->toHaveCount(0);
});

it('binds named Livewire pagination actions without adding a competing native listener', function () {
    $paginator = new LengthAwarePaginator(range(16, 30), 45, 15, 2, ['path' => '/records', 'pageName' => 'recordsPage']);
    $html = $paginator->links('vendor.pagination.tailwind', ['reactive' => true])->toHtml();
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $xpath = new DOMXPath($document);
    $navigation = $document->getElementsByTagName('nav')->item(0);

    expect($navigation->hasAttribute('x-on:change'))->toBeFalse();
    expect($xpath->query('//a[@rel="next"]')->item(0)->getAttribute('wire:click.prevent'))->toBe("nextPage('recordsPage')");
    expect($xpath->query('//select')->item(0)->getAttribute('wire:model.live'))->toBe('perPage');
});
