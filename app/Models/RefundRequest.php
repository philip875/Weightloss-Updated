<?php
// RefundRequest Model - Fixed
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RefundRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'customer_id',
        'refund_amount',
        'refunded_amount',
        'currency',
        'reason',
        'status',
        'transaction_id',
        'refund_transaction_id',
        'admin_notes',
        'processed_by',
        'processed_at'
    ];

    protected $casts = [
        'refund_amount' => 'decimal:2',
        'refunded_amount' => 'decimal:2',
        'processed_at' => 'datetime'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function processedBy()
    {
        return $this->belongsTo(SuperAdmin::class, 'processed_by');
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => 'bg-warning',
            'approved' => 'bg-info',
            'rejected' => 'bg-danger',
            'processed' => 'bg-success'
        ];

        return $badges[$this->status] ?? 'bg-secondary';
    }

    public function getRefundAmountInMinorUnitsAttribute()
    {
        return (int) ($this->refund_amount * 100);
    }
}
