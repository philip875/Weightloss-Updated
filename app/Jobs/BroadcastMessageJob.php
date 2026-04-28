<?php

namespace App\Jobs;

use App\Models\Chat;
use App\Models\Message;
use App\Services\ChatService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class BroadcastMessageJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 30;
    public $tries = 3;

    protected $messageId;
    protected $chatId;

    /**
     * Create a new job instance.
     */
    public function __construct(Message $message, Chat $chat)
    {
        // Store only IDs to avoid serialization issues
        $this->messageId = $message->id;
        $this->chatId = $chat->id;

        $this->onQueue('broadcasts');
    }

    public function handle(ChatService $chatService)
    {
        try {
            Log::info('BroadcastMessageJob started processing', [
                'message_id' => $this->messageId,
                'chat_id' => $this->chatId
            ]);

            // Reload fresh models from database to avoid serialization issues
            $message = Message::with('sender')->findOrFail($this->messageId);
            $chat = Chat::findOrFail($this->chatId);

            $chatService->broadcastMessage($message, $chat);

            Log::info('BroadcastMessageJob completed successfully', [
                'message_id' => $this->messageId,
                'chat_id' => $this->chatId
            ]);

        } catch (\Exception $e) {
            Log::error('BroadcastMessageJob failed: ' . $e->getMessage(), [
                'message_id' => $this->messageId,
                'chat_id' => $this->chatId,
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function failed(\Throwable $exception)
    {
        Log::critical('BroadcastMessageJob failed after all retries', [
            'message_id' => $this->messageId,
            'chat_id' => $this->chatId,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);
    }
}
