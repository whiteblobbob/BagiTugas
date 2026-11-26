<?php

namespace Database\Factories;

use App\Models\LinkProject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LinkProject>
 */
class LinkProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'link' => fake()->url(),
        ];
    }
}
