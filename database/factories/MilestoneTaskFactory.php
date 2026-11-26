<?php

namespace Database\Factories;

use App\Models\MilestoneTask;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MilestoneTask>
 */
class MilestoneTaskFactory extends Factory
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
            'status' => 'TODO',
        ];
    }
}
