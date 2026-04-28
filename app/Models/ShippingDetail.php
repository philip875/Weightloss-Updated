<?php



namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShippingDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'recipient_name',
        'address_line1',
        'address_line2',
        'city',
        'state',
        'postal_code',
        'country',
        'phone_number',
        'tracking_number',
        'order_identifier',
        'shipping_carrier',
        'shipped_at',
        'delivered_at',
        'delivery_notes',
        'shipping_reference',
        'royal_mail_order_id',
        'label_url',

    ];

    protected $casts = [
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    /**
     * Get the order that the shipping details belong to.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Mark the order as shipped.
     */
    public function markAsShipped($trackingNumber = null, $carrier = null)
    {
        $this->shipped_at = now();
        if ($trackingNumber) {
            $this->tracking_number = $trackingNumber;
        }

        if ($carrier) {
            $this->shipping_carrier = $carrier;
        }

        $this->save();

        // Update the order status
        $this->order->updateStatus('shipped',
            auth()->id(),
            get_class(auth()->user()),
            'Order has been shipped.'
        );

        return $this;
    }

    /**
     * Mark the order as delivered.
     */
    public function markAsDelivered($notes = null)
    {
        $this->delivered_at = now();

        if ($notes) {
            $this->delivery_notes = $notes;
        }

        $this->save();

        // Update the order status
        $this->order->updateStatus('delivered',
            auth()->id(),
            get_class(auth()->user()),
            'Order has been delivered.'
        );

        return $this;
    }
}
