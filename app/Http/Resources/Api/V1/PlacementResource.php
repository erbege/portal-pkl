<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Placement
 */
class PlacementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'company_id' => $this->company_id,
            'supervisor_id' => $this->supervisor_id,
            'mentor_id' => $this->company_mentor_id,
            'start_date' => $this->start_date?->format('Y-m-d'),
            'end_date' => $this->end_date?->format('Y-m-d'),
            'department' => $this->department,
            'job_description' => $this->job_description,
            'status' => $this->status,
            'notes' => $this->notes,
            'duration_days' => $this->duration_days,
            'remaining_days' => $this->remaining_days,
            'progress_percentage' => $this->progress_percentage,
            'student' => new StudentResource($this->whenLoaded('student')),
            'company' => new CompanyResource($this->whenLoaded('company')),
            'supervisor' => new TeacherResource($this->whenLoaded('supervisor')),
            'mentor' => new UserResource($this->whenLoaded('mentor')),
        ];
    }
}
