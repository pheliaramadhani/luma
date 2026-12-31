<?php

namespace Database\Factories;

use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subject>
 */
class SubjectFactory extends Factory
{
    protected $model = Subject::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => 'Mata Kuliah '.fake()->unique()->word(),
            'code' => fake()->optional()->bothify('MK-###'),
            'description' => fake()->optional()->sentence(),
            'credits' => fake()->optional()->numberBetween(1, 6),
            'semester' => fake()->optional()->randomElement(['1', '2', '3', '4', 'Ganjil', 'Genap']),
        ];
    }
}
