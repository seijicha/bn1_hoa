<?php

use App\Models\AccountVerification;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

it('streams only the recorded private proof with safe response headers', function () {
    Storage::fake('local');
    Storage::disk('local')->put('proofs_of_residency/proof.pdf', '%PDF-1.7 resident proof');
    Storage::disk('local')->put('secret.pdf', 'Private unrelated content');
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $resident = User::factory()->create(['role' => 'resident']);
    $ticket = AccountVerification::create(['user_id' => $resident->id, 'status' => 'pending', 'document_path' => 'proofs_of_residency/proof.pdf', 'submitted_at' => now()]);

    $this->actingAs($admin)->get(route('admin.verifications.document', $ticket).'?path=secret.pdf')
        ->assertOk()->assertHeader('Content-Type', 'application/pdf')
        ->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('Content-Security-Policy', 'sandbox')
        ->assertHeader('Cache-Control', 'no-store, private')->assertStreamedContent('%PDF-1.7 resident proof');
});

it('streams proofs from the configured s3 disk when filesystems default is s3', function () {
    config()->set('filesystems.default', 's3');
    Storage::fake('s3');
    Storage::disk('s3')->put('proofs_of_residency/r2-proof.pdf', '%PDF-1.7 r2 resident proof');
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $resident = User::factory()->create(['role' => 'resident']);
    $ticket = AccountVerification::create(['user_id' => $resident->id, 'status' => 'pending', 'document_path' => 'proofs_of_residency/r2-proof.pdf', 'submitted_at' => now()]);

    $this->actingAs($admin)->get(route('admin.verifications.document', $ticket))
        ->assertOk()->assertHeader('Content-Type', 'application/pdf')
        ->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('Content-Security-Policy', 'sandbox')
        ->assertHeader('Cache-Control', 'no-store, private')->assertStreamedContent('%PDF-1.7 r2 resident proof');
});

it('allows an active staff reviewer with the verification permission to view proofs', function () {
    Storage::fake('local');
    Storage::disk('local')->put('proofs_of_residency/photo.png', 'image bytes');
    $role = Role::create(['name' => 'staff', 'display_name' => 'HOA Staff']);
    $permission = Permission::create(['name' => 'residents.verifications', 'display_name' => 'Review', 'module' => 'Residents']);
    $role->permissions()->attach($permission);
    $staff = User::factory()->create(['role' => 'staff', 'is_active' => true]);
    $resident = User::factory()->create(['role' => 'resident']);
    $ticket = AccountVerification::create(['user_id' => $resident->id, 'status' => 'pending', 'document_path' => 'proofs_of_residency/photo.png', 'submitted_at' => now()]);

    $this->actingAs($staff)->get(route('admin.verifications.document', $ticket))->assertOk()->assertHeader('Content-Type', 'image/png');
});

it('returns 404 for missing unsafe or unrelated stored attachment paths', function (?string $path) {
    Storage::fake('local');
    Storage::disk('local')->put('secret.pdf', 'private');
    Storage::disk('local')->put('proofs_of_residency/unsafe.html', '<script>alert(1)</script>');
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $resident = User::factory()->create(['role' => 'resident']);
    $ticket = AccountVerification::create(['user_id' => $resident->id, 'status' => 'pending', 'document_path' => $path, 'submitted_at' => now()]);

    $this->actingAs($admin)->getJson(route('admin.verifications.document', $ticket))->assertNotFound();
})->with([null, 'proofs_of_residency/missing.pdf', '../secret.pdf', 'proofs_of_residency/../secret.pdf', 'secret.pdf', 'proofs_of_residency/unsafe.html', 'proofs_of_residency/..\\secret.pdf', "proofs_of_residency/invalid\0.pdf"]);

it('does not expose proofs for a resident account that has become administrative', function () {
    Storage::fake('local');
    Storage::disk('local')->put('proofs_of_residency/proof.pdf', '%PDF-1.7 proof');
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $ticket = AccountVerification::create(['user_id' => $admin->id, 'status' => 'pending', 'document_path' => 'proofs_of_residency/proof.pdf', 'submitted_at' => now()]);

    $this->actingAs($admin)->getJson(route('admin.verifications.document', $ticket))->assertNotFound();
});

it('denies document access to guests inactive and unprivileged accounts', function (?string $role, bool $active, int $status) {
    $resident = User::factory()->create(['role' => 'resident']);
    $ticket = AccountVerification::create(['user_id' => $resident->id, 'status' => 'pending', 'submitted_at' => now()]);
    if ($role) {
        $this->actingAs(User::factory()->create(['role' => $role, 'is_active' => $active]));
    }
    $this->getJson(route('admin.verifications.document', $ticket))->assertStatus($status);
})->with([[null, true, 401], ['resident', true, 403], ['staff', true, 403], ['admin', false, 403]]);
