<?php

namespace App\Models;

use App\Traits\HasS3Files;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PklApplication extends Model
{
    use HasFactory, SoftDeletes, HasS3Files;

    protected $fillable = [
        'student_id',
        'company_id',
        'supervisor_id',
        'applied_date',
        'start_date',
        'end_date',
        'motivation_letter',
        'cv_file',
        'documents',
        'status',
        'school_notes',
        'company_notes',
        'reviewed_by_school',
        'reviewed_by_company',
        'school_reviewed_at',
        'company_reviewed_at',
    ];

    protected $casts = [
        'applied_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'documents' => 'array',
        'school_reviewed_at' => 'datetime',
        'company_reviewed_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function supervisor(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'supervisor_id');
    }

    public function schoolReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by_school');
    }

    public function companyReviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by_company');
    }

    public function placement(): HasOne
    {
        return $this->hasOne(Placement::class, 'application_id');
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['submitted', 'school_review', 'company_review']);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'accepted');
    }

    // S3 File Accessors
    public function getCvFileUrlAttribute(): ?string
    {
        return $this->getS3TemporaryUrl($this->cv_file);
    }
}
