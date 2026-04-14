<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\LeaveRequest
 */
class LeaveRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'student_id' => $this->student_id,
            'placement_id' => $this->placement_id,
            'start_date' => $this->start_date?->format('Y-m-d'),
            'end_date' => $this->end_date?->format('Y-m-d'),
            'duration' => $this->duration,
            'type' => $this->type,
            'type_text' => $this->type_text,
            'reason' => $this->reason,
            'attachment' => $this->attachment ? url('storage/' . $this->attachment) : null,
            'status' => $this->status,
            'status_text' => $this->status_text,
            'approved_by' => $this->approved_by,
            'approved_at' => $this->approved_at?->toIso8601String(),
            'rejection_reason' => $this->rejection_reason,
            'approver' => new UserResource($this->whenLoaded('approver')),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
