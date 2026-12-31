<?php

namespace Database\Factories;

use App\Models\Material;
use App\Models\Subject;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Material>
 */
class MaterialFactory extends Factory
{
    protected $model = Material::class;

    public function definition(): array
    {
        $name = 'materi-'.Str::lower(Str::random(8)).'.pdf';

        return [
            'subject_id' => Subject::factory(),
            'title' => 'Materi '.fake()->unique()->word(),
            'description' => fake()->optional()->sentence(),
            'original_name' => $name,
            'file_path' => 'materials/1/'.Str::uuid().'.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => fake()->numberBetween(1024, 5_000_000),
        ];
    }
}
