<?php

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;

beforeEach(function () {
    View::share('errors', new ViewErrorBag);
});

it('keeps current admin navigation identifiable and unfinished destinations unavailable', function () {
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN, 'is_active' => true]);

    $response = $this->actingAs($admin)->get(route('admin.users.index'));

    $response->assertOk();
    $document = new DOMDocument;
    @$document->loadHTML($response->getContent());
    $query = new DOMXPath($document);
    $current = $query->query('//*[@id="admin-sidebar"]//a[@aria-current="page"]');
    expect($current)->toHaveCount(1);
    expect($current->item(0)->getAttribute('href'))->toBe(route('admin.users.index'));
    $unavailable = $query->query('//*[@id="admin-sidebar"]//a[@aria-disabled="true"]');
    expect($unavailable)->toHaveCount(0);
});

it('only renders modules granted to a staff role', function () {
    $role = new Role(['name' => 'staff']);
    $role->setRelation('permissions', collect([new Permission(['name' => 'residents.directory'])]));
    $staff = User::factory()->make(['role' => User::ROLE_STAFF]);
    $staff->setRelation('roleModel', $role);
    $this->actingAs($staff);

    $html = Blade::render('<x-layout.admin-sidebar />');

    expect($html)->toContain('Homeowners &amp; Tenants', route('admin.residents.index'))
        ->not->toContain('Account Verifications', 'User Management', 'Board Resolutions', 'Official Receipts (OR)');
});

it('renders the portal shell with resident portal routes and without admin links', function () {
    $resident = User::factory()->make(['role' => User::ROLE_RESIDENT]);
    $this->actingAs($resident);

    $html = view('layouts.app')->render();

    expect($html)->toContain(
        route('portal.dashboard'),
        route('portal.reservations.index'),
        route('portal.receipts.index'),
        route('portal.profile.index'),
        'Community advisories',
        route('public.contact')
    )->not->toContain('href="/bookings"', 'href="/vehicles"', 'href="/pets"', 'href="/documents"', '>Admin Console<');
    $document = new DOMDocument;
    @$document->loadHTML($html);
    expect($document->getElementById('main-content')->getAttribute('tabindex'))->toBe('-1');
    expect($document->getElementById('portal-sidebar')->getAttribute('aria-label'))->toBe('Resident navigation');
});

it('keeps account identity escaped and logout on the correct protected form', function (string $logoutRoute) {
    $user = User::factory()->make(['name' => '<script>unsafe()</script>', 'role' => User::ROLE_ADMIN]);
    $this->actingAs($user);

    $html = Blade::render('<x-commons.account-menu :logoutRoute="$logoutRoute" />', compact('logoutRoute'));

    expect($html)->toContain('&lt;script&gt;unsafe()', 'Account profile editing is not available yet.')
        ->not->toContain('<script>unsafe()</script>');
    $document = new DOMDocument;
    @$document->loadHTML($html);
    $query = new DOMXPath($document);
    $form = $document->getElementsByTagName('form')->item(0);
    expect($form->getAttribute('action'))->toBe(route($logoutRoute));
    expect(strtoupper($form->getAttribute('method')))->toBe('POST');
    expect($query->query('//form/input[@name="_token"]'))->toHaveCount(1);
    expect($query->query('//button[@type="submit"]'))->toHaveCount(1);
})->with(['admin.logout', 'logout']);

it('does not expose account actions to guests', function () {
    expect(Blade::render('<x-commons.account-menu />'))->not->toContain('Sign Out', 'User profile menu');
});

it('marks current public navigation and retains real footer contact destinations', function () {
    $response = $this->get(route('public.about'));

    $response->assertOk();
    $document = new DOMDocument;
    @$document->loadHTML($response->getContent());
    $query = new DOMXPath($document);
    expect($query->query('//nav[@aria-label="Main Navigation"]/a[@aria-current="page"]')->item(0)->getAttribute('href'))->toBe(route('public.about'));
    expect($query->query('//a[@href="tel:09197761188"]'))->toHaveCount(0);
    expect($query->query('//footer//a[@href="mailto:bagongnayon1hoa@gmail.com"]'))->toHaveCount(1);
    expect($query->query('//a[@href="#main-content"]'))->toHaveCount(1);
});

it('renders unavailable navigation as a non-navigable link across sidebar variants', function (string $variant) {
    $html = Blade::render('<x-ui.nav-link href="/not-implemented" label="Unavailable module" :variant="$variant" disabled active />', compact('variant'));

    $document = new DOMDocument;
    @$document->loadHTML($html);
    $link = $document->getElementsByTagName('a')->item(0);
    expect($link->getAttribute('aria-disabled'))->toBe('true');
    expect($link->hasAttribute('href'))->toBeFalse();
    expect($link->hasAttribute('aria-current'))->toBeFalse();
})->with(['top', 'subnav']);

it('associates each drawer trigger with its panel and keeps page content protected while open', function (string $layout, string $sidebarId, string $contentHook) {
    $this->actingAs(User::factory()->make(['role' => User::ROLE_ADMIN]));

    $html = view($layout)->render();

    $document = new DOMDocument;
    @$document->loadHTML($html);
    $query = new DOMXPath($document);
    $trigger = $query->query('//button[@data-toggle="sidebar"]')->item(0);
    expect($trigger->getAttribute('aria-controls'))->toBe($sidebarId);
    expect($trigger->getAttribute('aria-label'))->toBe('Open navigation');
    expect($document->getElementById($sidebarId)->hasAttribute('x-bind:inert'))->toBeTrue();
    expect($query->query('//*[@'.$contentHook.']')->item(0)->hasAttribute('x-bind:inert'))->toBeTrue();
    expect($query->query('//a[@href="#main-content"]'))->toHaveCount(1);
    expect($query->query('//button[@aria-label="Close navigation"]'))->toHaveCount(1);
})->with([
    'admin' => ['layouts.admin', 'admin-sidebar', 'data-admin-main'],
    'portal' => ['layouts.app', 'portal-sidebar', 'data-portal-main'],
]);
