<?php

namespace Database\Factories;

use App\Models\MilestoneComment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MilestoneComment>
 */
class MilestoneCommentFactory extends Factory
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
