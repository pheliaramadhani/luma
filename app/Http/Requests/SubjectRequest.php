<?php

namespace App\Http\Requests;

use App\Models\Subject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        $subject = $this->route('subject');

        if ($subject instanceof Subject) {
            return $this->user()->can('update', $subject);
        }

        return $this->user()?->isUser() === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'code' => $this->filled('code') ? strtoupper(trim((string) $this->input('code'))) : null,
            'description' => $this->filled('description') ? trim((string) $this->input('description')) : null,
            'semester' => $this->filled('semester') ? trim((string) $this->input('semester')) : null,
        ]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $subject = $this->route('subject');
        $ignoreId = $subject instanceof Subject ? $subject->getKey() : null;

        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:150',
                Rule::unique('subjects', 'name')
                    ->where('user_id', $this->user()?->id)
                    ->ignore($ignoreId),
            ],
            'code' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:2000'],
            'credits' => ['nullable', 'integer', 'min:1', 'max:12'],
            'semester' => ['nullable', 'string', 'max:30'],
            'color' => ['nullable', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ];
    }
}
