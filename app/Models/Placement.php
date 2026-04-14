<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Placement extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'application_id',
        'student_id',
        'company_id',
        'supervisor_id',
        'company_mentor_id',
        'start_date',
        'end_date',
        'department',
        'job_description',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(PklApplication::class, 'application_id');
    }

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

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'company_mentor_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function journals(): HasMany
    {
        return $this->hasMany(Journal::class);
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }

    public function getDurationDaysAttribute(): int
    {
        return $this->start_date->diffInDays($this->end_date);
    }

    public function getRemainingDaysAttribute(): int
    {
        if ($this->status !== 'active') {
            return 0;
        }
        return max(0, now()->diffInDays($this->end_date, false));
    }

    public function getProgressPercentageAttribute(): float
    {
        $total = $this->duration_days;
        if ($total <= 0)
            return 100;

        $elapsed = $this->start_date->diffInDays(now());
        return min(100, round(($elapsed / $total) * 100, 1));
    }
}
