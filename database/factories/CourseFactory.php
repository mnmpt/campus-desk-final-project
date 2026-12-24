<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'code' => strtoupper(fake()->unique()->bothify('CRS-###')),
            'description' => fake()->paragraph(),
            'credits' => fake()->numberBetween(1, 6),
            'capacity' => fake()->numberBetween(15, 40),
            'starts_on' => fake()->dateTimeBetween('now', '+3 months')->format('Y-m-d'),
            'ends_on' => fake()->dateTimeBetween('+4 months', '+8 months')->format('Y-m-d'),
            'status' => 'active',
        ];
    }
}
