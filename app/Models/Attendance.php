<?php

namespace App\Models;

use App\Traits\HasS3Files;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    use HasFactory, HasS3Files;

    protected $fillable = [
        'placement_id',
        'student_id',
        'date',
        'check_in',
        'check_out',
        'check_in_latitude',
        'check_in_longitude',
        'check_out_latitude',
        'check_out_longitude',
        'check_in_photo',
        'check_out_photo',
        'status',
        'notes',
        'is_verified',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'date' => 'date',
        'check_in' => 'datetime:H:i',
        'check_out' => 'datetime:H:i',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'check_in_latitude' => 'decimal:8',
        'check_in_longitude' => 'decimal:8',
        'check_out_latitude' => 'decimal:8',
        'check_out_longitude' => 'decimal:8',
    ];

    public function placement(): BelongsTo
    {
        return $this->belongsTo(Placement::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function getWorkingHoursAttribute(): ?float
    {
        if (!$this->check_in || !$this->check_out) {
            return null;
        }

        $checkIn = \Carbon\Carbon::parse($this->check_in);
        $checkOut = \Carbon\Carbon::parse($this->check_out);

        return round($checkOut->diffInMinutes($checkIn) / 60, 2);
    }

    public function isWithinGeofence(): bool
    {
        $company = $this->placement->company;

        if (!$this->check_in_latitude || !$this->check_in_longitude) {
            return true;
        }

        return $company->isWithinGeofence(
            $this->check_in_latitude,
            $this->check_in_longitude
        );
    }

    // S3 File Accessors
    public function getCheckInPhotoUrlAttribute(): ?string
    {
        return $this->getS3TemporaryUrl($this->check_in_photo);
    }

    public function getCheckOutPhotoUrlAttribute(): ?string
    {
        return $this->getS3TemporaryUrl($this->check_out_photo);
    }
}
