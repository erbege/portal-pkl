<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Assessment
 */
class AssessmentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'placement_id' => $this->placement_id,
            'student_id' => $this->student_id,
            'assessor_id' => $this->assessor_id,
            'assessor_type' => $this->assessor_type,
            'assessment_type' => $this->assessment_type,
            'assessment_date' => $this->assessment_date?->format('Y-m-d'),
            'scores' => [
                'attitude' => [
                    'discipline' => $this->discipline_score,
                    'responsibility' => $this->responsibility_score,
                    'cooperation' => $this->cooperation_score,
                    'initiative' => $this->initiative_score,
                    'attendance' => $this->attendance_score,
                ],
                'skills' => [
                    'technical' => $this->technical_skill_score,
                    'communication' => $this->communication_score,
                    'problem_solving' => $this->problem_solving_score,
                    'work_quality' => $this->work_quality_score,
                    'work_speed' => $this->work_speed_score,
                ],
                'knowledge' => [
                    'knowledge' => $this->knowledge_score,
                    'application' => $this->application_score,
                ],
            ],
            'total_score' => $this->total_score,
            'grade' => $this->grade,
            'strengths' => $this->strengths,
            'weaknesses' => $this->weaknesses,
            'recommendations' => $this->recommendations,
            'comments' => $this->comments,
            'status' => $this->status,
            'assessor' => new UserResource($this->whenLoaded('assessor')),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
