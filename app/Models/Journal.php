<?php

namespace App\Models;

use App\Traits\HasS3Files;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Journal extends Model
{
    use HasFactory, SoftDeletes, HasS3Files;

    protected $fillable = [
        'placement_id',
        'student_id',
        'date',
        'activities',
        'learning_outcomes',
        'challenges',
        'solutions',
        'attachments',
        'photos',
        'status',
        'supervisor_feedback',
        'mentor_feedback',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'date' => 'date',
        'attachments' => 'array',
        'photos' => 'array',
        'reviewed_at' => 'datetime',
    ];

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }

    public function scopeNeedsReview($query)
    {
        return $query->where('status', 'submitted');
    }

    // S3 File Accessors
    public function getPhotoUrlsAttribute(): array
    {
        return $this->getS3TemporaryUrls($this->photos);
    }

    public function getAttachmentUrlsAttribute(): array
    {
        return $this->getS3TemporaryUrls($this->attachments);
    }
}
