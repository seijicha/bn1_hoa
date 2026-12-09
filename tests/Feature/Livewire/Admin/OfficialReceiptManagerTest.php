<?php

declare(strict_types=1);

use App\Livewire\Admin\OfficialReceiptManager;
use App\Models\AuditLog;
use App\Models\OfficialReceipt;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->permission = Permission::updateOrCreate(
        ['name' => 'finance.receipts'],
        [
            'display_name' => 'Official Receipts (OR) Issuance',
            'module' => 'Finance',
            'description' => 'Generate, print, and void official HOA payment receipts.',
        ]
    );

    $adminRole = Role::updateOrCreate(['name' => 'admin'], ['display_name' => 'Administrator']);
    $adminRole->permissions()->sync([$this->permission->id]);

    $this->admin = User::factory()->admin()->create();
});

it('renders the official receipt manager component and lists receipts', function () {
    OfficialReceipt::factory()->count(2)->create([
        'issued_by' => $this->admin->id,
    ]);

    Livewire::actingAs($this->admin)
        ->test(OfficialReceiptManager::class)
        ->assertStatus(200)
        ->assertSee('Official Receipts (OR)')
        ->assertSee('Total Collections')
        ->assertSee("Today's Collections")
        ->assertDontSee('Monthly Dues Revenue')
        ->assertDontSee('Voided Vouchers')
        ->assertDontSee('Monthly HOA Dues')
        ->assertDontSee('payment vouchers');
});

it('issues official receipt via Livewire modal and records audit event', function () {
    Livewire::actingAs($this->admin)
        ->test(OfficialReceiptManager::class)
        ->call('createReceipt')
        ->set('form.fields.payor_name', 'Maria Clara')
        ->set('form.fields.category', OfficialReceipt::CATEGORY_FACILITY_RENTAL)
        ->set('form.fields.amount', '600.00')
        ->set('form.fields.payment_method', OfficialReceipt::METHOD_CASH)
        ->set('form.fields.payment_date', now()->toDateString())
        ->set('form.fields.notes', 'Clubhouse booking fee')
        ->call('saveReceipt')
        ->assertHasNoErrors()
        ->assertDispatched('ui-modal-close', id: 'create-receipt-modal');

    $receipt = OfficialReceipt::where('payor_name', 'Maria Clara')->firstOrFail();
    expect($receipt->amount)->toBe('600.00')
        ->and($receipt->status)->toBe(OfficialReceipt::STATUS_ISSUED)
        ->and($receipt->issued_by)->toBe($this->admin->id);

    expect(AuditLog::where('action', 'finance.receipt_issue')->count())->toBe(1);
});

it('voids official receipt via Livewire modal with rationale', function () {
    $receipt = OfficialReceipt::factory()->create([
        'payor_name' => 'Juan Luna',
        'amount' => 1200.00,
        'issued_by' => $this->admin->id,
    ]);

    Livewire::actingAs($this->admin)
        ->test(OfficialReceiptManager::class)
        ->call('confirmVoidReceipt', $receipt->id)
        ->set('voidReason', 'Mistakenly issued duplicate receipt.')
        ->call('applyVoidReceipt')
        ->assertHasNoErrors()
        ->assertDispatched('ui-modal-close', id: 'void-receipt-modal');

    expect($receipt->fresh()->status)->toBe(OfficialReceipt::STATUS_VOIDED)
        ->and($receipt->fresh()->void_reason)->toBe('Mistakenly issued duplicate receipt.')
        ->and($receipt->fresh()->voided_by)->toBe($this->admin->id);

    expect(AuditLog::where('action', 'finance.receipt_void')->count())->toBe(1);
});

it('renders shared livewire pagination unconditionally and preserves URL filter aliases across page navigation', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

    Livewire::actingAs($admin)
        ->test(OfficialReceiptManager::class)
        ->assertSeeHtml('data-pagination')
        ->assertSeeHtml('data-livewire-pagination')
        ->assertSeeHtml('name="pagination_per_page"')
        ->assertSeeHtml('wire:model.live="perPage"');

    $dateFrom = now()->subDay()->toDateString();
    $dateTo = now()->toDateString();

    OfficialReceipt::factory()->count(16)->create([
        'payor_name' => 'Matching Payor',
        'category' => OfficialReceipt::CATEGORY_FACILITY_RENTAL,
        'payment_method' => OfficialReceipt::METHOD_GCASH,
        'status' => OfficialReceipt::STATUS_ISSUED,
        'payment_date' => $dateTo,
        'issued_by' => $admin->id,
    ]);
    OfficialReceipt::factory()->create([
        'payor_name' => 'Other Payor',
        'payment_method' => OfficialReceipt::METHOD_CASH,
        'issued_by' => $admin->id,
    ]);

    Livewire::actingAs($admin)
        ->withQueryParams([
            'q' => 'Matching',
            'category' => OfficialReceipt::CATEGORY_FACILITY_RENTAL,
            'method' => OfficialReceipt::METHOD_GCASH,
            'status' => OfficialReceipt::STATUS_ISSUED,
            'from' => $dateFrom,
            'to' => $dateTo,
            'per_page' => 10,
        ])
        ->test(OfficialReceiptManager::class)
        ->assertViewHas('receipts', fn ($receipts) => $receipts->total() === 16 && $receipts->count() === 10)
        ->call('gotoPage', 2)
        ->assertSet('paginators.page', 2)
        ->set('search', 'Matching Payor')
        ->assertSet('paginators.page', 1)
        ->assertViewHas('receipts', function ($receipts) use ($dateFrom, $dateTo) {
            parse_str((string) parse_url((string) $receipts->nextPageUrl(), PHP_URL_QUERY), $query);

            return $query['q'] === 'Matching Payor'
                && $query['category'] === OfficialReceipt::CATEGORY_FACILITY_RENTAL
                && $query['method'] === OfficialReceipt::METHOD_GCASH
                && $query['status'] === OfficialReceipt::STATUS_ISSUED
                && $query['from'] === $dateFrom
                && $query['to'] === $dateTo
                && $query['per_page'] === '10';
        })
        ->set('perPage', 25)
        ->assertSet('perPage', 25)
        ->assertViewHas('receipts', fn ($receipts) => $receipts->count() === 16)
        ->set('perPage', 999)
        ->assertSet('perPage', 15);
});

it('rejects non-collection receipt categories', function (string $category) {
    Livewire::actingAs($this->admin)
        ->test(OfficialReceiptManager::class)
        ->call('createReceipt')
        ->set('form.fields.payor_name', 'Maria Clara')
        ->set('form.fields.category', $category)
        ->set('form.fields.amount', '600.00')
        ->set('form.fields.payment_method', OfficialReceipt::METHOD_CASH)
        ->set('form.fields.payment_date', now()->toDateString())
        ->call('saveReceipt')
        ->assertHasErrors(['form.fields.category']);
})->with([
    OfficialReceipt::CATEGORY_MONTHLY_DUES,
    OfficialReceipt::CATEGORY_CONSTRUCTION_BOND,
    OfficialReceipt::CATEGORY_RFID_STICKER,
    OfficialReceipt::CATEGORY_CLEARANCE_CERTIFICATE,
    OfficialReceipt::CATEGORY_SPECIAL_ASSESSMENT,
    OfficialReceipt::CATEGORY_PENALTY_LATE_FEE,
]);
