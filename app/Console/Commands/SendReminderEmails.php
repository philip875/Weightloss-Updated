<?php

namespace App\Console\Commands;

use App\Models\OrderReminder;
use App\Jobs\SendReminderEmail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendReminderEmails extends Command
{
    protected $signature = 'reminders:send';
    protected $description = 'Send scheduled reminder emails to customers based on progress';

    public function handle()
    {
        $this->info('Checking for reminder emails to send...');
        $reminders = OrderReminder::where('is_active', true)
            ->where('reminder_end_date', '>', now())
            ->with(['order', 'order.customer'])
            ->get();

        if ($reminders->isEmpty()) {
            $this->info('No active reminders found.');
            return 0;
        }

        $percentages = [25, 50, 75, 100];
        $emailsQueued = 0;

        foreach ($reminders as $reminder) {
            $currentPercentage = $reminder->getTimeElapsedPercentage();

            foreach ($percentages as $percentage) {
                if ($reminder->shouldSendEmail($percentage)) {
                    SendReminderEmail::dispatch($reminder, $percentage);
                    $emailsQueued++;

                    Log::info("Queued {$percentage}% reminder email", [
                        'order_id' => $reminder->order->id,
                        'email' => $reminder->order->customer->email,
                        'percentage' => $percentage,
                    ]);
                }
            }
        }
        $this->info("Queued {$emailsQueued} reminder emails.");
        if ($emailsQueued > 0) {
            $this->info("Make sure your queue worker is running: php artisan queue:work");
        }
        return 0;
    }
}
