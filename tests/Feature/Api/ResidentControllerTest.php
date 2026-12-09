<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\Hash;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\get;

describe('ResidentController API & Web Endpoints', function () {
    beforeEach(function () {
        $this->admin = User::factory()->create([
            'name' => 'HOA President',
            'username' => 'president_test',
            'email' => 'president_test@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->staff = User::factory()->create([
            'name' => 'Secretariat Officer',
            'username' => 'secretariat_test',
            'email' => 'secretariat_test@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_STAFF,
            'is_active' => true,
        ]);

        $this->resident = User::factory()->create([
            'name' => 'Juan Dela Cruz',
            'username' => 'juan_test',
            'email' => 'juan_test@bagongnayon1hoa.org',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RESIDENT,
            'residency_type' => 'homeowner',
            'house_no' => 'Blk 12 Lot 4',
            'street_name' => 'Sampaguita St.',
            'emergency_contact_name' => 'Luzviminda Dela Cruz',
            'emergency_contact_phone' => '09171112233',
            'move_in_date' => '2018-03-15',
            'is_active' => true,
        ]);
    });

    it('redirects unauthenticated guests to admin login', function () {
        $response = get(route('admin.residents.index'));

        $response->assertRedirect(route('admin.login'));
    });

    it('blocks regular resident accounts from accessing the homeowners directory', function () {
        $response = actingAs($this->resident)->get(route('admin.residents.index'));

        $response->assertRedirect(route('admin.login'))
            ->assertSessionHas('error');
    });

    it('renders the resident directory view page for admin', function () {
        $response = actingAs($this->admin)->get(route('admin.residents.index'));

        $response->assertOk()
            ->assertViewIs('features.residents.index')
            ->assertViewHasAll(['residents', 'metrics', 'streets']);
    });

    it('returns JSON payload for resident directory when requested', function () {
        $response = actingAs($this->admin)->getJson(route('admin.residents.index'));

        $response->assertOk()
            ->assertJsonStructure([
                'success',
                'residents' => [
                    'data',
                    'links',
                    'meta',
                ],
                'metrics' => [
                    'total',
                    'homeowners',
                    'tenants',
                    'dependents',
                    'active',
                    'inactive',
                    'verified',
                    'unverified',
                ],
                'streets',
            ]);
    });

    it('filters residents by residency type', function () {
        User::factory()->create([
            'role' => User::ROLE_RESIDENT,
            'residency_type' => 'tenant',
            'name' => 'Maria Tenant',
        ]);

        $response = actingAs($this->admin)->getJson(route('admin.residents.index', [
            'residency_type' => 'tenant',
        ]));

        $response->assertOk();
        $data = $response->json('residents.data');
        expect(collect($data)->every(fn ($r) => $r['residency_type'] === 'tenant'))->toBeTrue();
    });

    it('filters residents by search query and street', function () {
        User::factory()->create([
            'role' => User::ROLE_RESIDENT,
            'name' => 'Unique Resident Guy',
            'street_name' => 'Camia St.',
        ]);

        $response = actingAs($this->admin)->getJson(route('admin.residents.index', [
            'q' => 'Unique Resident',
            'street' => 'Camia St.',
        ]));

        $response->assertOk();
        $data = $response->json('residents.data');
        expect($data)->toHaveCount(1);
        expect($data[0]['name'])->toBe('Unique Resident Guy');
    });

    it('registers a new resident via POST api.residents.store', function () {
        $payload = [
            'name' => 'Francisco Balagtas',
            'username' => 'fbalagtas',
            'email' => 'fbalagtas@bagongnayon1hoa.org',
            'mobile_number' => '09171234567',
            'residency_type' => 'homeowner',
            'house_no' => 'Blk 9 Lot 14',
            'street_name' => 'Rosal St.',
            'emergency_contact_name' => 'Juana Tiambeng',
            'emergency_contact_phone' => '09187654321',
            'move_in_date' => '2021-06-01',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'is_active' => true,
            'is_verified' => true,
        ];

        $response = actingAs($this->admin)->postJson(route('api.residents.store'), $payload);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('resident.name', 'Francisco Balagtas')
            ->assertJsonPath('resident.residency_type', 'homeowner');

        assertDatabaseHas('users', [
            'email' => 'fbalagtas@bagongnayon1hoa.org',
            'house_no' => 'Blk 9 Lot 14',
            'street_name' => 'Rosal St.',
            'emergency_contact_name' => 'Juana Tiambeng',
            'role' => User::ROLE_RESIDENT,
        ]);
    });

    it('validates required fields and mobile number format on registration', function () {
        $response = actingAs($this->admin)->postJson(route('api.residents.store'), [
            'name' => '',
            'email' => 'invalid-email',
            'mobile_number' => '12345',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email', 'mobile_number', 'residency_type', 'house_no', 'street_name']);
    });

    it('shows a single resident profile details via GET api.residents.show', function () {
        $response = actingAs($this->admin)->getJson(route('api.residents.show', $this->resident));

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('resident.id', $this->resident->id)
            ->assertJsonPath('resident.name', $this->resident->name);
    });

    it('updates resident information via PUT api.residents.update', function () {
        $payload = [
            'name' => 'Juan Dela Cruz Updated',
            'email' => $this->resident->email,
            'mobile_number' => '09199998888',
            'residency_type' => 'tenant',
            'house_no' => 'Blk 12 Lot 5',
            'street_name' => 'Sampaguita St.',
            'emergency_contact_name' => 'Maria Dela Cruz',
            'emergency_contact_phone' => '09170001122',
            'move_in_date' => '2019-01-01',
            'is_active' => true,
        ];

        $response = actingAs($this->admin)->putJson(route('api.residents.update', $this->resident), $payload);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('resident.name', 'Juan Dela Cruz Updated')
            ->assertJsonPath('resident.residency_type', 'tenant');

        assertDatabaseHas('users', [
            'id' => $this->resident->id,
            'name' => 'Juan Dela Cruz Updated',
            'residency_type' => 'tenant',
            'house_no' => 'Blk 12 Lot 5',
        ]);
    });

    it('toggles resident active status via PATCH api.residents.toggle-status', function () {
        expect($this->resident->is_active)->toBeTrue();

        $response = actingAs($this->admin)->patchJson(route('api.residents.toggle-status', $this->resident));

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('resident.is_active', false);

        expect($this->resident->fresh()->is_active)->toBeFalse();

        // Toggle back to active
        $response2 = actingAs($this->admin)->patchJson(route('api.residents.toggle-status', $this->resident));

        $response2->assertOk()
            ->assertJsonPath('resident.is_active', true);

        expect($this->resident->fresh()->is_active)->toBeTrue();
    });

    it('deletes a resident profile via DELETE api.residents.destroy', function () {
        $targetResident = User::factory()->create([
            'role' => User::ROLE_RESIDENT,
            'email' => 'todelete@bagongnayon1hoa.org',
        ]);

        $response = actingAs($this->admin)->deleteJson(route('api.residents.destroy', $targetResident));

        $response->assertOk()
            ->assertJsonPath('success', true);

        assertDatabaseMissing('users', [
            'id' => $targetResident->id,
        ]);
    });
});

it('rejects nonresident targets through every resident account endpoint', function (string $operation) {
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
    $target = User::factory()->create(['role' => 'staff', 'is_active' => true]);
    $payload = ['name' => 'Staff must remain unchanged', 'email' => $target->email, 'residency_type' => 'homeowner', 'house_no' => 'HOA Office', 'street_name' => 'Camia St.', 'is_active' => false];
    $this->actingAs($admin);

    $response = match ($operation) {
        'show' => $this->getJson(route('api.residents.show', $target)),
        'update' => $this->putJson(route('api.residents.update', $target), $payload),
        'delete' => $this->deleteJson(route('api.residents.destroy', $target)),
        'status' => $this->patchJson(route('api.residents.toggle-status', $target)),
    };
    $response->assertNotFound();
    expect($target->fresh()->role)->toBe('staff');
    expect($target->fresh()->is_active)->toBeTrue();
    expect($target->fresh()->name)->not->toBe('Staff must remain unchanged');
})->with(['show', 'update', 'delete', 'status']);
