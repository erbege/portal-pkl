<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\DispensationRequest
 */
class DispensationRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'school_id' => $this->school_id,
            'company_id' => $this->company_id,
            'start_date' => $this->start_date?->format('Y-m-d'),
            'end_date' => $this->end_date?->format('Y-m-d'),
            'duration' => $this->duration,
            'reason' => $this->reason,
            'description' => $this->description,
            'attachment' => $this->attachment ? url('storage/' . $this->attachment) : null,
            'status' => $this->status,
            'status_text' => $this->status_text,
            'rejection_reason' => $this->rejection_reason,
            'approved_by' => $this->approved_by,
            'approved_at' => $this->approved_at?->toIso8601String(),
            'students' => StudentResource::collection($this->whenLoaded('students')),
            'school' => new SchoolResource($this->whenLoaded('school')),
            'company' => new CompanyResource($this->whenLoaded('company')),
            'creator' => new UserResource($this->whenLoaded('creator')),
            'approver' => new UserResource($this->whenLoaded('approver')),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
