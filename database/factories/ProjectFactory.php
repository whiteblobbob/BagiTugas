<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(3),
            'client_name' => fake()->name(),
            'budget' => fake()->numberBetween(1000, 100000),
            'status' => fake()->randomElement(['planning', 'implementing', 'finished']),
            'deadline' => fake()->dateTimeBetween('now', '+12 months'),
        ];
    }
}
