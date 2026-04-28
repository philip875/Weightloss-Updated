<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_number',
        'user_id',
        'doctor_id',
        'dispensary_id',
        'subtotal',
        'tax',
        'shipping',
        'discount',
        'total',
        'status',
        'is_reorder',
        'amendment_status',
        'amendment_reason',
        'original_amount',
        'amount_difference',
        'is_prescribed',
        'notes'
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'shipping' => 'decimal:2',
        'discount' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            $lastOrder = self::orderBy('id', 'desc')->first();

            if ($lastOrder && preg_match('/^M(\d{2})(\d{5})$/', $lastOrder->order_number, $matches)) {
                $prefix = (int)$matches[1];
                $number = (int)$matches[2];

                $number++;

                if ($number > 99999) {
                    $number = 0;
                    $prefix++;
                }
            } else {
                $prefix = 0;
                $number = 10000;
            }

            $order->order_number = 'M' . str_pad($prefix, 2, '0', STR_PAD_LEFT) . str_pad($number, 5, '0', STR_PAD_LEFT);
        });
    }

    // Relationships
    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function dispensary()
    {
        return $this->belongsTo(Dispensary::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }


    public function statusHistory()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function shippingDetails()
    {
        return $this->hasOne(ShippingDetail::class);
    }

    public function payment()
    {
        return $this->hasMany(Payment::class);
    }

    public function refundRequests()
    {
        return $this->hasMany(RefundRequest::class);
    }

    public function latestRefundRequest()
    {
        return $this->hasOne(RefundRequest::class)->latest();
    }

    // Add notification relationship
    public function notifications()
    {
        return $this->hasMany(OrderNotification::class);
    }

    // Add GP email logs relationship
    public function gpEmailLogs()
    {
        return $this->hasMany(GpEmailLog::class);
    }

    // Methods
    public function updateStatus($status, $userId, $userType, $comment = null)
    {
        $this->status = $status;
        $this->save();
        return $this->statusHistory()->create([
            'user_id' => $userId,
            'user_type' => $userType,
            'status' => $status,
            'comment' => $comment,
        ]);
    }

    public function calculateTotals()
    {
        $this->subtotal = $this->items->sum('subtotal');
        $this->shipping = $this->shipping ?? 0.00;
        $this->tax = 0.00;
        $this->total = $this->subtotal + $this->shipping - $this->discount;
        if ($this->total < 0) {
            $this->total = 0.00;
        }
        $this->save();
        return $this;
    }

    public function hasActiveRefund()
    {
        return $this->refundRequests()
            ->whereIn('status', ['pending', 'approved', 'processed'])
            ->exists();
    }

    public function getTotalRefundedAttribute()
    {
        return $this->refundRequests()
            ->where('status', 'processed')
            ->sum('refund_amount');
    }

    // Scopes
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeForCustomer($query, $customerId)
    {
        return $query->where('user_id', $customerId);
    }

    public function scopeForDoctor($query, $doctorId)
    {
        return $query->where('doctor_id', $doctorId);
    }

    public function scopeForDispensary($query, $dispensaryId)
    {
        return $query->where('dispensary_id', $dispensaryId);
    }

public function reminder()
{
    return $this->hasOne(\App\Models\OrderReminder::class);
}

/**
 * Check if order has an active reminder
 */
public function hasActiveReminder()
{
    return $this->reminder && $this->reminder->is_active && !$this->reminder->isExpired();
}

/**
 * Get remaining time for reminder
 */
public function getReminderTime()
{
    if (!$this->hasActiveReminder()) {
        return null;
    }
    return $this->reminder->getRemainingTime();
}

/**
 * Get reminder progress percentage
 */
public function getReminderProgress()
{
    if (!$this->reminder) {
        return 0;
    }
    return $this->reminder->getTimeElapsedPercentage();
}

/**
 * Create a reminder for this order
 */
public function createReminder($days)
{
    // Ensure $days is an integer
    $days = (int) $days;

    $startDate = now();
    $endDate = now()->addDays($days);

    return $this->reminder()->updateOrCreate(
        ['order_id' => $this->id],
        [
            'reminder_days' => $days,
            'reminder_start_date' => $startDate,
            'reminder_end_date' => $endDate,
            'is_active' => true,
            'email_status' => []
        ]
    );
}
public function comments()
{
    return $this->hasMany(\App\Models\OrderComment::class);
}



public function isAmended()
{
    return $this->amendment_status === 'amended';
}

public function hasAmendments()
{
    return $this->amendments()->exists();
}

public function createAmendment($data)
{
    $originalAmount = $this->total;
    $newAmount = $data['total'] ?? 0;
    $amountDifference = $newAmount - $originalAmount;

    $amendment = $this->replicate();
    $amendment->fill([
        'status' => 'amended',
        'amendment_status' => 'amended',
        'amendment_reason' => $data['reason'] ?? null,
        'original_amount' => $originalAmount,
        'amount_difference' => $amountDifference,
    ]);
    $amendment->save();

    // Update original order
    $this->update([
        'status' => 'amended',
        'amendment_status' => 'original'
    ]);

    // Handle payment status
    if ($amountDifference > 0) {
        $amendment->payment()->create([
            'status' => 'pending',
            'amendment_payment_status' => 'to_be_paid',
            'amount' => $amountDifference
        ]);
    } elseif ($amountDifference < 0) {
        $amendment->payment()->create([
            'status' => 'pending',
            'amendment_payment_status' => 'to_be_refunded',
            'amount' => abs($amountDifference)
        ]);
    }

    return $amendment;
}
public function discounts()
    {
        return $this->belongsTo(Discount::class, 'discount_id');
    }


public function refundPayments()
{
    return $this->hasMany(Payment::class)->where('payment_type', 'amendment_refund');
}
public function originalPayment()
{
    return $this->hasOne(Payment::class)->where('payment_type', 'original')->orWhereNull('payment_type');
}

public function allPayments()
{
    return $this->hasMany(Payment::class);
}
public function additionalPayments()
{
    return $this->hasMany(Payment::class)->where('payment_type', 'amendment_additional');
}
public function getTotalPaidAttribute()
{
    return $this->allPayments()->where('status', 'paid')->where('amount', '>', 0)->sum('amount');
}

public function getPendingAmountAttribute()
{
    $totalPaid = $this->getTotalPaidAttribute();
    $totalRefunded = $this->getTotalRefundedAttribute();
    $orderTotal = $this->total;

    return max(0, $orderTotal - ($totalPaid - $totalRefunded));
}
public function canBeAmended()
{
    // Prescriber may amend any order that has reached prescribed (or its
    // amended successor) but has not yet been shipped. Once goods are in
    // transit, inventory and fulfilment are in play and amendments must go
    // through the refund/cancellation flow instead.
    return in_array($this->status, ['prescribed', 'amended'], true);
}

public function auditLogs()
{
    return $this->hasMany(OrderAuditLog::class)->orderBy('created_at');
}

public function infoRequests()
{
    return $this->hasMany(InfoRequest::class);
}

public function openInfoRequests()
{
    return $this->hasMany(InfoRequest::class)->where('status', InfoRequest::STATUS_OPEN);
}

public function consents()
{
    return $this->hasMany(PatientConsent::class);
}

public function prescriptions()
{
    return $this->hasMany(Prescription::class)->orderByDesc('issued_at');
}

public function latestPrescription()
{
    return $this->hasOne(Prescription::class)->latestOfMany('issued_at');
}
}
