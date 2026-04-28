<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrescriptionReorderReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_id',
        'prescription_id',
        'prescription_item_id',
        'product_id',
        'medication_name',
        'duration_days',
        'supply_started_at',
        'expected_runout_at',
        'remind_at',
        'lead_time_days',
        'status',
        'sent_at',
        'dismissed_at',
        'spawned_repeat_order_id',
    ];

    protected $casts = [
        'supply_started_at' => 'date',
        'expected_runout_at' => 'date',
        'remind_at' => 'date',
        'sent_at' => 'datetime',
        'dismissed_at' => 'datetime',
        'lead_time_days' => 'integer',
        'duration_days' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function prescription()
    {
        return $this->belongsTo(Prescription::class);
    }

    public function prescriptionItem()
    {
        return $this->belongsTo(PrescriptionItem::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function spawnedRepeatOrder()
    {
        return $this->belongsTo(Order::class, 'spawned_repeat_order_id');
    }

    /* ─── Scopes ─────────────────────────────────────────────── */

    public function scopeDueToSend($query, ?\Carbon\Carbon $on = null)
    {
        $on = $on ?? now();
        return $query
            ->where('status', 'pending')
            ->whereDate('remind_at', '<=', $on->toDateString());
    }

    public function scopeActiveFor($query, int $userId)
    {
        return $query
            ->where('user_id', $userId)
            ->whereIn('status', ['pending', 'sent']);
    }

    /* ─── Helpers ────────────────────────────────────────────── */

    public function daysUntilRunout(): int
    {
        return max(0, now()->startOfDay()->diffInDays($this->expected_runout_at, false));
    }

    public function dismiss(): void
    {
        $this->forceFill([
            'status' => 'dismissed',
            'dismissed_at' => now(),
        ])->save();
    }

    public function markSent(): void
    {
        $this->forceFill([
            'status' => 'sent',
            'sent_at' => now(),
        ])->save();
    }
}
