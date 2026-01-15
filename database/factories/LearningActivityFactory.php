<?php

namespace Database\Factories;

use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory untuk model LearningActivity
 */
class LearningActivityFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => User::factory()->create(['role' => 'student'])->id,
            'material_id' => Material::factory(),
            'accessed_at' => fake()->dateTimeBetween('-1 month', 'now'),
            'duration_seconds' => fake()->numberBetween(60, 3600),
            'is_completed' => fake()->boolean(70),
        ];
    }
}
