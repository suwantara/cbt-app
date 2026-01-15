<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory untuk model Classroom
 */
class ClassroomFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(3),
            'code' => strtoupper(fake()->unique()->lexify('???-???')),
            'description' => fake()->paragraph(),
            'teacher_id' => User::factory()->create(['role' => 'teacher'])->id,
            'is_active' => true,
        ];
    }
}
