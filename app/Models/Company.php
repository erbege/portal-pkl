<?php

namespace App\Models;

use App\Traits\HasS3Files;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory, SoftDeletes, HasS3Files;

    protected $fillable = [
        'user_id',
        'name',
        'business_field',
        'address',
        'city',
        'province',
        'postal_code',
        'phone',
        'email',
        'website',
        'logo',
        'contact_person',
        'contact_phone',
        'contact_email',
        'pkl_quota',
        'requirements',
        'description',
        'leader_name',
        'leader_position',
        'latitude',
        'longitude',
        'geofence_radius',
        'attendance_mode',
        'status',
        'is_verified',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'pkl_quota' => 'integer',
        'geofence_radius' => 'integer',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function applications(): HasMany
    {
        return $this->hasMany(PklApplication::class);
    }

    public function placements(): HasMany
    {
        return $this->hasMany(Placement::class);
    }

    public function getAvailableQuotaAttribute(): int
    {
        $activePlacements = $this->placements()->where('status', 'active')->count();
        return max(0, $this->pkl_quota - $activePlacements);
    }

    public function isWithinGeofence(float $lat, float $lng): bool
    {
        if (!$this->latitude || !$this->longitude) {
            return true; // No geofence set
        }

        $distance = $this->calculateDistance($lat, $lng, $this->latitude, $this->longitude);
        return $distance <= $this->geofence_radius;
    }

    private function calculateDistance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371000; // meters
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }

    // S3 File Accessors
    public function getLogoUrlAttribute(): ?string
    {
        return $this->getS3TemporaryUrl($this->logo);
    }
}
