<?php
namespace App\Listeners;

use App\Events\MessageSent;
use App\Jobs\SendUnrepliedMessageNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ScheduleMessageNotifications
{
    public function handle(MessageSent $event)
    {
        $message = $event->message;

        Log::info('ScheduleMessageNotifications listener triggered', [
            'message_id' => $message->id,
            'sender_type' => $message->sender_type
        ]);

        // Check for doctor message (your accessor converts to 'doctor')
        if ($message->sender_type === 'doctor') {
            Log::info('Scheduling notifications for doctor message', ['message_id' => $message->id]);

            // For testing - schedule 1 minute delay
            SendUnrepliedMessageNotification::dispatch($message->id, '1m')->delay(Carbon::now()->addMinute(1));

            Log::info('Notification job dispatched', ['message_id' => $message->id, 'delay' => '1 minute']);
        } else {
            Log::info('Not a doctor message, skipping notifications', [
                'message_id' => $message->id,
                'sender_type' => $message->sender_type
            ]);
        }
    }
}
