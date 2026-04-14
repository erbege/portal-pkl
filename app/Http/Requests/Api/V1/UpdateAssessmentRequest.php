<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'discipline_score' => 'sometimes|numeric|min:0|max:100',
            'responsibility_score' => 'sometimes|numeric|min:0|max:100',
            'cooperation_score' => 'sometimes|numeric|min:0|max:100',
            'initiative_score' => 'sometimes|numeric|min:0|max:100',
            'attendance_score' => 'sometimes|numeric|min:0|max:100',
            'technical_skill_score' => 'sometimes|numeric|min:0|max:100',
            'communication_score' => 'sometimes|numeric|min:0|max:100',
            'problem_solving_score' => 'sometimes|numeric|min:0|max:100',
            'work_quality_score' => 'sometimes|numeric|min:0|max:100',
            'work_speed_score' => 'sometimes|numeric|min:0|max:100',
            'knowledge_score' => 'sometimes|numeric|min:0|max:100',
            'application_score' => 'sometimes|numeric|min:0|max:100',
            'strengths' => 'nullable|string',
            'weaknesses' => 'nullable|string',
            'recommendations' => 'nullable|string',
            'comments' => 'nullable|string',
        ];
    }
}
