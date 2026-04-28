<?php
namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Chat;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Models\ConsultationResponse;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Services\ChatService;
use App\Models\ConsultationUserAnswer;
use App\Models\Order;
use App\Repositories\Interfaces\EmailRepositoryInterface;

class ChatController extends Controller
{
    protected $orderRepository;
    protected $chatService;
    protected $emailRepository;
     public function __construct(OrderRepositoryInterface $orderRepository, ChatService $chatService, EmailRepositoryInterface $emailRepository)
    {
        $this->orderRepository = $orderRepository;
        $this->chatService = $chatService;
        $this->emailRepository = $emailRepository;

    }

 public function index(Request $request)
{
    $user = Auth::user()->load('profilePhoto');
    $orderId = $request->order_id;

    // If order_id is provided, get chat for that specific order
    if ($orderId) {
        $order = $this->orderRepository->getOrderById($orderId);
        if (!$order || $order->user_id !== $user->id) {
            return redirect()->route('dashboard')->with('error', 'Order not found or access denied.');
        }

        // Get or create chat for this specific order
        $chat = $this->chatService->getOrCreateChat(
            $user->id,
            $order->doctor_id,
            $orderId,
            "Chat for Order #{$order->order_number}"
        );
    } else {
        // General chat (no specific order)
        $chat = Chat::where('user_id', $user->id)
                    ->whereNull('order_id')  // Only general chats
                    ->with('doctor.profilePhoto')
                    ->first();

        if (!$chat && $user->doctor_id) {
            $chat = $this->chatService->getOrCreateChat($user->id, $user->doctor_id);
            $chat->load('doctor');
        }
    }

    if (!$chat) {
        return redirect()->route('dashboard')->with('error', 'You cannot start a chat until your doctor initiates the conversation.');
    }

    $orderDetails = null;
    if ($orderId) {
        $orderDetails = $this->orderRepository->getOrderById($orderId);
    }

    $messages = $chat->messages()->with('sender')->orderBy('created_at')->get();
    $responses = ConsultationUserAnswer::where('user_id', Auth::id())->get();
    $orderlist = Order::where('user_id', Auth::id())->get(['id', 'order_number']);
    return view('customer.pages.patient.chat.chat', compact('chat', 'messages', 'user', 'responses', 'orderDetails','orderlist'));
}

public function sendMessage(Request $request)
{
    // Debug: Log the request data
    \Log::info('Message send request:', [
        'message' => $request->message,
        'has_attachment' => $request->hasFile('attachment'),
        'attachment_name' => $request->hasFile('attachment') ? $request->file('attachment')->getClientOriginalName() : null,
        'all_data' => $request->all()
    ]);

    $validator = Validator::make($request->all(), [
        'chat_id' => 'required|exists:chats,id',
        'message' => 'nullable|string',
        'attachment' => 'nullable|file|max:51200', // Increased to 50MB for videos
    ]);

    // Custom validation: require either message or attachment
    if (empty($request->message) && !$request->hasFile('attachment')) {
        return response()->json([
            'status' => 'error',
            'message' => 'Either message or attachment is required.'
        ], 422);
    }

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'message' => $validator->errors()->first()
        ], 422);
    }

    try {
        $user = Auth::user();
        $chat = Chat::with('doctor')->findOrFail($request->chat_id);

        if ($chat->user_id !== $user->id) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $attachmentPath = null;
        $messageType = 'text';

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $extension = strtolower($file->getClientOriginalExtension()); // Make sure it's lowercase

            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                $messageType = 'image';
            } elseif (in_array($extension, ['mp3', 'wav', 'ogg', 'm4a'])) {
                $messageType = 'audio';
            } elseif (in_array($extension, ['mp4', 'webm', 'avi', 'mov', 'mkv', '3gp'])) {
                $messageType = 'video'; // Add video support
            } elseif (in_array($extension, ['pdf', 'doc', 'docx', 'txt'])) {
                $messageType = 'document';
            } else {
                $messageType = 'file';
            }

            $attachmentPath = $file->store('chat_attachments', 'public');
            
            \Log::info('File uploaded successfully:', [
                'path' => $attachmentPath,
                'type' => $messageType,
                'extension' => $extension
            ]);
        }

        // Send message through ChatService
        $message = $this->chatService->sendMessage(
            $chat,
            $user->id,
            get_class($user),
            $request->message,
            $attachmentPath,
            $messageType
        );

        try {
            // Clean message content for email (strip HTML tags and decode entities)
            $cleanMessage = trim(strip_tags(html_entity_decode($request->message ?? '', ENT_QUOTES, 'UTF-8')));
            
            $emailSent = $this->emailRepository->sendUserMessageToDoctor(
                $user,
                $chat->doctor,
                $cleanMessage,
                $attachmentPath,
                $messageType
            );

            if (!$emailSent) {
                Log::warning('Email notification failed for user message to doctor', [
                    'user_id' => $user->id,
                    'doctor_id' => $chat->doctor->id,
                    'chat_id' => $chat->id,
                    'has_attachment' => !empty($attachmentPath),
                    'message_type' => $messageType
                ]);
            }
        } catch (\Exception $emailError) {
            Log::error('Email sending failed: ' . $emailError->getMessage(), [
                'user_id' => $user->id,
                'doctor_id' => $chat->doctor->id,
                'error' => $emailError->getTraceAsString()
            ]);
        }

        // Return properly formatted message data
        return response()->json([
            'status' => 'success',
            'message' => 'Message sent successfully',
            'data' => [
                'id' => $message->id,
                'message' => $message->message,
                'attachment' => $message->attachment,
                'type' => $message->type,
                'sender_id' => $message->sender_id,
                'sender_type' => $message->sender_type,
                'sender_name' => $user->name,
                'created_at' => $message->created_at->toDateTimeString(),
                'formatted_time' => $message->created_at->format('M d h:iA')
            ],
            'email_sent' => $emailSent ?? false,
            'realtime_enabled' => $this->chatService->isPusherConfigured()
        ]);

    } catch (\Exception $e) {
        Log::error('Error sending user message: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
            'user_id' => $user->id ?? null,
            'chat_id' => $request->chat_id ?? null
        ]);

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to send message: ' . $e->getMessage(),
        ], 500);
    }
}

    public function markAsRead(Request $request)
    {
        $request->validate([
            'chat_id' => 'required|exists:chats,id'
        ]);

        try {
            $chatId = $request->input('chat_id');
            $userId = Auth::id();

            $chat = Chat::findOrFail($chatId);

            if ($chat->user_id != $userId) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized access to chat'
                ], 403);
            }

            // Use ChatService to mark messages as read with real-time broadcasting
            $count = $this->chatService->markMessagesAsRead(
                $chat,
                $userId,
                'App\\Models\\User'
            );

            return response()->json([
                'status' => 'success',
                'message' => "{$count} messages marked as read",
                'realtime_enabled' => $this->chatService->isPusherConfigured()
            ]);

        } catch (\Exception $e) {
            Log::error('Error marking user messages as read: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to mark messages as read'
            ], 500);
        }
    }

 public function getLatestMessages($chatId)
{
    try {
        $user = auth()->user();

        // Validate chatId format
        if (!is_numeric($chatId)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid chat ID format'
            ], 400);
        }

        $chat = Chat::with(['user', 'doctor', 'order'])->find($chatId);

        if (!$chat) {
            return response()->json([
                'status' => 'error',
                'message' => 'Chat not found'
            ], 404);
        }

        if ($chat->user_id !== $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized access to chat'
            ], 403);
        }

        // Rest of your existing code...
        $messages = $chat->messages()
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function($message) use ($chat) {
                return [
                    'id' => $message->id,
                    'chat_id' => $message->chat_id,
                    'order_id' => $chat->order_id,  // Add this
                    'order_number' => $chat->order?->order_number, // Add this
                    'message' => $message->message,
                    'attachment' => $message->attachment,
                    'type' => $message->type,
                    'sender_id' => $message->sender_id,
                    'sender_type' => $message->sender_type,
                    'sender_name' => $message->sender->name ?? 'Unknown',
                    'is_read' => $message->is_read,
                    'created_at' => $message->created_at->toDateTimeString(),
                    'formatted_time' => $message->created_at->format('M d h:iA')
                ];
            });

        // Rest of your code...
    } catch (\Exception $e) {
        // Error handling...
    }
}

    public function getNewMessages($chatId, Request $request)
    {
        try {
            $user = auth()->user();
            $lastMessageId = $request->get('last_message_id', 0);

            $chat = Chat::find($chatId);

            if (!$chat || $chat->user_id !== $user->id) {
                return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
            }

            $newMessages = $chat->messages()
                ->with('sender')
                ->where('id', '>', $lastMessageId)
                ->orderBy('created_at', 'asc')
                ->get()
                ->map(function($message) {
                    return [
                        'id' => $message->id,
                        'chat_id' => $message->chat_id,
                        'message' => $message->message,
                        'attachment' => $message->attachment,
                        'type' => $message->type,
                        'sender_id' => $message->sender_id,
                        'sender_type' => $message->sender_type,
                        'sender_name' => $message->sender->name ?? 'Unknown',
                        'is_read' => $message->is_read,
                        'created_at' => $message->created_at->toDateTimeString(),
                        'formatted_time' => $message->created_at->format('M d h:iA')
                    ];
                });

            if ($newMessages->count() > 0) {
                $this->chatService->markMessagesAsRead(
                    $chat,
                    $user->id,
                    'App\\Models\\User',
                    $newMessages->pluck('id')->toArray()
                );
            }

            return response()->json([
                'status' => 'success',
                'new_messages' => $newMessages,
                'count' => $newMessages->count(),
                'realtime_enabled' => $this->chatService->isPusherConfigured()
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting new messages for user', [
                'error' => $e->getMessage(),
                'chatId' => $chatId,
                'lastMessageId' => $lastMessageId ?? 'null'
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch new messages'
            ], 500);
        }
    }

    /**
     * Handle typing indicator
     */
 public function handleTyping(Request $request)
{
    try {
        $user = auth()->user();
        $chatId = $request->input('chat_id');
        $isTyping = $request->input('is_typing', true);

        Log::info('Customer typing event received', [
            'user_id' => $user->id,
            'chat_id' => $chatId,
            'is_typing' => $isTyping
        ]);

        // Find the chat and validate access
        $chat = Chat::find($chatId);
        if (!$chat || $chat->user_id !== $user->id) {
            Log::error('Unauthorized typing access', [
                'user_id' => $user->id,
                'chat_id' => $chatId
            ]);
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        // Use ChatService to broadcast typing indicator
        $result = $this->chatService->broadcastTyping(
            $chat,
            $user->id,
            'App\\Models\\User', // This is important - make sure it matches your User model
            $isTyping
        );

        Log::info('Customer typing broadcast result', [
            'success' => $result,
            'user_id' => $user->id,
            'doctor_id' => $chat->doctor_id,
            'is_typing' => $isTyping
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Typing status updated',
            'broadcast_result' => $result
        ]);

    } catch (\Exception $e) {
        Log::error('Error handling customer typing indicator: ' . $e->getMessage(), [
            'user_id' => auth()->id(),
            'chat_id' => $request->input('chat_id'),
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to update typing status: ' . $e->getMessage()
        ], 500);
    }
}


    /**
     * Handle online status
     */
    public function updateOnlineStatus(Request $request)
    {
        try {
            $user = auth()->user();
            $chatId = $request->input('chat_id');
            $isOnline = $request->input('is_online', true);

            $chat = Chat::find($chatId);

            if (!$chat || $chat->user_id !== $user->id) {
                return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
            }

            $this->chatService->broadcastUserOnlineStatus(
                $chat,
                $user->id,
                'App\\Models\\User',
                $isOnline
            );

            return response()->json([
                'status' => 'success',
                'message' => 'Online status updated'
            ]);

        } catch (\Exception $e) {
            Log::error('Error updating online status: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update online status'
            ], 500);
        }
    }
}