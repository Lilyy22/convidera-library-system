<?php

namespace Database\Factories;

use App\Models\Role;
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
        $defaultRoleId = Role::query()->where('name', 'user')->value('id');

        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'role_id' => $defaultRoleId,
        ];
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

    public function admin(): static
    {
        return $this->state(fn (): array => [
            'role_id' => $this->resolveRoleId('admin'),
        ]);
    }

    public function staff(): static
    {
        return $this->state(fn (): array => [
            'role_id' => $this->resolveRoleId('staff'),
        ]);
    }

    public function user(): static
    {
        return $this->state(fn (): array => [
            'role_id' => $this->resolveRoleId('user'),
        ]);
    }

    private function resolveRoleId(string $roleName): ?int
    {
        return Role::query()->where('name', $roleName)->value('id');
    }
}
