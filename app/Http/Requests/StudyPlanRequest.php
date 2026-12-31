<?php

namespace App\Http\Requests;

use App\Enums\PlannerStatus;
use App\Models\StudyPlan;
use App\Models\Subject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class StudyPlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        $plan = $this->route('plan');

        if ($plan instanceof StudyPlan) {
            return $this->user()->can('update', $plan);
        }

        $subjectId = $this->input('subject_id');

        $subject = $subjectId ? Subject::query()->find($subjectId) : null;

        return $subject instanceof Subject && $this->user()->can('update', $subject);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => trim((string) $this->input('title')),
            'notes' => $this->filled('notes') ? trim((string) $this->input('notes')) : null,
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $plan = $this->route('plan');

        return [
            'subject_id' => $plan instanceof StudyPlan
                ? ['sometimes', 'integer']
                : ['required', 'integer', Rule::in($this->user()->subjects()->pluck('id')->all())],
            'title' => ['required', 'string', 'min:2', 'max:150'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after:start_at'],
            'status' => ['required', Rule::enum(PlannerStatus::class)],
        ];
    }
}
