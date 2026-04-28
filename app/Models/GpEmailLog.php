<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\GpLocation;

class GpEmailLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'doctor_id',
        'customer_id',
        'gp_location_id',
        'recipient_email',
        'from_email',
        'subject',
        'gp_practice_name',
        'gp_practice_code',
        'patient_name',
        'patient_email',
        'email_content_preview',
        'order_items',
        'status',
        'sent_at',
        'delivered_at',
        'opened_at',
        'message_id',
        'error_message',
        'retry_count',
        'last_retry_at',
        'sent_from_ip',
        'sent_by_user_agent',
    ];

    protected $casts = [
        'order_items' => 'array',
        'sent_at' => 'datetime',
        'delivered_at' => 'datetime',
        'opened_at' => 'datetime',
        'last_retry_at' => 'datetime',
        'retry_count' => 'integer',
    ];

    /**
     * Get the order
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the doctor who sent the email
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Get the customer (patient)
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Get the GP location
     */
    public function gpLocation(): BelongsTo
    {
        return $this->belongsTo(GpLocation::class);
    }

    /**
     * Scopes
     */
    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeRecent($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    public function scopeByDoctor($query, $doctorId)
    {
        return $query->where('doctor_id', $doctorId);
    }

    public function scopeByGpLocation($query, $gpLocationId)
    {
        return $query->where('gp_location_id', $gpLocationId);
    }

    /**
     * Mark email as sent
     */
    public function markAsSent($messageId = null)
    {
        $this->update([
            'status' => 'sent',
            'sent_at' => now(),
            'message_id' => $messageId,
        ]);
    }

    /**
     * Mark email as failed
     */
    public function markAsFailed($errorMessage)
    {
        $this->update([
            'status' => 'failed',
            'error_message' => $errorMessage,
            'retry_count' => $this->retry_count + 1,
            'last_retry_at' => now(),
        ]);
    }

    /**
     * Mark email as delivered
     */
    public function markAsDelivered()
    {
        $this->update([
            'status' => 'sent',
            'delivered_at' => now(),
        ]);
    }

    /**
     * Mark email as opened
     */
    public function markAsOpened()
    {
        $this->update([
            'opened_at' => now(),
        ]);
    }
}
