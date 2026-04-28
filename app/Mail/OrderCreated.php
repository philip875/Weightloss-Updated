<?php

namespace App\Mail;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
class OrderCreated extends Mailable
{
    use Queueable, SerializesModels;
    public $order;
    public $recipientType;
    public function __construct(Order $order, $recipientType = 'customer')
    {
        $this->order = $order;
        $this->recipientType = $recipientType;
    }
    public function build()
    {
        try {
            $order = $this->order;
            $subject = "Order #{$this->order->id} - Confirmation";

            // if ($this->recipientType === 'doctor') {
            //     $subject = "New Order #{$this->order->id} Requires Approval";
            //     return $this->subject($subject)
            //           ->view('emails.orders.created_doctor', compact('order'));
            // } elseif ($this->recipientType === 'dispensary') {
            //     $subject = "New Order #{$this->order->id} Received";
            //     return $this->subject($subject)
            //           ->view('emails.orders.created_dispensary', compact('order'));
            // }

            return $this->subject($subject)
                      ->view('emails.orders.created_customer', compact('order'));
        } catch (\Exception $e) {
            Log::error('Error building OrderCreated email: ' . $e->getMessage(), [
                'order_id' => $this->order->id ?? 'unknown',
                'recipient_type' => $this->recipientType,
                'trace' => $e->getTraceAsString()
            ]);
            return $this->subject("Order Notification")
                        ->view('emails.orders.fallback', ['order' => $this->order]);
        }
    }
}
