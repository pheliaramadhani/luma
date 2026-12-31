<?php

namespace Database\Factories;

use App\Enums\TopicStatus;
use App\Models\Subject;
use App\Models\Topic;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Topic>
 */
class TopicFactory extends Factory
{
    protected $model = Topic::class;

    public function definition(): array
    {
        return [
            'subject_id' => Subject::factory(),
            'title' => 'Topik '.fake()->unique()->word(),
            'description' => fake()->optional()->sentence(),
            'status' => TopicStatus::NotStarted,
        ];
    }

    public function inProgress(): static
    {
        return $this->state(['status' => TopicStatus::InProgress]);
    }

    public function completed(): static
    {
        return $this->state(['status' => TopicStatus::Completed]);
    }
}
