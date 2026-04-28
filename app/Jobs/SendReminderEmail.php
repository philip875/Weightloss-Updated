<?php

namespace App\Jobs;

use App\Models\OrderReminder;
use App\Mail\ReminderEmail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendReminderEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $reminder;
    protected $percentage;

    /**
     * Create a new job instance.
     */
    public function __construct(OrderReminder $reminder, $percentage)
    {
        $this->reminder = $reminder;
        $this->percentage = $percentage;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            Log::info("Processing reminder email job", [
                'reminder_id' => $this->reminder->id,
                'percentage' => $this->percentage
            ]);

            // Check if email should be sent
            if ($this->reminder->shouldSendEmail($this->percentage)) {
                $order = $this->reminder->order;
                
                if (!$order) {
                    Log::error("Order not found for reminder", ['reminder_id' => $this->reminder->id]);
                    return;
                }

                $customer = $order->customer;
                
                if (!$customer) {
                    Log::error("Customer not found for order", ['order_id' => $order->id]);
                    return;
                }

                if (!$customer->email) {
                    Log::error("Customer email is empty", ['customer_id' => $customer->id]);
                    return;
                }

                Log::info("Sending reminder email", [
                    'order_id' => $order->id,
                    'customer_email' => $customer->email,
                    'percentage' => $this->percentage
                ]);

                // Send the email
                Mail::to($customer->email)->send(new ReminderEmail($order, $this->reminder, $this->percentage));

                // Mark email as sent
                $this->reminder->markEmailSent($this->percentage);
                
                Log::info("Reminder email sent successfully", [
                    'order_id' => $order->id,
                    'percentage' => $this->percentage
                ]);
            } else {
                Log::info("Email should not be sent", [
                    'reminder_id' => $this->reminder->id,
                    'percentage' => $this->percentage
                ]);
            }
        } catch (\Exception $e) {
            Log::error("SendReminderEmail job failed", [
                'reminder_id' => $this->reminder->id ?? 'unknown',
                'percentage' => $this->percentage,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            // Re-throw to mark job as failed
            throw $e;
        }
    }
}
