<?php

namespace App\Models;

use App\Traits\HasS3Files;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Student extends Model
{
    use HasFactory, SoftDeletes, HasS3Files;

    protected $fillable = [
        'user_id',
        'school_id',
        'class_id',
        'nis',
        'nisn',
        'gender',
        'birth_date',
        'birth_place',
        'address',
        'parent_name',
        'parent_phone',
        'skills',
        'pkl_status',
        'photo',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'skills' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function class(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(PklApplication::class);
    }

    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class);
    }

    public function currentPlacement(): HasOne
    {
        return $this->hasOne(Placement::class)->where('status', 'active');
    }

    public function latestPlacement(): HasOne
    {
        return $this->hasOne(Placement::class)->latestOfMany();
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

    // S3 File Accessors
    public function getPhotoUrlAttribute(): ?string
    {
        return $this->getS3TemporaryUrl($this->photo);
    }
}
