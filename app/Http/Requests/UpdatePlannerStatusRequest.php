<?php

namespace App\Http\Requests;

use App\Enums\PlannerStatus;
use App\Models\StudyPlan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePlannerStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        $plan = $this->route('plan');

        return $plan instanceof StudyPlan && $this->user()->can('update', $plan);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(PlannerStatus::class)],
        ];
    }
}
