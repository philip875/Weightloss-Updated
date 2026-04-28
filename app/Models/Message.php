<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = [
        'chat_id',
        'sender_id',
        'sender_type',
        'message',
        'attachment',
        'type',
        'is_read',
        'email_notification_sent_at',
        'notification_intervals_sent',
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'email_notification_sent_at' => 'datetime',
        'notification_intervals_sent' => 'array',
    ];

    public function sender(): MorphTo
    {
        return $this->morphTo();
    }

    public function chat(): BelongsTo
    {
        return $this->belongsTo(Chat::class);
    }

    // REMOVE THIS ACCESSOR - It's causing the issue!
    // public function getSenderTypeAttribute($value)
    // {
    //     return $value === 'App\\Models\\Doctor' ? 'doctor' : 'user';
    // }

    // Add a helper method instead
    public function getDisplaySenderType()
    {
        if (str_contains($this->sender_type, 'Doctor')) {
            return 'doctor';
        } elseif (str_contains($this->sender_type, 'User')) {
            return 'user';
        }
        return 'unknown';
    }

    public function getMessageAttribute($value)
    {
        return $value;
    }

    // Check if a specific notification interval has been sent
    public function hasNotificationBeenSent($interval): bool
    {
        $sentIntervals = $this->notification_intervals_sent ?? [];
        return in_array($interval, $sentIntervals);
    }

    // Mark a notification interval as sent
    public function markNotificationAsSent($interval): void
    {
        $sentIntervals = $this->notification_intervals_sent ?? [];
        if (!in_array($interval, $sentIntervals)) {
            $sentIntervals[] = $interval;
            $this->update([
                'notification_intervals_sent' => $sentIntervals,
                'email_notification_sent_at' => now()
            ]);
        }
    }
}