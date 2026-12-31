<?php

namespace Database\Factories;

use App\Enums\PlannerStatus;
use App\Models\StudyPlan;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyPlan>
 */
class StudyPlanFactory extends Factory
{
    protected $model = StudyPlan::class;

    public function definition(): array
    {
        $start = now()->startOfHour()->addDay();

        return [
            'subject_id' => Subject::factory(),
            'title' => 'Belajar '.fake()->unique()->word(),
            'notes' => fake()->optional()->sentence(),
            'start_at' => $start,
            'end_at' => $start->copy()->addHour(),
            'status' => PlannerStatus::Planned,
        ];
    }
}
