<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class OrderStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $previousStatus;
    public $comment;
    public $recipientType;

    /**
     * Create a new message instance.
     *
     * @param Order $order
     * @param string $previousStatus
     * @param string|null $comment
     * @param string $recipientType
     * @return void
     */
    public function __construct(Order $order, $previousStatus, $comment = null, $recipientType = 'customer')
    {
        $this->order = $order;
        $this->previousStatus = $previousStatus;
        $this->comment = $comment;
        $this->recipientType = $recipientType;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        try {
            $subject = "Order #{$this->order->id} - Status Updated";

            $view = 'emails.orders.status_updated_customer';

            if ($this->recipientType === 'dispensary') {
                $subject = "Order #{$this->order->id} - Update Notification";
                $view = 'emails.orders.status_updated_dispensary';
            }

            return $this->subject($subject)->view($view, [
                'order' => $this->order,
                'previousStatus' => $this->previousStatus,
                'comment' => $this->comment
            ]);
        } catch (\Exception $e) {
            Log::error('Error building OrderStatusUpdated email: ' . $e->getMessage(), [
                'order_id' => $this->order->id ?? 'unknown',
                'recipient_type' => $this->recipientType,
                'trace' => $e->getTraceAsString()
            ]);

            return $this->subject("Order Status Updated")
                        ->view('emails.orders.fallback', ['order' => $this->order]);
        }
    }
}
