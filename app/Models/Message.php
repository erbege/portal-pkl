<?php

namespace App\Models;

use App\Traits\HasS3Files;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Message extends Model
{
    use SoftDeletes, HasS3Files;

    protected $fillable = [
        'conversation_id',
        'sender_id',
        'body',
        'attachment',
        'attachment_name',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    /**
     * Get the conversation this message belongs to
     */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    /**
     * Get the sender of this message
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Check if this message has an attachment
     */
    public function hasAttachment(): bool
    {
        return !empty($this->attachment);
    }

    /**
     * Get attachment URL (S3 temporary URL)
     */
    public function getAttachmentUrlAttribute(): ?string
    {
        if (!$this->hasAttachment()) {
            return null;
        }

        return $this->getS3TemporaryUrl($this->attachment);
    }

    /**
     * Check if the attachment is an image
     */
    public function isImageAttachment(): bool
    {
        if (!$this->hasAttachment()) {
            return false;
        }

        $extension = strtolower(pathinfo($this->attachment, PATHINFO_EXTENSION));
        return in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
    }
}
