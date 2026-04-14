<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Conversation extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'type',
        'title',
    ];

    /**
     * Get all participants in this conversation
     */
    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'conversation_participants')
            ->withPivot('last_read_at')
            ->withTimestamps();
    }

    /**
     * Get all messages in this conversation
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->orderBy('created_at', 'asc');
    }

    /**
     * Get the latest message in this conversation
     */
    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    /**
     * Get unread messages count for a specific user
     */
    public function unreadCount(User $user): int
    {
        $participant = $this->participants()->where('user_id', $user->id)->first();

        if (!$participant) {
            return 0;
        }

        $lastReadAt = $participant->pivot->last_read_at;

        if (!$lastReadAt) {
            return $this->messages()->where('sender_id', '!=', $user->id)->count();
        }

        return $this->messages()
            ->where('sender_id', '!=', $user->id)
            ->where('created_at', '>', $lastReadAt)
            ->count();
    }

    /**
     * Get the other participant in a direct conversation
     */
    public function otherParticipant(User $user): ?User
    {
        return $this->participants()->where('user_id', '!=', $user->id)->first();
    }

    /**
     * Mark conversation as read for a user
     */
    public function markAsReadFor(User $user): void
    {
        $this->participants()->updateExistingPivot($user->id, [
            'last_read_at' => now(),
        ]);
    }

    /**
     * Find or create a direct conversation between two users
     */
    public static function findOrCreateDirect(User $user1, User $user2): self
    {
        // Find existing direct conversation
        $conversation = self::where('type', 'direct')
            ->whereHas('participants', fn($q) => $q->where('user_id', $user1->id))
            ->whereHas('participants', fn($q) => $q->where('user_id', $user2->id))
            ->first();

        if ($conversation) {
            return $conversation;
        }

        // Create new conversation
        $conversation = self::create(['type' => 'direct']);
        $conversation->participants()->attach([$user1->id, $user2->id]);

        return $conversation;
    }
}
