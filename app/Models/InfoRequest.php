<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A single question raised by the prescriber against a patient's order,
 * awaiting customer response. While any row is 'open' the parent order
 * sits in status awaiting_customer_info.
 */
class InfoRequest extends Model
{
    use HasFactory;

    const STATUS_OPEN       = 'open';
    const STATUS_RESOLVED   = 'resolved';
    const STATUS_SUPERSEDED = 'superseded';

    protected $fillable = [
        'order_id',
        'doctor_id',
        'question',
        'customer_response',
        'status',
        'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function isOpen(): bool
    {
        return $this->status === self::STATUS_OPEN;
    }

    public function markResolved(string $response): void
    {
        $this->update([
            'customer_response' => $response,
            'status'            => self::STATUS_RESOLVED,
            'resolved_at'       => now(),
        ]);
    }
}
