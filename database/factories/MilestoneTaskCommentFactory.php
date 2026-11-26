<?php

namespace Database\Factories;

use App\Models\MilestoneTaskComment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MilestoneTaskComment>
 */
class MilestoneTaskCommentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'text' => fake()->sentence(),
        ];
    }
}
