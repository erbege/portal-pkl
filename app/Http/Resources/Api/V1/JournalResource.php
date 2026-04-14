<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Journal
 */
class JournalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'placement_id' => $this->placement_id,
            'student_id' => $this->student_id,
            'date' => $this->date?->format('Y-m-d'),
            'activities' => $this->activities,
            'learning_outcomes' => $this->learning_outcomes,
            'challenges' => $this->challenges,
            'solutions' => $this->solutions,
            'attachments' => $this->formatAttachments($this->attachments),
            'photos' => $this->formatPhotos($this->photos),
            'status' => $this->status,
            'supervisor_feedback' => $this->supervisor_feedback,
            'mentor_feedback' => $this->mentor_feedback,
            'reviewed_by' => $this->reviewed_by,
            'reviewed_at' => $this->reviewed_at?->toIso8601String(),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }

    private function formatAttachments(?array $attachments): array
    {
        if (!$attachments)
            return [];

        return array_map(function ($path) {
            return url('storage/' . $path);
        }, $attachments);
    }

    private function formatPhotos(?array $photos): array
    {
        if (!$photos)
            return [];

        return array_map(function ($path) {
            return url('storage/' . $path);
        }, $photos);
    }
}
