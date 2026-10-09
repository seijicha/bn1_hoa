<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AuditLog>
 */
class AuditLogFactory extends Factory
{
    protected $model = AuditLog::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'user_name' => fake()->name(),
            'user_role' => 'admin',
            'action' => fake()->randomElement(['user.create', 'user.update', 'user.delete', 'role.update', 'auth.admin_login']),
            'module' => fake()->randomElement(['Administration', 'Authentication', 'Roles', 'Users']),
            'description' => fake()->sentence(),
            'auditable_type' => User::class,
            'auditable_id' => 1,
            'old_values' => ['name' => 'Old Name'],
            'new_values' => ['name' => 'New Name'],
            'ip_address' => fake()->ipv4(),
            'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)',
        ];
    }
}
