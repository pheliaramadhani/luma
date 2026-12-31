<?php

namespace App\Http\Requests;

use App\Enums\TopicStatus;
use App\Models\Subject;
use App\Models\Topic;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TopicRequest extends FormRequest
{
    public function authorize(): bool
    {
        $subject = $this->route('subject');
        $topic = $this->route('topic');

        if ($topic instanceof Topic) {
            return $this->user()->can('update', $topic);
        }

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
        $topic = $this->route('topic');
        $subject = $this->route('subject') ?? ($topic instanceof Topic ? $topic->subject : null);
        $ignoreId = $topic instanceof Topic ? $topic->getKey() : null;

        return [
            'title' => [
                'required',
                'string',
                'min:2',
                'max:150',
                Rule::unique('topics', 'title')
                    ->where('subject_id', $subject?->id)
                    ->ignore($ignoreId),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::enum(TopicStatus::class)],
        ];
    }
}
