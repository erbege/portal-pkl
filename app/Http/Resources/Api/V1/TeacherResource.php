<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Teacher
 */
class TeacherResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'school_id' => $this->school_id,
            'nip' => $this->nip,
            'position' => $this->position,
            'subject' => $this->subject,
            'gender' => $this->gender,
            'phone' => $this->phone,
            'is_supervisor' => $this->is_supervisor,
            'max_students' => $this->max_students,
            'active_students_count' => $this->active_students_count,
            'is_active' => $this->is_active,
            'user' => new UserResource($this->whenLoaded('user')),
            'school' => new SchoolResource($this->whenLoaded('school')),
        ];
    }
}
