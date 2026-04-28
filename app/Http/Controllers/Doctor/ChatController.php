<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Chat;
use App\Models\Doctor;
use App\Models\User;
use App\Models\Message;
use App\Models\ConsultationResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Services\ChatService;
use App\Models\ConsultationUserAnswer;
use App\Models\WeightRecord;
use App\Repositories\Interfaces\EmailRepositoryInterface;
use App\Events\MessageSent;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Carbon\Carbon;
use App\Models\Order;

class ChatController extends Controller
{
    protected $orderRepository;
    protected $chatService;
    protected $emailRepository;
    protected $productRepository;

     public function __construct(OrderRepositoryInterface $orderRepository, ChatService $chatService, EmailRepositoryInterface $emailRepository, ProductRepositoryInterface $productRepository)
    {
        $this->orderRepository = $orderRepository;
        $this->chatService = $chatService;
        $this->emailRepository = $emailRepository;
        $this->productRepository = $productRepository;

    }

     public function index(Request $request, $userId = null)
{
    $doctor = auth()->guard('doctor')->user();
    $doctorId = $doctor->id;

    // Get userId from route parameter or request
    $userId = $userId ?? $request->user_id;
    $orderId = $request->order_id;

    if (!$userId) {
        return redirect()->back()->with('error', 'User ID is required for chat.');
    }

    // Get all consultation submissions for this user
    $allSubmissions = ConsultationUserAnswer::where('user_id', $userId)
        ->select('created_at', 'consultation_type', 'order_id')
        ->distinct()
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function($submission) {
            // Determine submission type based on consultation_type and context
            $submissionType = 'initial';
            
            if ($submission->consultation_type === 'review') {
                $submissionType = 'health_review';
            } elseif ($submission->consultation_type === 'reorder') {
                $submissionType = 'reorder_review';
            } elseif ($submission->consultation_type === 'initial' || is_null($submission->consultation_type)) {
                // Treat both 'initial' and NULL as initial consultation
                $submissionType = 'initial';
            } else {
                $submissionType = $submission->consultation_type ?? 'initial';
            }
            
            return [
                'date' => $submission->created_at->format('M d, Y'),
                'time' => $submission->created_at->format('h:i A'),
                'datetime' => $submission->created_at->toDateTimeString(),
                'timestamp' => $submission->created_at->timestamp,
                'type' => $submissionType
            ];
        });

    // Get the FIRST (INITIAL) submission for Consultation tab - this never changes
    // Include both consultation_type = 'initial' AND consultation_type IS NULL (for old records)
    $firstSubmission = ConsultationUserAnswer::where('user_id', $userId)
        ->where(function($query) {
            $query->where('consultation_type', 'initial')
                  ->orWhereNull('consultation_type');
        })
        ->oldest('created_at')
        ->first();
    
    if ($firstSubmission) {
        // Get all answers from the first initial consultation only
        // Include both consultation_type = 'initial' AND consultation_type IS NULL
        $responses = ConsultationUserAnswer::where('user_id', $userId)
            ->where(function($query) {
                $query->where('consultation_type', 'initial')
                      ->orWhereNull('consultation_type');
            })
            ->where('created_at', '>=', $firstSubmission->created_at->subMinutes(1))
            ->where('created_at', '<=', $firstSubmission->created_at->addMinutes(1))
            ->orderBy('question_id')
            ->get();
    } else {
        $responses = collect();
    }
        
    session(['chat_user_id' => $userId]);

    $user = User::with(['profilePhoto', 'orders' => function($query) {
        $query->orderBy('created_at', 'desc');
    }])->find($userId);

    // Load weight tracking data
    $weightData = $this->loadWeightData($user);

    if (!$user) {
        return redirect()->back()->with('error', 'User not found.');
    }

    $orderDetails = null;

    if ($orderId) {
        // Fetch order
        $orderDetails = $this->orderRepository->getOrderById($orderId);

        // Verify doctor ownership
        if ($orderDetails && $orderDetails->doctor_id !== $doctorId) {
            return redirect()->back()->with('error', 'You are not authorized to view this chat. This order was prescribed by another doctor.');
        }

        // Get chat strictly for this order
        $chat = Chat::getForOrder($userId, $doctorId, $orderId);
    } else {
        // Fall back to chat between doctor & user (no order)
        $chat = Chat::between($userId, $doctorId)->firstOrCreate([
            'user_id'   => $userId,
            'doctor_id' => $doctorId,
        ], [
            'title'     => "General Chat with {$user->name}",
        ]);
    }

    $messages = $chat->messages()
        ->with('sender')
        ->orderBy('created_at')
        ->get();

    $products = $this->productRepository->getAllProducts();
    $orderlist = Order::where('user_id', $userId)->get(['id', 'order_number']);
    return view('doctor.pages.patient.chat.chat', compact(
        'chat',
        'userId',
        'user',
        'messages',
        'doctor',
        'responses',
        'weightData',
        'orderDetails',
        'products',
        'orderlist',
        'allSubmissions'
    ));
}

/**
 * Get consultation responses for a specific submission
 */
public function getConsultationSubmission(Request $request, $userId)
{
    $request->validate([
        'timestamp' => 'required|numeric'
    ]);

    $timestamp = $request->timestamp;
    $submissionDate = \Carbon\Carbon::createFromTimestamp($timestamp);

    // Get all answers from the same submission batch (within 1 minute of the specified timestamp)
    $responses = ConsultationUserAnswer::where('user_id', $userId)
        ->where('created_at', '>=', $submissionDate->subMinutes(1))
        ->where('created_at', '<=', $submissionDate->addMinutes(1))
        ->orderBy('question_id')
        ->get();

    return response()->json([
        'success' => true,
        'responses' => $responses->map(function($response) {
            return [
                'id' => $response->id,
                'question_id' => $response->question_id,
                'question_text' => $response->question_text,
                'question_type' => $response->question_type,
                'formatted_answer' => $response->formatted_answer,
                'rejection_status' => $response->rejection_status,
                'rejection_reason' => $response->rejection_reason,
                'created_at' => $response->created_at->format('M d, Y h:i A')
            ];
        })
    ]);
}
public function sendMessage(Request $request)
{
    // Remove the dd() statement completely

    $request->validate([
        'chat_id' => 'required|integer',
        'user_id' => 'required|integer',
        'message' => 'nullable|string',
        'attachment' => 'nullable|file|max:10240',
    ]);

    // Custom validation: require either message or attachment
    if (empty($request->message) && !$request->hasFile('attachment')) {
        return response()->json([
            'status' => 'error',
            'message' => 'Either message or attachment is required.'
        ], 422);
    }

    // Remove the $validator->fails() check since you're using $request->validate()

    try {
        $doctor = auth('doctor')->user();
        $chat = Chat::with('user')->findOrFail($request->chat_id);

        if ($chat->doctor_id !== $doctor->id) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $attachmentPath = null;
        $messageType = 'text';

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $extension = $file->getClientOriginalExtension();

            if (in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif'])) {
                $messageType = 'image';
            } elseif (in_array(strtolower($extension), ['mp3', 'wav', 'ogg'])) {
                $messageType = 'audio';
            } elseif (in_array(strtolower($extension), ['mp4', 'webm', 'avi'])) {
                $messageType = 'video';
            } else {
                $messageType = 'file';
            }

            $attachmentPath = $file->store('chat_attachments', 'public');
        }

        $message = $this->chatService->sendMessage(
            $chat,
            $doctor->id,
            get_class($doctor),
            $request->message,
            $attachmentPath,
            $messageType
        );

        try {
            // Clean message content for email (strip HTML tags and decode entities)
            $cleanMessage = trim(strip_tags(html_entity_decode($request->message ?? '', ENT_QUOTES, 'UTF-8')));

            $emailSent = $this->emailRepository->sendDoctorMessageToUser(
                $doctor,
                $chat->user,
                $cleanMessage,
                $attachmentPath,
                $messageType
            );
        } catch (\Exception $emailError) {
            Log::warning('Email sending failed: ' . $emailError->getMessage());
        }

        event(new MessageSent($message));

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
                'sender_name' => $doctor->name,
                'created_at' => $message->created_at->toDateTimeString(),
                'formatted_time' => $message->created_at->format('M d h:iA')
            ],
            'email_sent' => $emailSent ?? false,
            'realtime_enabled' => $this->chatService->isPusherConfigured()
        ]);

    } catch (\Exception $e) {
        Log::error('Error sending message: ' . $e->getMessage(), [
            'trace' => $e->getTraceAsString(),
            'doctor_id' => $doctor->id ?? null,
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
            $doctorId = Auth::guard('doctor')->id();

            $chat = Chat::findOrFail($chatId);

            if ($chat->doctor_id != $doctorId) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized access to chat'
                ], 403);
            }

            // Use ChatService to mark messages as read with real-time broadcasting
            $count = $this->chatService->markMessagesAsRead(
                $chat,
                $doctorId,
                'App\\Models\\Doctor'
            );

            return response()->json([
                'status' => 'success',
                'message' => "{$count} messages marked as read",
                'realtime_enabled' => $this->chatService->isPusherConfigured()
            ]);

        } catch (\Exception $e) {
            Log::error('Error marking messages as read: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to mark messages as read'
            ], 500);
        }
    }

    public function getUnreadCount()
    {
        try {
            $doctor = auth('doctor')->user();

            $unreadCounts = Chat::where('doctor_id', $doctor->id)
                ->withCount(['messages as unread_count' => function($query) {
                    $query->where('sender_type', User::class)
                          ->where('is_read', false);
                }])
                ->with(['user:id,name,profile_photo_path'])
                ->get()
                ->map(function($chat) {
                    return [
                        'chat_id' => $chat->id,
                        'user_id' => $chat->user_id,
                        'user_name' => $chat->user->name,
                        'user_avatar' => $chat->user->profile_photo_path,
                        'unread_count' => $chat->unread_count
                    ];
                });

            return response()->json([
                'status' => 'success',
                'unread_counts' => $unreadCounts,
                'realtime_enabled' => $this->chatService->isPusherConfigured()
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting unread count: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get unread counts'
            ], 500);
        }
    }

    public function getLatestMessages($chatId)
    {
        try {
            $doctor = auth('doctor')->user();

            Log::info('getLatestMessages called', [
                'chatId' => $chatId,
                'doctor_id' => $doctor->id,
                'url' => request()->fullUrl(),
                'method' => request()->method()
            ]);

            if (!is_numeric($chatId)) {
                Log::error('Invalid chatId provided', [
                    'chatId' => $chatId,
                    'type' => gettype($chatId)
                ]);
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid chat ID format'
                ], 400);
            }

            $chat = Chat::with(['user', 'doctor'])->find($chatId);

            if (!$chat) {
                Log::warning('Chat not found', ['chatId' => $chatId]);
                return response()->json([
                    'status' => 'error',
                    'message' => 'Chat not found'
                ], 404);
            }

            if ($chat->doctor_id !== $doctor->id) {
                Log::warning('Unauthorized chat access attempt', [
                    'chatId' => $chatId,
                    'doctor_id' => $doctor->id,
                    'chat_doctor_id' => $chat->doctor_id
                ]);
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthorized access to chat'
                ], 403);
            }

            $messages = $chat->messages()
                ->with('sender')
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

            // Use ChatService to mark messages as read
            $markedCount = $this->chatService->markMessagesAsRead(
                $chat,
                $doctor->id,
                'App\\Models\\Doctor'
            );

            Log::info('Messages fetched successfully', [
                'chat_id' => $chat->id,
                'message_count' => $messages->count(),
                'marked_read' => $markedCount,
                'realtime_enabled' => $this->chatService->isPusherConfigured()
            ]);

            return response()->json([
                'status' => 'success',
                'messages' => $messages,
                'chat' => [
                    'id' => $chat->id,
                    'user_id' => $chat->user_id,
                    'doctor_id' => $chat->doctor_id,
                    'user_name' => $chat->user->name ?? 'Unknown',
                    'doctor_name' => $chat->doctor->name ?? 'Unknown'
                ],
                'realtime_enabled' => $this->chatService->isPusherConfigured()
            ]);

        } catch (\Exception $e) {
            Log::error('Error in getLatestMessages', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'chatId' => $chatId ?? 'null',
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to fetch messages: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Load weight tracking data for a user
     */
    private function loadWeightData($user)
    {
        if (!$user) {
            return null;
        }

        // Get ALL weight records, not just recent ones
        $weightRecords = WeightRecord::forUser($user->id)
            ->orderBy('recorded_date', 'asc')
            ->orderBy('created_at', 'asc')
            ->get();

        // Prepare data for chart
        $chartData = [
            'labels' => [],
            'weights' => [],
            'weightDifferences' => [],
            'dates' => []
        ];

        // Always start with initial weight if available
        if ($user->initial_weight) {
            $chartData['labels'][] = 'Starting Weight';
            $chartData['weights'][] = (float) $user->initial_weight;
            $chartData['weightDifferences'][] = 0;
            $chartData['dates'][] = $user->created_at->format('Y-m-d');
        }

        // Add all weight records
        foreach ($weightRecords as $record) {
            $chartData['labels'][] = $record->recorded_date->format('M d');
            $chartData['weights'][] = (float) $record->weight;
            $chartData['weightDifferences'][] = $user->initial_weight ?
                (float) $user->initial_weight - (float) $record->weight : 0;
            $chartData['dates'][] = $record->recorded_date->format('Y-m-d');
        }

        // If no weight records but has initial weight, add a placeholder point
        if ($weightRecords->count() === 0 && $user->initial_weight) {
            $chartData['labels'][] = 'Add Your First Weight Record';
            $chartData['weights'][] = (float) $user->initial_weight;
            $chartData['weightDifferences'][] = 0;
            $chartData['dates'][] = Carbon::now()->format('Y-m-d');
        }

        // Calculate monthly weight loss
        $monthlyLoss = $this->calculateMonthlyLoss($user, $weightRecords);

        // Calculate BMI data with error handling
        $initialBmi = null;
        $currentBmi = null;

        try {
            if ($user->height && $user->initial_weight) {
                $heightValue = $this->parseHeightValue($user->height);
                $weightValue = $this->parseWeightValue($user->initial_weight);

                if ($heightValue && $heightValue > 0 && $weightValue && $weightValue > 0) {
                    $heightInMeters = $heightValue / 100;
                    $initialBmi = round($weightValue / ($heightInMeters * $heightInMeters), 2);
                }
            }
        } catch (\Exception $e) {
            Log::error('Initial BMI calculation error: ' . $e->getMessage() . ' - Height: ' . ($user->height ?? 'null') . ', Initial Weight: ' . ($user->initial_weight ?? 'null'));
        }

        try {
            if ($weightRecords->last() && $weightRecords->last()->bmi) {
                $currentBmi = $weightRecords->last()->bmi;
            } elseif ($user->height && $weightRecords->last()) {
                $heightValue = $this->parseHeightValue($user->height);

                if ($heightValue && $heightValue > 0 && is_numeric($weightRecords->last()->weight) && $weightRecords->last()->weight > 0) {
                    $heightInMeters = $heightValue / 100;
                    $currentBmi = round($weightRecords->last()->weight / ($heightInMeters * $heightInMeters), 2);
                }
            }
        } catch (\Exception $e) {
            Log::error('Current BMI calculation error: ' . $e->getMessage() . ' - Height: ' . ($user->height ?? 'null') . ', Current Weight: ' . ($weightRecords->last()->weight ?? 'null'));
        }

        return [
            'chartData' => $chartData,
            'initialWeight' => $user->initial_weight,
            'currentWeight' => $weightRecords->last()?->weight ?? $user->initial_weight,
            'totalWeightLoss' => $weightRecords->last() && $user->initial_weight ?
                (float) $user->initial_weight - (float) $weightRecords->last()->weight : 0,
            'monthlyLoss' => $monthlyLoss,
            'totalRecords' => $weightRecords->count(),
            'recentRecords' => $weightRecords->take(5), // Get last 5 records for display
            'initialBmi' => $initialBmi,
            'currentBmi' => $currentBmi,
            'bmiChange' => $initialBmi && $currentBmi ? round($currentBmi - $initialBmi, 2) : null
        ];
    }

    /**
     * Parse weight value to extract numeric part
     * Handles formats like "80 kg", "80kg", "80", etc.
     */
    private function parseWeightValue($weightString)
    {
        try {
            // Return null if input is empty or null
            if (empty($weightString)) {
                return null;
            }

            // If already numeric, return as float
            if (is_numeric($weightString)) {
                return (float) $weightString;
            }

            // Extract numeric value from string like "80 kg" or "80kg"
            if (preg_match('/(\d+(?:\.\d+)?)/', $weightString, $matches)) {
                $value = (float) $matches[1];
                // Validate that the extracted value is reasonable (between 20kg and 300kg)
                if ($value >= 20 && $value <= 300) {
                    return $value;
                }
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Weight parsing error: ' . $e->getMessage() . ' - Weight string: ' . $weightString);
            return null;
        }
    }

    /**
     * Parse height value to extract numeric part
     * Handles formats like "180 cm", "180cm", "180", etc.
     */
    private function parseHeightValue($heightString)
    {
        try {
            // Return null if input is empty or null
            if (empty($heightString)) {
                return null;
            }

            // If already numeric, return as float
            if (is_numeric($heightString)) {
                return (float) $heightString;
            }

            // Extract numeric value from string like "180 cm" or "180cm"
            if (preg_match('/(\d+(?:\.\d+)?)/', $heightString, $matches)) {
                $value = (float) $matches[1];
                // Validate that the extracted value is reasonable (between 50cm and 300cm)
                if ($value >= 50 && $value <= 300) {
                    return $value;
                }
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Height parsing error: ' . $e->getMessage() . ' - Height string: ' . $heightString);
            return null;
        }
    }

    /**
     * Calculate monthly weight loss
     */
    private function calculateMonthlyLoss($user, $weightRecords)
    {
        if (!$user->initial_weight || $weightRecords->count() === 0) {
            return [
                'firstMonth' => 0,
                'secondMonth' => 0,
                'averagePerMonth' => 0
            ];
        }

        $firstRecord = $weightRecords->first();
        $lastRecord = $weightRecords->last();

        if (!$firstRecord || !$lastRecord) {
            return [
                'firstMonth' => 0,
                'secondMonth' => 0,
                'averagePerMonth' => 0
            ];
        }

        $startDate = Carbon::parse($user->created_at);
        $firstRecordDate = Carbon::parse($firstRecord->recorded_date);
        $lastRecordDate = Carbon::parse($lastRecord->recorded_date);

        $totalDays = $lastRecordDate->diffInDays($startDate);
        $totalLoss = (float) $user->initial_weight - (float) $lastRecord->weight;

        $averagePerMonth = $totalDays > 0 ? ($totalLoss / $totalDays) * 30 : 0;

        // Calculate first month loss
        $firstMonthEnd = $startDate->copy()->addMonth();
        $firstMonthRecords = $weightRecords->where('recorded_date', '<=', $firstMonthEnd);
        $firstMonthLoss = $firstMonthRecords->count() > 0 ?
            (float) $user->initial_weight - (float) $firstMonthRecords->last()->weight : 0;

        // Calculate second month loss
        $secondMonthStart = $firstMonthEnd;
        $secondMonthEnd = $secondMonthStart->copy()->addMonth();
        $secondMonthRecords = $weightRecords->where('recorded_date', '>', $secondMonthStart)
            ->where('recorded_date', '<=', $secondMonthEnd);
        $secondMonthLoss = $secondMonthRecords->count() > 0 ?
            (float) $firstMonthRecords->last()->weight - (float) $secondMonthRecords->last()->weight : 0;

        return [
            'firstMonth' => round($firstMonthLoss, 1),
            'secondMonth' => round($secondMonthLoss, 1),
            'averagePerMonth' => round($averagePerMonth, 1)
        ];
    }

    public function getNewMessages($chatId, Request $request)
    {
        try {
            $doctor = auth('doctor')->user();
            $lastMessageId = $request->get('last_message_id', 0);

            $chat = Chat::find($chatId);

            if (!$chat || $chat->doctor_id !== $doctor->id) {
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
                    $doctor->id,
                    'App\\Models\\Doctor',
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
            Log::error('Error getting new messages', [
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
            $doctor = auth('doctor')->user();
            $chatId = $request->input('chat_id');
            $isTyping = $request->input('is_typing', true);

            $chat = Chat::find($chatId);

            if (!$chat || $chat->doctor_id !== $doctor->id) {
                return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
            }

            $this->chatService->broadcastTyping(
                $chat,
                $doctor->id,
                'App\\Models\\Doctor',
                $isTyping
            );

            return response()->json([
                'status' => 'success',
                'message' => 'Typing status updated'
            ]);

        } catch (\Exception $e) {
            Log::error('Error handling typing indicator: ' . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to update typing status'
            ], 500);
        }
    }

    /**
     * Handle online status
     */
    public function updateOnlineStatus(Request $request)
    {
        try {
            $doctor = auth('doctor')->user();
            $chatId = $request->input('chat_id');
            $isOnline = $request->input('is_online', true);

            $chat = Chat::find($chatId);

            if (!$chat || $chat->doctor_id !== $doctor->id) {
                return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
            }

            $this->chatService->broadcastUserOnlineStatus(
                $chat,
                $doctor->id,
                'App\\Models\\Doctor',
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
   public function chat()
{
    return view('doctor.chats.index');
}

    /**
     * Store a new message (for resource route)
     */
    public function store(Request $request)
    {
        // This method is called by the resource route
        // Redirect to the sendMessage method or handle it directly
        return $this->sendMessage($request);
    }


}