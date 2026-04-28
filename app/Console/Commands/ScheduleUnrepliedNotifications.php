<?php
namespace App\Console\Commands;

use App\Models\Message;
use App\Jobs\SendUnrepliedMessageNotification;
use Illuminate\Console\Command;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class ScheduleUnrepliedNotifications extends Command
{
    protected $signature = 'chat:schedule-notifications';
    protected $description = 'Schedule email notifications for unreplied messages';

    public function handle()
    {
        Log::info('Running chat:schedule-notifications command');

    $intervals = [
    '1m'  => 1,        // 1 minute
    '1h'  => 60,       // 1 hour = 60 minutes
    '4h'  => 240,      // 4 hours = 240 minutes
    '8h'  => 480,      // 8 hours = 480 minutes
    '24h' => 1440,     // 24 hours = 1440 minutes
];

        foreach ($intervals as $intervalKey => $minutes) {
            $cutoffTime = Carbon::now()->subMinutes($minutes);

            Log::info("Checking messages older than {$minutes} minutes", [
                'cutoff_time' => $cutoffTime,
                'interval' => $intervalKey
            ]);

            // Query the raw database value, not the accessor value
            $unrepliedMessages = Message::where('sender_type', 'App\\Models\\Doctor') // Raw database value
                ->where('created_at', '<=', $cutoffTime)
                ->where('is_read', false)
                ->get();

            Log::info("Found {$unrepliedMessages->count()} potential messages");

            foreach ($unrepliedMessages as $message) {
                // Check if user has replied
                $userReplied = Message::where('chat_id', $message->chat_id)
                    ->where('created_at', '>', $message->created_at)
                    ->where('sender_type', 'App\\Models\\User') // Raw database value
                    ->exists();

                if ($userReplied) {
                    Log::info('User already replied, skipping', ['message_id' => $message->id]);
                    continue;
                }

                if (!$message->hasNotificationBeenSent($intervalKey)) {
                    Log::info('Dispatching notification job', [
                        'message_id' => $message->id,
                        'interval' => $intervalKey
                    ]);

                    SendUnrepliedMessageNotification::dispatch($message->id, $intervalKey);
                } else {
                    Log::info('Notification already sent', [
                        'message_id' => $message->id,
                        'interval' => $intervalKey
                    ]);
                }
            }
        }

        $this->info('Unreplied message notifications scheduled successfully.');
        Log::info('chat:schedule-notifications command completed');
    }
}