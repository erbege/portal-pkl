<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class StoreAssessmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_id' => 'required|exists:students,id',
            'assessment_type' => 'required|in:midterm,final',
            'discipline_score' => 'required|numeric|min:0|max:100',
            'responsibility_score' => 'required|numeric|min:0|max:100',
            'cooperation_score' => 'required|numeric|min:0|max:100',
            'initiative_score' => 'required|numeric|min:0|max:100',
            'attendance_score' => 'required|numeric|min:0|max:100',
            'technical_skill_score' => 'required|numeric|min:0|max:100',
            'communication_score' => 'required|numeric|min:0|max:100',
            'problem_solving_score' => 'required|numeric|min:0|max:100',
            'work_quality_score' => 'required|numeric|min:0|max:100',
            'work_speed_score' => 'required|numeric|min:0|max:100',
            'knowledge_score' => 'required|numeric|min:0|max:100',
            'application_score' => 'required|numeric|min:0|max:100',
            'strengths' => 'nullable|string',
            'weaknesses' => 'nullable|string',
            'recommendations' => 'nullable|string',
            'comments' => 'nullable|string',
        ];
    }
}
