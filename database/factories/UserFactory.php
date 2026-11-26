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
            'system_role' => 'USER',
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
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

    /**
     * Indicate that the model is a tech support account.
     */
    public function techSupport(): static
    {
        return $this->state(fn (array $attributes) => [
            'system_role' => 'TECH_SUPPORT',
        ]);
    }

    /**
     * Indicate that the model is a manager account.
     */
    public function manager(): static
    {
        return $this->state(fn (array $attributes) => [
            'system_role' => 'MANAGER',
        ]);
    }

    /**
     * Indicate that the model is a project lead account.
     */
    public function projectLead(): static
    {
        return $this->state(fn (array $attributes) => [
            'system_role' => 'PROJECT_LEAD',
        ]);
    }

    /**
     * Indicate that the model has no role assigned.
     */
    public function withoutRole(): static
    {
        return $this->state(fn (array $attributes) => [
            'system_role' => null,
        ]);
    }
}
