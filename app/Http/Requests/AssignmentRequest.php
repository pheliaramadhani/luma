<?php

namespace App\Http\Requests;

use App\Enums\AssignmentStatus;
use App\Models\Assignment;
use App\Models\Subject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $assignment = $this->route('assignment');

        if ($assignment instanceof Assignment) {
            return $this->user()->can('update', $assignment);
        }

        $subject = $this->route('subject');

        if ($subject instanceof Subject) {
            return $this->user()->can('update', $subject);
        }

        return false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'title' => trim((string) $this->input('title')),
            'description' => $this->filled('description') ? trim((string) $this->input('description')) : null,
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $assignment = $this->route('assignment');
        $subject = $this->route('subject') ?? ($assignment instanceof Assignment ? $assignment->subject : null);
        $ignoreId = $assignment instanceof Assignment ? $assignment->getKey() : null;

        return [
            'title' => [
                'required',
                'string',
                'min:2',
                'max:150',
                Rule::unique('assignments', 'title')
                    ->where('subject_id', $subject?->id)
                    ->ignore($ignoreId),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'deadline' => ['required', 'date'],
            'status' => ['required', Rule::enum(AssignmentStatus::class)],
        ];
    }
}
