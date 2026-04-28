<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'order_id',
        'user_id',
        'payment_id',
        'amount',
        'status',
        'payment_method',
        'payment_details',
        'payment_type',
        'related_payment_id',
        'refund_id',
        'payment_flow_status',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_details' => 'array',
    ];

    public function order(){
        return $this->belongsTo(Order::class);
    }
}
