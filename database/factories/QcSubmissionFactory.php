<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class QcSubmissionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(3),
            'division' => fake()->randomElement(['design', 'video', 'copy']),
            'asset_url' => fake()->url(),
            'deadline' => fake()->dateTimeBetween('now', '+1 month'),
            'revision_number' => 1,
            'status' => 'draft',
            'notes' => fake()->sentence(),
        ];
    }
}
