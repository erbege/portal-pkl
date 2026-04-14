<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Student
 */
class StudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'school_id' => $this->school_id,
            'class_id' => $this->class_id,
            'nis' => $this->nis,
            'nisn' => $this->nisn,
            'gender' => $this->gender,
            'birth_date' => $this->birth_date?->format('Y-m-d'),
            'birth_place' => $this->birth_place,
            'address' => $this->address,
            'parent_name' => $this->parent_name,
            'parent_phone' => $this->parent_phone,
            'skills' => $this->skills,
            'pkl_status' => $this->pkl_status,
            'photo' => $this->photo ? url('storage/' . $this->photo) : null,
            'user' => new UserResource($this->whenLoaded('user')),
            'school' => new SchoolResource($this->whenLoaded('school')),
            'class' => new ClassResource($this->whenLoaded('class')),
            'current_placement' => new PlacementResource($this->whenLoaded('currentPlacement')),
        ];
    }
}
