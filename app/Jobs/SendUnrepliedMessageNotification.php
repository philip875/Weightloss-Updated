<?php

namespace App\Jobs;

use App\Models\Message;
use App\Models\User;
use App\Mail\UnrepliedMessageNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class SendUnrepliedMessageNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $messageId;
    protected $interval;

    public function __construct($messageId, $interval)
    {
        $this->messageId = $messageId;
        $this->interval = $interval;
    }

    public function handle()
    {
        try {
            Log::info('SendUnrepliedMessageNotification job started', [
                'message_id' => $this->messageId,
                'interval' => $this->interval
            ]);

            $message = Message::with(['chat.user', 'chat.doctor'])->find($this->messageId);

            if (!$message) {
                Log::error('Message not found', ['message_id' => $this->messageId]);
                return;
            }

            if (!$message->chat) {
                Log::error('Chat not found for message', ['message_id' => $message->id]);
                return;
            }

            if (!$message->chat->user) {
                Log::error('User not found for chat', [
                    'message_id' => $message->id,
                    'chat_id' => $message->chat_id
                ]);
                return;
            }

            Log::info('Message and relationships loaded successfully', [
                'message_id' => $message->id,
                'raw_sender_type' => $message->getAttributes()['sender_type'],
                'accessor_sender_type' => $message->sender_type,
                'is_read' => $message->is_read,
                'user_email' => $message->chat->user->email
            ]);

            // Check if message has been read
            if ($message->is_read) {
                Log::info('Message already read, skipping notification', ['message_id' => $message->id]);
                return;
            }

            // Check if user has replied
            $userReplied = Message::where('chat_id', $message->chat_id)
                ->where('created_at', '>', $message->created_at)
                ->where('sender_type', 'App\\Models\\User')
                ->exists();

            if ($userReplied) {
                Log::info('User has replied, skipping notification', ['message_id' => $message->id]);
                return;
            }

            // Check if this interval notification has already been sent
            if ($message->hasNotificationBeenSent($this->interval)) {
                Log::info('Notification already sent for this interval', [
                    'message_id' => $message->id,
                    'interval' => $this->interval
                ]);
                return;
            }

            $user = $message->chat->user;

            Log::info('About to send branded email', [
                'message_id' => $message->id,
                'user_email' => $user->email,
                'user_name' => $user->name,
                'interval' => $this->interval
            ]);

            // Send the branded email using the mail class
            try {
                Mail::to($user->email)->send(new UnrepliedMessageNotification($message, $user, $this->interval));

                Log::info('Branded email sent successfully', [
                    'message_id' => $message->id,
                    'user_email' => $user->email,
                    'interval' => $this->interval
                ]);

                // Mark notification as sent
                $message->markNotificationAsSent($this->interval);

                Log::info('Notification marked as sent', [
                    'message_id' => $message->id,
                    'interval' => $this->interval
                ]);

            } catch (\Exception $emailError) {
                Log::error('Failed to send branded email', [
                    'message_id' => $message->id,
                    'user_email' => $user->email,
                    'error' => $emailError->getMessage(),
                    'file' => $emailError->getFile(),
                    'line' => $emailError->getLine()
                ]);
                throw $emailError;
            }

        } catch (\Exception $e) {
            Log::error('Job failed completely', [
                'message_id' => $this->messageId,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }
}
