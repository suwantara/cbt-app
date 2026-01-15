<?php

namespace Database\Factories;

use App\Models\Classroom;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory untuk model Material
 */
class MaterialFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(['pdf', 'video', 'link']);

        return [
            'classroom_id' => Classroom::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'type' => $type,
            'file_path' => $type !== 'link' ? 'materials/' . fake()->uuid() . ($type === 'pdf' ? '.pdf' : '.mp4') : null,
            'external_url' => $type === 'link' ? fake()->url() : null,
            'file_size' => $type !== 'link' ? fake()->numberBetween(100000, 10000000) : null,
            'order' => fake()->numberBetween(1, 10),
            'is_published' => true,
        ];
    }
}
