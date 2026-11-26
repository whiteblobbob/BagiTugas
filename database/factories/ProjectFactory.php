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
            'project_lead_id' => null,
            'name' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'client_name' => fake()->name(),
            'budget' => fake()->numberBetween(1000, 100000),
            'status' => fake()->randomElement(['PLANNING', 'IN_PROGRESS', 'FINISHED']),
            'deadline' => fake()->dateTimeBetween('now', '+12 months'),
        ];
    }
}
