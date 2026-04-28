<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Message;
use Illuminate\Support\Facades\Log;

class NewMessage implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    private $recipientId;
    private $recipientType;

    /**
     * Create a new event instance.
     *
     * @param Message $message
     * @param int $recipientId
     * @param string $recipientType (user or doctor)
     * @return void
     */
    public function __construct(Message $message, $recipientId, $recipientType = 'user')
    {
        $this->message = $message;
        $this->recipientId = $recipientId;
        $this->recipientType = $recipientType;

        // Add debug logging to track event creation
        Log::info('NewMessage event created', [
            'message_id' => $message->id,
            'chat_id' => $message->chat_id,
            'sender_type' => $message->sender_type,
            'sender_id' => $message->sender_id,
            'recipient_type' => $recipientType,
            'recipient_id' => $recipientId
        ]);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        $channels = [];

        // Always broadcast to the general chat channel
        $channels[] = new PrivateChannel("chat.{$this->message->chat_id}");

        // Add recipient-specific channel
        if ($this->recipientType === 'doctor') {
            $channels[] = new PrivateChannel("doctor.chat.{$this->recipientId}");
        } else {
            $channels[] = new PrivateChannel("user.chat.{$this->recipientId}");
        }

        // Log the channels we're broadcasting to
        Log::info('Broadcasting message to channels', [
            'message_id' => $this->message->id,
            'channels' => array_map(function($channel) {
                return $channel->name;
            }, $channels)
        ]);

        return $channels;
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'new.message';
    }

    /**
     * Get the data to broadcast.
     *
     * @return array
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'chat_id' => $this->message->chat_id,
            'message' => $this->message->message,
            'attachment' => $this->message->attachment,
            'type' => $this->message->type,
            'sender_id' => $this->message->sender_id,
            'sender_type' => $this->message->sender_type,
            'sender_name' => $this->message->sender->name ?? 'Unknown',
            'created_at' => $this->message->created_at->toDateTimeString(),
        ];
    }
}
