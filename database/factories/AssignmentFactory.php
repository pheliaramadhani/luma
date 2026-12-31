<?php

namespace Database\Factories;

use App\Enums\AssignmentStatus;
use App\Models\Assignment;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Assignment>
 */
class AssignmentFactory extends Factory
{
    protected $model = Assignment::class;

    public function definition(): array
    {
        return [
            'subject_id' => Subject::factory(),
            'title' => 'Tugas '.fake()->unique()->word(),
            'description' => fake()->optional()->sentence(),
            'deadline' => now()->addDays(7),
            'status' => AssignmentStatus::NotStarted,
        ];
    }

    public function inProgress(): static
    {
        return $this->state(['status' => AssignmentStatus::InProgress]);
    }

    public function completed(): static
    {
        return $this->state(['status' => AssignmentStatus::Completed]);
    }

    public function overdue(): static
    {
        return $this->state([
            'deadline' => now()->subDays(2),
            'status' => AssignmentStatus::NotStarted,
        ]);
    }
}
