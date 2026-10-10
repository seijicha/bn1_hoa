<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'username' => fake()->unique()->userName(),
            'email' => fake()->unique()->safeEmail(),
            'mobile_number' => '09'.fake()->numerify('#########'),
            'house_no' => fake()->buildingNumber(),
            'street_name' => fake()->randomElement(['Sampaguita St.', 'Rosal St.', 'Ilang-Ilang St.', 'Camia St.', 'Gumamela St.', 'Santan St.', 'Jasmine St.', 'Dahlia St.']),
            'residency_type' => 'homeowner',
            'proof_of_residency_path' => null,
            'role' => User::ROLE_RESIDENT,
            'is_active' => true,
            'last_login_at' => null,
            'last_login_ip' => null,
            'household_id' => null,
            'emergency_contact_name' => fake()->name(),
            'emergency_contact_phone' => '09'.fake()->numerify('#########'),
            'move_in_date' => fake()->dateTimeBetween('-5 years', 'now')->format('Y-m-d'),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the residency type is homeowner.
     */
    public function homeowner(): static
    {
        return $this->state(fn (array $attributes) => [
            'residency_type' => 'homeowner',
        ]);
    }

    /**
     * Indicate that the residency type is tenant.
     */
    public function tenant(): static
    {
        return $this->state(fn (array $attributes) => [
            'residency_type' => 'tenant',
        ]);
    }

    /**
     * Indicate that the residency type is dependent.
     */
    public function dependent(): static
    {
        return $this->state(fn (array $attributes) => [
            'residency_type' => 'dependent',
        ]);
    }

    /**
     * Indicate that the user is an Administrator.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_ADMIN,
        ]);
    }

    /**
     * Indicate that the user is HOA Staff.
     */
    public function staff(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_STAFF,
        ]);
    }

    /**
     * Indicate that the user is a Security Guard.
     */
    public function guard(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_GUARD,
        ]);
    }

    /**
     * Indicate that the user is a Resident.
     */
    public function resident(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => User::ROLE_RESIDENT,
        ]);
    }

    /**
     * Indicate that the user account is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
