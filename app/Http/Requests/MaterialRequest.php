<?php

namespace App\Http\Requests;

use App\Models\Material;
use App\Models\Subject;
use Illuminate\Foundation\Http\FormRequest;

class MaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        $material = $this->route('material');

        if ($material instanceof Material) {
            return $this->user()->can('update', $material);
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
        $material = $this->route('material');
        $isUpdate = $material instanceof Material;

        return [
            'title' => ['required', 'string', 'min:2', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'file' => [
                $isUpdate ? 'nullable' : 'required',
                'file',
                'max:20480',
                'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,txt,md,jpg,jpeg,png,webp',
            ],
        ];
    }
}
