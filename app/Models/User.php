<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Traits\HasS3Files;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, LogsActivity, HasS3Files;

    /**
     * Get activity log options for the model.
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email'])
            ->logOnlyDirty();
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'company_id',
        'school_id',
        'fcm_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the school this user manages (for school-admin)
     */
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the company this user manages (for company-admin)
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get placements where this user is the mentor
     */
    public function mentorPlacements()
    {
        return $this->hasMany(Placement::class, 'company_mentor_id');
    }

    /**
     * Get all conversations this user is part of
     */
    public function conversations()
    {
        return $this->belongsToMany(Conversation::class, 'conversation_participants')
            ->withPivot('last_read_at')
            ->withTimestamps();
    }

    /**
     * Get all messages sent by this user
     */
    public function messages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Get total unread messages count
     */
    public function unreadMessagesCount(): int
    {
        $count = 0;
        foreach ($this->conversations as $conversation) {
            $count += $conversation->unreadCount($this);
        }
        return $count;
    }

    /**
     * Start or get existing conversation with another user
     */
    public function startConversationWith(User $user): Conversation
    {
        return Conversation::findOrCreateDirect($this, $user);
    }

    // S3 File Accessors
    public function getAvatarUrlAttribute(): ?string
    {
        return $this->getS3TemporaryUrl($this->avatar);
    }
}

