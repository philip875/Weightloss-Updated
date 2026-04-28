<?php

namespace App\Services;

use App\Models\Chat;
use App\Models\Message;
use App\Models\User;
use App\Models\Doctor;
use Illuminate\Support\Facades\Log;
use Pusher\Pusher;
use App\Jobs\BroadcastMessageJob;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Jobs\SendDoctorMessageEmail;

class ChatService
{
    protected $pusher;

    public function __construct()
    {
        $this->initializePusher();
    }

    /**
     * Initialize Pusher instance
     */
    private function initializePusher()
    {
        try {
            $key = config('broadcasting.connections.pusher.key');
            $secret = config('broadcasting.connections.pusher.secret');
            $appId = config('broadcasting.connections.pusher.app_id');
            $cluster = config('broadcasting.connections.pusher.options.cluster');
            $useTLS = config('broadcasting.connections.pusher.options.useTLS', true);

            if (empty($key) || empty($secret) || empty($appId)) {
                Log::warning('Pusher configuration missing. Real-time chat disabled.', [
                    'key_present' => !empty($key),
                    'secret_present' => !empty($secret),
                    'app_id_present' => !empty($appId),
                ]);
                $this->pusher = null;
                return;
            }

            $this->pusher = new Pusher(
                $key,
                $secret,
                $appId,
                [
                    'cluster' => $cluster ?: 'ap2',
                    'useTLS' => $useTLS,
                    'encrypted' => true
                ]
            );

            Log::info('Pusher initialized successfully for chat', [
                'cluster' => $cluster,
                'useTLS' => $useTLS
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to initialize Pusher for chat: ' . $e->getMessage());
            $this->pusher = null;
        }
    }

    /**
     * Broadcast message to real-time channels
     */
    public function broadcastMessage(Message $message, Chat $chat)
    {

        if (!$this->pusher) {
            Log::warning('Pusher not initialized, cannot broadcast message. Message saved to database only.');
            return false;
        }

        try {
            $messageData = $this->prepareMessageData($message);

            // Broadcast to doctor channel
            $this->broadcastToChannel(
                "doctor.chat.{$chat->doctor_id}",
                'new.message',
                $messageData
            );

            // Broadcast to user channel
            $this->broadcastToChannel(
                "user.chat.{$chat->user_id}",
                'new.message',
                $messageData
            );

            // Broadcast to specific chat channel
            $this->broadcastToChannel(
                "chat.{$chat->id}",
                'new.message',
                $messageData
            );

            Log::info('Message broadcasted successfully', [
                'message_id' => $message->id,
                'chat_id' => $chat->id,
                'sender_type' => $message->sender_type
            ]);
            return true;

        } catch (\Exception $e) {
            Log::error('Failed to broadcast message: ' . $e->getMessage(), [
                'message_id' => $message->id,
                'chat_id' => $chat->id
            ]);
            return false;
        }
    }

    /**
     * Prepare message data for broadcasting
     */
  private function prepareMessageData(Message $message)
{
    $message->load(['sender', 'chat.order']);

    $orderInfo = $message->chat->order ?? null;

    return [
        'id' => $message->id,
        'chat_id' => $message->chat_id,
        'order_id' => $orderInfo ? $orderInfo->id : null,           // Add this
        'order_number' => $orderInfo ? $orderInfo->order_number : null, // Add this
        'message' => $message->message,
        'attachment' => $message->attachment,
        'type' => $message->type,
        'sender_id' => $message->sender_id,
        'sender_type' => $message->sender_type,
        'sender_name' => $message->sender->name ?? 'Unknown',
        'is_read' => $message->is_read,
        'created_at' => $message->created_at->toDateTimeString(),
        'formatted_time' => $message->created_at->format('M d h:iA'),
        'timestamp' => $message->created_at->timestamp
    ];
}

    /**
     * Broadcast message to specific channel
     */
 private function broadcastToChannel(string $channel, string $event, array $data)
{
    if (!$this->pusher) {
        return false;
    }

    try {
        $this->pusher->trigger($channel, $event, $data);

        Log::debug("Successfully broadcasted to {$channel} channel", [
            'event' => $event,
            'data_keys' => array_keys($data)
        ]);

        return true;
    } catch (\Exception $e) {
        Log::error("Failed to broadcast to {$channel}: " . $e->getMessage(), [
            'event' => $event,
            'channel' => $channel
        ]);
        return false;
    }
}

    /**
     * Broadcast typing indicator
     */
     public function broadcastTyping(Chat $chat, $senderId, $senderType, bool $isTyping = true)
{
    if (!$this->pusher) {
        Log::warning('Pusher not initialized, cannot broadcast typing indicator');
        return false;
    }

    try {
        $typingData = [
            'chat_id' => $chat->id,
            'sender_id' => $senderId,
            'sender_type' => $senderType,
            'is_typing' => $isTyping,
            'timestamp' => now()->timestamp
        ];

        Log::info('Broadcasting typing indicator', [
            'data' => $typingData,
            'channels' => [
                "doctor.chat.{$chat->doctor_id}",
                "user.chat.{$chat->user_id}",
                "chat.{$chat->id}"
            ]
        ]);

        // Broadcast to doctor channel
        $doctorResult = $this->broadcastToChannel(
            "doctor.chat.{$chat->doctor_id}",
            'user.typing',
            $typingData
        );

        // Broadcast to user channel
        $userResult = $this->broadcastToChannel(
            "user.chat.{$chat->user_id}",
            'user.typing',
            $typingData
        );

        // Broadcast to chat channel
        $chatResult = $this->broadcastToChannel(
            "chat.{$chat->id}",
            'user.typing',
            $typingData
        );

        $success = $doctorResult && $userResult && $chatResult;

        Log::info('Typing indicator broadcast results', [
            'doctor_channel' => $doctorResult,
            'user_channel' => $userResult,
            'chat_channel' => $chatResult,
            'overall_success' => $success
        ]);

        return $success;

    } catch (\Exception $e) {
        Log::error('Failed to broadcast typing indicator: ' . $e->getMessage(), [
            'chat_id' => $chat->id,
            'sender_id' => $senderId,
            'sender_type' => $senderType,
            'is_typing' => $isTyping
        ]);
        return false;
    }
}

    /**
     * Broadcast message read status
     */
    public function broadcastMessageRead(Chat $chat, $messageIds, $readerId, $readerType)
    {
        if (!$this->pusher) {
            return false;
        }

        try {
            $readData = [
                'chat_id' => $chat->id,
                'message_ids' => is_array($messageIds) ? $messageIds : [$messageIds],
                'reader_id' => $readerId,
                'reader_type' => $readerType,
                'read_at' => now()->toDateTimeString(),
                'timestamp' => now()->timestamp
            ];

            // Broadcast to doctor channel
            $this->broadcastToChannel(
                "doctor.chat.{$chat->doctor_id}",
                'messages.read',
                $readData
            );

            // Broadcast to user channel
            $this->broadcastToChannel(
                "user.chat.{$chat->user_id}",
                'messages.read',
                $readData
            );

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to broadcast message read status: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Broadcast user online status
     */
    public function broadcastUserOnlineStatus(Chat $chat, $userId, $userType, bool $isOnline = true)
    {
        if (!$this->pusher) {
            return false;
        }

        try {
            $statusData = [
                'chat_id' => $chat->id,
                'user_id' => $userId,
                'user_type' => $userType,
                'is_online' => $isOnline,
                'last_seen' => now()->toDateTimeString(),
                'timestamp' => now()->timestamp
            ];

            // Broadcast to doctor channel
            $this->broadcastToChannel(
                "doctor.chat.{$chat->doctor_id}",
                'user.status',
                $statusData
            );

            // Broadcast to user channel
            $this->broadcastToChannel(
                "user.chat.{$chat->user_id}",
                'user.status',
                $statusData
            );

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to broadcast user online status: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send message with real-time broadcasting
     */
  public function sendMessage(Chat $chat, $senderId, $senderType, $messageContent, $attachment = null, $messageType = 'text')
    {
        try {
            DB::beginTransaction();
            $message = Message::create([
                'chat_id' => $chat->id,
                'sender_id' => $senderId,
                'sender_type' => $senderType,
                'message' => $messageContent,
                'attachment' => $attachment,
                'type' => $messageType,
                'is_read' => false,
            ]);
            // Update chat timestamp in same transaction
            $chat->touch();
            DB::commit();
                BroadcastMessageJob::dispatch($message, $chat)->onQueue('broadcasts');
            return $message;
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to send message: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Mark messages as read and broadcast
     */
    public function markMessagesAsRead(Chat $chat, $readerId, $readerType, $messageIds = null)
    {
        try {
            $query = Message::where('chat_id', $chat->id)
                ->where('is_read', false);

            // If specific message IDs provided
            if ($messageIds) {
                $query->whereIn('id', is_array($messageIds) ? $messageIds : [$messageIds]);
            } else {
                // Mark all unread messages from the other party
                if ($readerType === 'App\\Models\\Doctor') {
                    $query->where('sender_type', 'App\\Models\\User');
                } else {
                    $query->where('sender_type', 'App\\Models\\Doctor');
                }
            }

            $messages = $query->get();
            $messageIds = $messages->pluck('id')->toArray();

            if (!empty($messageIds)) {
                // Update database
                Message::whereIn('id', $messageIds)->update(['is_read' => true]);

                // Broadcast read status
                $this->broadcastMessageRead($chat, $messageIds, $readerId, $readerType);

                Log::info('Messages marked as read and broadcasted', [
                    'chat_id' => $chat->id,
                    'reader_type' => $readerType,
                    'reader_id' => $readerId,
                    'message_count' => count($messageIds)
                ]);
            }

            return count($messageIds);

        } catch (\Exception $e) {
            Log::error('Failed to mark messages as read: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Get or create chat between user and doctor
     */
   // In your ChatService class, update the getOrCreateChat method:

/**
 * Get or create chat between user and doctor for specific order
 */
public function getOrCreateChat($userId, $doctorId, $orderId = null, $title = null)
{
    try {
        if ($orderId) {
            // For order-specific chat
            $chat = Chat::getForOrder($userId, $doctorId, $orderId, $title);
        } else {
            // For general chat (without order)
            $chat = Chat::firstOrCreate([
                'user_id' => $userId,
                'doctor_id' => $doctorId,
                'order_id' => null
            ], [
                'title' => $title ?? 'General Chat'
            ]);
        }

        Log::info('Chat retrieved/created', [
            'chat_id' => $chat->id,
            'user_id' => $userId,
            'doctor_id' => $doctorId,
            'order_id' => $orderId,
            'created' => $chat->wasRecentlyCreated
        ]);

        return $chat;

    } catch (\Exception $e) {
        Log::error('Failed to get/create chat: ' . $e->getMessage());
        throw $e;
    }
}

/**
 * Get all chats for a user with order information
 */
public function getUserChats($userId)
{
    return Chat::with(['doctor', 'order'])
               ->where('user_id', $userId)
               ->orderBy('updated_at', 'desc')
               ->get();
}

/**
 * Get all chats for a doctor with order information
 */
public function getDoctorChats($doctorId)
{
    return Chat::with(['user', 'order'])
               ->where('doctor_id', $doctorId)
               ->orderBy('updated_at', 'desc')
               ->get();
}

    /**
     * Check if Pusher is properly configured
     */
    public function isPusherConfigured(): bool
    {
        return $this->pusher !== null;
    }

    /**
     * Get chat statistics
     */
    public function getChatStats(Chat $chat, $userId, $userType)
    {
        try {
            $stats = [
                'total_messages' => $chat->messages()->count(),
                'unread_count' => $this->getUnreadCount($chat, $userId, $userType),
                'last_message' => $chat->messages()->latest()->first(),
                'participant_count' => 2, // Always 2 in doctor-patient chat
                'chat_created' => $chat->created_at,
                'last_activity' => $chat->updated_at
            ];

            return $stats;

        } catch (\Exception $e) {
            Log::error('Failed to get chat stats: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get unread message count for user
     */
    public function getUnreadCount(Chat $chat, $userId, $userType)
    {
        try {
            $query = Message::where('chat_id', $chat->id)
                ->where('is_read', false);

            // Count messages from the other party
            if ($userType === 'App\\Models\\Doctor') {
                $query->where('sender_type', 'App\\Models\\User');
            } else {
                $query->where('sender_type', 'App\\Models\\Doctor');
            }

            return $query->count();

        } catch (\Exception $e) {
            Log::error('Failed to get unread count: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Delete message and broadcast
     */
    public function deleteMessage(Message $message, Chat $chat, $deleterId, $deleterType)
    {
        try {
            // Soft delete or mark as deleted
            $message->update([
                'message' => '[Message deleted]',
                'attachment' => null,
                'type' => 'deleted'
            ]);

            // Broadcast deletion
            $deleteData = [
                'message_id' => $message->id,
                'chat_id' => $chat->id,
                'deleted_by' => $deleterId,
                'deleter_type' => $deleterType,
                'deleted_at' => now()->toDateTimeString()
            ];

            $this->broadcastToChannel("doctor.chat.{$chat->doctor_id}", 'message.deleted', $deleteData);
            $this->broadcastToChannel("user.chat.{$chat->user_id}", 'message.deleted', $deleteData);

            return true;

        } catch (\Exception $e) {
            Log::error('Failed to delete message: ' . $e->getMessage());
            return false;
        }
    }
}
