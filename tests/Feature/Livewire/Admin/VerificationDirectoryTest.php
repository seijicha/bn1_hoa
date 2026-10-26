<?php

use App\Livewire\Admin\VerificationDirectory;
use App\Models\AccountVerification;
use App\Models\AuditLog;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;

it('loads review details and links existing proofs through the protected endpoint', function () {
    Storage::fake('local');
    Storage::disk('local')->put('proofs_of_residency/proof.pdf', '%PDF-1.7 proof');
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $resident = User::factory()->create(['role' => 'resident']);
    $ticket = AccountVerification::create(['user_id' => $resident->id, 'document_type' => 'utility_bill', 'document_path' => 'proofs_of_residency/proof.pdf', 'status' => 'pending', 'submitted_at' => now(), 'admin_notes' => '<script>alert(1)</script>']);
    $component = Livewire::actingAs($admin)->test(VerificationDirectory::class)->call('showVerification', $ticket->id)
        ->assertDispatched('ui-modal-open', id: 'view-verification-modal')
        ->assertSee('View proof document')->assertSee(route('admin.verifications.document', $ticket))
        ->assertDontSee('proofs_of_residency/proof.pdf', false)->assertDontSee('<script>alert(1)</script>', false);
    Storage::disk('local')->delete('proofs_of_residency/proof.pdf');
    $component->call('showVerification', $ticket->id)->assertSee('The recorded attachment is unavailable.');
});

it('approves and rejects applications with account effects reviewer attribution and audit records', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $resident = User::factory()->unverified()->create(['role' => 'resident', 'is_active' => false]);
    $ticket = AccountVerification::create(['user_id' => $resident->id, 'status' => 'pending', 'submitted_at' => now()]);
    $component = Livewire::actingAs($admin)->test(VerificationDirectory::class)
        ->call('confirmReview', $ticket->id, 'approve')->set('form.admin_notes', 'Proof checked against original records.')
        ->call('approveVerification')->assertHasNoErrors()->assertDispatched('ui-modal-close', id: 'approve-verification-modal');
    expect($resident->fresh()->is_active)->toBeTrue();
    expect($resident->fresh()->email_verified_at)->not->toBeNull();
    expect($ticket->fresh()->reviewed_by)->toBe($admin->id);
    $component->call('confirmReview', $ticket->id, 'reject')->set('form.rejection_reason', 'Address does not match the reviewed proof.')
        ->call('rejectVerification')->assertHasNoErrors();
    expect($resident->fresh()->is_active)->toBeFalse();
    expect($ticket->fresh()->status)->toBe('rejected');
    expect($ticket->fresh()->rejection_reason)->toBe('Address does not match the reviewed proof.');
    expect(AuditLog::whereIn('action', ['verification.approve', 'verification.reject'])->count())->toBe(2);
});

it('requires meaningful rejection reasons and limits internal notes before saving', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $resident = User::factory()->create(['role' => 'resident', 'is_active' => false]);
    $ticket = AccountVerification::create(['user_id' => $resident->id, 'status' => 'pending', 'submitted_at' => now()]);
    Livewire::actingAs($admin)->test(VerificationDirectory::class)
        ->call('confirmReview', $ticket->id, 'reject')->set('form.rejection_reason', 'No')
        ->set('form.admin_notes', str_repeat('x', 1001))->call('rejectVerification')
        ->assertHasErrors(['form.rejection_reason', 'form.admin_notes'])
        ->assertSet('form.rejection_reason', 'No')->assertSee('at least 5 characters');
    expect($ticket->fresh()->status)->toBe('pending');
});

it('blocks stale review and delete confirmations without overwriting newer decisions', function (string $action) {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $resident = User::factory()->create(['role' => 'resident', 'is_active' => false]);
    $ticket = AccountVerification::create(['user_id' => $resident->id, 'status' => 'pending', 'submitted_at' => now()]);
    $component = Livewire::actingAs($admin)->test(VerificationDirectory::class)->call('confirmReview', $ticket->id, $action === 'deleteVerification' ? 'delete' : 'approve');
    $ticket->update(['status' => 'rejected']);
    $component->call($action)->assertHasErrors('reviewAction')->assertSee('changed since you opened it');
    expect($ticket->fresh()->status)->toBe('rejected');
    expect($resident->fresh()->is_active)->toBeFalse();
    expect(AuditLog::count())->toBe(0);
})->with(['approveVerification', 'deleteVerification']);

it('prevents duplicate outcomes while allowing a new review of a previous outcome', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $resident = User::factory()->create(['role' => 'resident', 'is_active' => true]);
    $ticket = AccountVerification::create(['user_id' => $resident->id, 'status' => 'approved', 'submitted_at' => now()]);
    Livewire::actingAs($admin)->test(VerificationDirectory::class)->call('confirmReview', $ticket->id, 'approve')
        ->call('approveVerification')->assertHasErrors('reviewAction')->assertSee('already been reviewed');
    expect(AuditLog::count())->toBe(0);
});

it('deletes only the selected ticket and retains the resident account', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $resident = User::factory()->create(['role' => 'resident']);
    $ticket = AccountVerification::create(['user_id' => $resident->id, 'status' => 'pending', 'submitted_at' => now()]);
    Livewire::actingAs($admin)->test(VerificationDirectory::class)->call('confirmReview', $ticket->id, 'delete')
        ->call('deleteVerification')->assertHasNoErrors()->assertSet('selectedVerificationId', null);
    expect(AccountVerification::find($ticket->id))->toBeNull();
    expect(User::find($resident->id))->not->toBeNull();
    expect(AuditLog::where('action', 'verification.delete')->exists())->toBeTrue();
});

it('combines URL filters and resets paginated application searches', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $resident = User::factory()->create(['role' => 'resident', 'name' => 'Matching Applicant', 'residency_type' => 'tenant', 'street_name' => 'Camia St.']);
    foreach (range(1, 12) as $number) {
        AccountVerification::create(['user_id' => $resident->id, 'status' => 'pending', 'submitted_at' => now()->subMinutes($number)]);
    }
    Livewire::actingAs($admin)->withQueryParams(['q' => 'Matching', 'status' => 'pending', 'residency_type' => 'tenant', 'street' => 'Camia St.', 'per_page' => 10])
        ->test(VerificationDirectory::class)->assertViewHas('verifications', fn ($tickets) => $tickets->total() === 12 && $tickets->count() === 10)
        ->call('gotoPage', 2)->set('street', 'Rosal St.')->assertSet('paginators.page', 1)
        ->assertSee('No applications match your filters')
        ->call('clearFilters')->assertSet('status', 'all')->assertSet('perPage', 10)
        ->set('perPage', 999)->assertSet('perPage', 15);
});

it('does not review a ticket that now belongs to a nonresident account', function () {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $resident = User::factory()->create(['role' => 'resident', 'is_active' => false]);
    $ticket = AccountVerification::create(['user_id' => $resident->id, 'status' => 'pending', 'submitted_at' => now()]);
    $component = Livewire::actingAs($admin)->test(VerificationDirectory::class)->call('confirmReview', $ticket->id, 'approve');
    $resident->update(['role' => 'staff']);
    $component->call('approveVerification')->assertNotFound();
    expect($resident->fresh()->is_active)->toBeFalse();
});

it('protects selected ticket and review status from direct client updates', function (string $property, mixed $value) {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    Livewire::actingAs($admin)->test(VerificationDirectory::class)->set($property, $value);
})->with([['selectedVerificationId', 123], ['selectedStatus', 'approved']])->throws(CannotUpdateLockedPropertyException::class);

it('rejects later review actions when permission is revoked', function () {
    $role = Role::create(['name' => 'staff', 'display_name' => 'HOA Staff']);
    $permission = Permission::create(['name' => 'residents.verifications', 'display_name' => 'Review', 'module' => 'Residents']);
    $role->permissions()->attach($permission);
    $staff = User::factory()->create(['role' => 'staff', 'is_active' => true]);
    $component = Livewire::actingAs($staff)->test(VerificationDirectory::class);
    $role->permissions()->detach();
    $component->call('showVerification', 123)->assertForbidden();
});

it('denies guest inactive and unprivileged verification access', function (?string $role, bool $active) {
    if ($role) {
        Livewire::actingAs(User::factory()->create(['role' => $role, 'is_active' => $active]));
    }
    Livewire::test(VerificationDirectory::class)->assertForbidden();
})->with([[null, true], ['resident', true], ['staff', true], ['admin', false]]);
