<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Chat extends Model
{
    protected $fillable = [
        'doctor_id',
        'user_id',
        'order_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class); 
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Scope to get chat for specific order
     */
    public function scopeForOrder($query, $orderId)
    {
        return $query->where('order_id', $orderId);
    }

    /**
     * Scope to get chats between user and doctor
     */
    public function scopeBetween($query, $userId, $doctorId)
    {
        return $query->where('user_id', $userId)
                    ->where('doctor_id', $doctorId);
    }

    /**
     * Get or create chat for specific order
     */
    public static function getForOrder($userId, $doctorId, $orderId, $title = null)
    {
        return static::firstOrCreate(
            [
                'user_id' => $userId,
                'doctor_id' => $doctorId,
                'order_id' => $orderId
            ],
            [
                'title' => $title ?? "Chat for Order #{$orderId}"
            ]
        );
    }
}