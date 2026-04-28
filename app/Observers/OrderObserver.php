<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\RefundRequest;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    public function updated(Order $order)
    {
        if ($order->isDirty('status') && in_array($order->status, ['cancelled', 'rejected'])) {
            $existingRefund = RefundRequest::where('order_id', $order->id)
                ->whereIn('status', ['pending', 'approved', 'processed'])
                ->first();

            if (!$existingRefund) {
                try {
                    $transactionId = null;

                    if ($order->payment) {
                        $transactionId = $order->payment->payment_id
                            ?? $order->payment->transaction_id
                            ?? null;
                    }

                    $currency = 'GBP';
                    if ($order->payment && $order->payment->payment_details) {
                        $paymentDetails = is_string($order->payment->payment_details)
                            ? json_decode($order->payment->payment_details, true)
                            : $order->payment->payment_details;

                        $currency = $paymentDetails['currency'] ?? 'GBP';
                    }

                    RefundRequest::create([
                        'order_id'       => $order->id,
                        'customer_id'    => $order->user_id,
                        'refund_amount'  => $order->total,
                        'currency'       => $currency,
                        'transaction_id' => $transactionId,
                        'reason'         => "Order {$order->status} - automatic refund request generated",
                        'status'         => 'pending',
                    ]);

                } catch (\Exception $e) {
                 }
            }
        }
    }
}
