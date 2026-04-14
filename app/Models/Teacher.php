<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Teacher extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'school_id',
        'nip',
        'position',
        'subject',
        'gender',
        'phone',
        'is_supervisor',
        'max_students',
        'is_active',
    ];

    protected $casts = [
        'is_supervisor' => 'boolean',
        'is_active' => 'boolean',
        'max_students' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function supervising(): HasMany
    {
        return $this->hasMany(PklApplication::class, 'supervisor_id');
    }

    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class, 'supervisor_id');
    }

    public function homeroomClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'homeroom_teacher_id');
    }

    public function getActiveStudentsCountAttribute(): int
    {
        return $this->placements()->where('status', 'active')->count();
    }

    public function canAcceptMoreStudents(): bool
    {
        if (!$this->is_supervisor || !$this->max_students) {
            return false;
        }
        return $this->active_students_count < $this->max_students;
    }
}
