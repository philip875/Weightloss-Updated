<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderStatusHistory extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'user_type',
        'status',
        'comment',
    ];
 protected $table = 'order_status_history';
    /**
     * Get the order that the status history belongs to.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Get the user who updated the status.
     */
    public function user()
    {
        return $this->morphTo();
    }
}