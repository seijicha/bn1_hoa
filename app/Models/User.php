<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_STAFF = 'staff';

    public const ROLE_RESIDENT = 'resident';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'google_id',
        'google_avatar',
        'mobile_number',
        'house_no',
        'street_name',
        'residency_type',
        'proof_of_residency_path',
        'role',
        'is_active',
        'email_verified_at',
        'last_login_at',
        'last_login_ip',
        'household_id',
        'emergency_contact_name',
        'emergency_contact_phone',
        'move_in_date',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_active' => 'boolean',
            'move_in_date' => 'date',
            'password' => 'hashed',
        ];
    }

    /**
     * Determine if the user has a specific role or one of the given roles.
     *
     * @param  string|array<int, string>  $roles
     */
    public function hasRole(string|array $roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles, true);
        }

        return $this->role === $roles;
    }

    /**
     * Determine if the user has any of the given roles.
     *
     * @param  array<int, string>  $roles
     */
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    /**
     * Determine if the user possesses administrative privileges.
     */
    public function isAdmin(): bool
    {
        return in_array($this->role, [
            self::ROLE_ADMIN,
            self::ROLE_STAFF,
        ], true);
    }

    /**
     * Determine if the user is HOA Staff.
     */
    public function isStaff(): bool
    {
        return $this->role === self::ROLE_STAFF;
    }

    /**
     * Determine if the user is a Homeowner or Resident.
     */
    public function isResident(): bool
    {
        return $this->role === self::ROLE_RESIDENT;
    }

    /**
     * Get a human-readable title for the user's assigned role.
     */
    public function roleLabel(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'Administrator',
            self::ROLE_STAFF => 'HOA Staff',
            default => 'Resident',
        };
    }

    /**
     * Get the role record associated with the user's role slug.
     *
     * @return BelongsTo<Role, $this>
     */
    public function roleModel(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role', 'name');
    }

    /**
     * Get all account verifications submitted by the user.
     *
     * @return HasMany<AccountVerification, $this>
     */
    public function verifications(): HasMany
    {
        return $this->hasMany(AccountVerification::class, 'user_id');
    }

    /**
     * Get all advisories authored/posted by the user.
     *
     * @return HasMany<Advisory, $this>
     */
    public function advisories(): HasMany
    {
        return $this->hasMany(Advisory::class, 'author_id');
    }

    /**
     * Get all community facilities created by the user.
     *
     * @return HasMany<Facility, $this>
     */
    public function facilities(): HasMany
    {
        return $this->hasMany(Facility::class, 'created_by');
    }

    /**
     * Get all facility reservations booked for this user.
     *
     * @return HasMany<FacilityReservation, $this>
     */
    public function facilityReservations(): HasMany
    {
        return $this->hasMany(FacilityReservation::class, 'user_id');
    }

    /**
     * Get all official receipts issued for this user.
     *
     * @return HasMany<OfficialReceipt, $this>
     */
    public function officialReceipts(): HasMany
    {
        return $this->hasMany(OfficialReceipt::class, 'user_id');
    }

    /**
     * Get the most recent account verification request.
     *
     * @return HasOne<AccountVerification, $this>
     */
    public function latestVerification(): HasOne
    {
        return $this->hasOne(AccountVerification::class, 'user_id')->latestOfMany();
    }

    /**
     * Get the household this user belongs to as a resident or dependent.
     *
     * @return BelongsTo<Household, $this>
     */
    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class, 'household_id');
    }

    /**
     * Get the household where this user is the designated household head.
     *
     * @return HasOne<Household, $this>
     */
    public function headedHousehold(): HasOne
    {
        return $this->hasOne(Household::class, 'household_head_id');
    }

    /**
     * Determine if the user has a specific permission via their assigned role.
     */
    public function hasPermissionTo(string $permission): bool
    {
        if ($this->role === self::ROLE_ADMIN) {
            return true;
        }

        return $this->roleModel?->hasPermission($permission) ?? false;
    }

    /**
     * Scope query to residents only.
     *
     * @param  Builder<User>  $query
     */
    public function scopeResidents($query)
    {
        return $query->where('role', self::ROLE_RESIDENT);
    }

    /**
     * Scope query to homeowners.
     *
     * @param  Builder<User>  $query
     */
    public function scopeHomeowners($query)
    {
        return $query->where('role', self::ROLE_RESIDENT)->where('residency_type', 'homeowner');
    }

    /**
     * Scope query to tenants.
     *
     * @param  Builder<User>  $query
     */
    public function scopeTenants($query)
    {
        return $query->where('role', self::ROLE_RESIDENT)->where('residency_type', 'tenant');
    }

    /**
     * Scope query to dependents.
     *
     * @param  Builder<User>  $query
     */
    public function scopeDependents($query)
    {
        return $query->where('role', self::ROLE_RESIDENT)->where('residency_type', 'dependent');
    }

    /**
     * Get a formatted human-readable residency type label.
     */
    public function residencyTypeLabel(): string
    {
        return match ($this->residency_type) {
            'homeowner' => 'Homeowner',
            'tenant' => 'Tenant',
            'dependent' => 'Dependent',
            default => 'Resident',
        };
    }

    /**
     * Get full street address in Bagong Nayon 1.
     */
    public function formattedAddress(): string
    {
        $parts = array_filter([$this->house_no, $this->street_name, 'Bagong Nayon 1, Antipolo City']);

        return implode(', ', $parts);
    }
}
