<?php

namespace App\Livewire\Doctor;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;
use App\Models\Chat;
use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderAmendment;
use App\Services\ChatService;
use App\Repositories\Interfaces\EmailRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Repositories\ProductRepository;
use App\Jobs\SendDoctorMessageEmail;

class ChatComponent extends Component
{
    use WithFileUploads;

    public $newMessage = '';
    public $attachment;
    public $messages = [];
    public $selectedOrderId;
    public $selectedChat;
    public $orders = [];
    public $orderDetails;
    public $userId;
    public $user;
    public $userMediaFiles = [];
    public $products;
    public $availableProducts;
    public $productSearch = '';
    public $amendmentReason = '';
    public $showAmendmentForm = false;
    public $selectedOrderStatus = '';
    public $allproducts = [];
    public $uploadComplete = false;

    protected $chatService;
    protected $emailRepository;
    protected $orderRepository;
    protected $productRepository;

    public function boot(ChatService $chatService, EmailRepositoryInterface $emailRepository, OrderRepositoryInterface $orderRepository, ProductRepository $productRepository)
    {
        $this->chatService = $chatService;
        $this->emailRepository = $emailRepository;
        $this->orderRepository = $orderRepository;
        $this->productRepository = $productRepository;
    }

    public function mount()
    {
        $this->loadOrders();
        $this->loadProducts();
    }

    public function loadProducts()
    {
        $this->products = Product::where('status', 1)->get();
        $this->availableProducts = $this->products;
    }

    public function updatedProductSearch()
    {
        if ($this->productSearch) {
            $this->availableProducts = $this->products->filter(function($product) {
                return stripos($product->title, $this->productSearch) !== false;
            });
        } else {
            $this->availableProducts = $this->products;
        }
    }

public function loadOrders()
{
    $user = Auth::user();
    $isDoctor = Auth::guard('doctor')->check();
    $isSuperAdmin = Auth::guard('super_admin')->check();

    $ordersQuery = Order::with([
        'user:id,name,email',
        'items:id,order_id,product_name,quantity,price',
        'items.product:id,name'
    ])->latest();

    if ($isDoctor) {
        $ordersQuery->where('doctor_id', $user->id);
    }

    $orders = $ordersQuery->get();

    $this->orders = $orders->map(function ($order) use ($user, $isDoctor) {
        // Find existing chat for this specific order
        $chat = Chat::where('user_id', $order->user_id)
                   ->where('doctor_id', $order->doctor_id ?? ($isDoctor ? $user->id : null))
                   ->where('order_id', $order->id)  // Key: match by order_id
                   ->first();

        // Get chat statistics
        $lastMessage = $chat ? $chat->messages()->latest()->first() : null;
        $unreadCount = $chat ? $chat->messages()
            ->where('is_read', false)
            ->when($isDoctor, function($query) use ($user) {
                $query->where('sender_type', '!=', get_class($user));
            })
            ->count() : 0;

        return [
            'id' => $chat ? $chat->id : null,  // Chat ID (for internal reference)
            'order_id' => $order->id,          // Order ID (for selectOrder)
            'user_id' => $order->user_id,
            'user_name' => $order->user->name ?? 'Unknown',
            'order_number' => $order->order_number,
            'order_status' => $order->status,
            'order_items' => $order->items->map(fn($item) => [
                'id' => $item->id,
                'product_name' => $item->product?->name ?? $item->product_name ?? 'Unknown',
                'quantity' => $item->quantity,
                'price' => $item->price,
                'subtotal' => $item->quantity * $item->price,
            ]),
            'unread_count' => $unreadCount,
            'last_message_time' => $lastMessage?->created_at->diffForHumans() ?? 'No messages',
            'is_online' => false,
            'chat_exists' => $chat ? $chat->messages()->exists() : false,
            'chat_title' => $chat ? $chat->title : "Chat for Order #{$order->order_number}"
        ];
    })->sortByDesc('last_message_time');
}
public function selectOrder($orderId, $userId = null)
{
    try {
        $this->resetChatState();

        $user = Auth::user();
        $isDoctor = Auth::guard('doctor')->check();

        if ($orderId) {
            // Find order first
            $order = Order::find($orderId);
            if (!$order) {
                session()->flash('error', 'Order not found.');
                return;
            }

            // Find or create chat specifically for this order
            $chat = Chat::firstOrCreate([
                'user_id' => $order->user_id,
                'doctor_id' => $isDoctor ? $user->id : $order->doctor_id,
                'order_id' => $orderId  // This is the key for isolation
            ], [
                'title' => "Chat for Order #{$order->order_number}"
            ]);
            $this->selectedOrderId = $orderId; // Store the actual order ID
            $this->loadMessages($chat->id);
            $this->loadOrderDetails($chat->id);
            $this->loadUserMediaFiles($chat->id);

        } elseif ($userId) {
            // General chat logic (no order_id)
            $chat = Chat::firstOrCreate([
                'user_id' => $userId,
                'doctor_id' => $isDoctor ? $user->id : null,
                'order_id' => null
            ], [
                'title' => 'General Chat'
            ]);

            $this->selectedOrderId = null;
            $this->loadMessages($chat->id);
            $this->loadOrderDetails($chat->id);
            $this->loadUserMediaFiles($chat->id);
        }

        $this->dispatch('chatChanged');

    } catch (\Exception $e) {
        session()->flash('error', 'Failed to load chat: ' . $e->getMessage());
    }
}

    // Keep selectChat for backward compatibility
    public function selectChat($chatId)
    {
        $this->selectOrder($chatId);
    }

    private function resetChatState()
    {
        $this->messages = [];
        $this->selectedChat = null;
        $this->orderDetails = null;
        $this->userId = null;
        $this->user = null;
        $this->userMediaFiles = [];
        $this->showAmendmentForm = false;
        $this->amendmentReason = '';
        $this->newMessage = '';
        $this->attachment = null;
    }

    public function loadUserMediaFiles($chatId)
    {
        try {
            $chat = Chat::with(['user'])->find($chatId);
            if (!$chat?->user) {
                return;
            }

            $this->user = $chat->user;
            $this->userMediaFiles = [];

            $verificationColumns = [
                'id_front' => 'ID Front',
                'id_back' => 'ID Back',
                'selfie_photo' => 'Selfie Photo',
            ];

            $bodyProfileColumns = [
                'side_body_photo' => 'Side Body Photo',
                'front_body_photo' => 'Front Body Photo',
                'scale_photo' => 'Scale Photo',
            ];

            foreach ($verificationColumns as $column => $label) {
                if (!empty($this->user->$column)) {
                    $filename = basename($this->user->$column);
                    $imagePath = 'user_verification/' . $filename;

                    if (Storage::disk('public')->exists($imagePath)) {
                        $this->userMediaFiles[] = [
                            'type' => 'verification',
                            'label' => $label,
                            'file_path' => 'storage/' . $imagePath,
                            'file_type' => 'image/' . pathinfo($filename, PATHINFO_EXTENSION),
                            'created_at' => $this->user->created_at ?? now(),
                            'category' => 'Patient Verification'
                        ];
                    }
                }
            }

            foreach ($bodyProfileColumns as $column => $label) {
                if (!empty($this->user->$column)) {
                    $filename = basename($this->user->$column);
                    $imagePath = 'user_body_photos/' . $filename;

                    if (Storage::disk('public')->exists($imagePath)) {
                        $this->userMediaFiles[] = [
                            'type' => 'body_profile',
                            'label' => $label,
                            'file_path' => 'storage/' . $imagePath,
                            'file_type' => 'image/' . pathinfo($filename, PATHINFO_EXTENSION),
                            'created_at' => $this->user->created_at ?? now(),
                            'category' => 'Body Profile'
                        ];
                    }
                }
            }
        } catch (\Exception $e) {
            $this->userMediaFiles = [];
        }
    }

    public function loadAllProduct()
    {
        $this->allproducts = $this->productRepository->getAllProducts();
    }
 public function loadOrderDetails($chatId)
{
    try {
        $chat = Chat::with(['user', 'order'])->find($chatId);
        if (!$chat) {
            return;
        }

        $this->userId = $chat->user_id;

        // If chat has an order_id, load that specific order
        if ($chat->order_id) {
            $order = Order::where('id', $chat->order_id)
                ->with(['items.product'])
                ->first();

            if ($order) {
                $this->orderDetails = $order;
                $this->selectedOrderStatus = $order->status;
            }
        } else {
            // For general chats, load the latest order for the user
            $latestOrder = Order::where('user_id', $chat->user_id)
                ->with(['items.product'])
                ->latest()
                ->first();

            if ($latestOrder) {
                $this->orderDetails = $latestOrder;
                $this->selectedOrderStatus = $latestOrder->status;
            }
        }
    } catch (\Exception $e) {
        session()->flash('error', 'Failed to load order details.');
    }
}

public function loadMessages($chatId)
{
    $user = Auth::user();
    $isDoctor = Auth::guard('doctor')->check();

    $chat = Chat::with([
        'messages.sender:id,name',
        'user:id,name,email',
        'doctor:id,name,email',
        'order:id,order_number,status,created_at'
    ])->find($chatId);

    if (!$chat) {
        $this->dispatch('chatNotFound');
        return;
    }

    $this->selectedChat = $chat;

    $this->messages = $chat->messages()
        ->with('sender:id,name')
        ->orderBy('created_at', 'asc')
        ->get()
        ->map(function ($message) use ($user, $isDoctor) {
            // For doctor view: doctor messages go to right, patient messages go to left
            $isCurrentUserMessage = $isDoctor ? 
                ($message->sender_type === get_class($user) && $message->sender_id === $user->id) :
                ($message->sender_type === 'App\Models\User' && $message->sender_id === $user->id);

            return [
                'id' => $message->id,
                'content' => $message->message,
                'sender_type' => $message->sender_type,
                'sender_name' => $message->sender?->name ?? 'Unknown',
                'created_at' => $message->created_at,
                'timestamp' => $message->created_at->timestamp,
                'attachment' => $message->attachment,
                'type' => $message->type,
                'is_read' => $message->is_read,
                'is_sent_by_current_user' => $isCurrentUserMessage  // Add this for proper styling
            ];
        })
        ->toArray();
    if ($isDoctor) {
        $chat->messages()
            ->where('sender_type', '!=', get_class($user))
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }
}
    public function updatedAttachment()
    {
        $this->validate([
            'attachment' => 'max:51200|mimes:jpg,jpeg,png,gif,webp,mp3,wav,ogg,mp4,avi,mov,webm,pdf,doc,docx,txt,zip,rar,xlsx,xls,pptx,ppt',
        ]);

        $this->uploadComplete = false;
        usleep(500000);
        $this->uploadComplete = true;

        $this->dispatch('attachmentUploaded');
        session()->flash('upload_success', 'File uploaded successfully! Click "Send" to share it.');
    }

    public function clearAttachment()
    {
        $this->attachment = null;
        $this->uploadComplete = false;
        session()->forget('upload_success');
    }

    public function sendMessage()
    {
        if (empty(trim($this->newMessage)) && !$this->attachment) {
            session()->flash('error', 'Please enter a message or select a file to send.');
            return;
        }

        if (!$this->selectedChat) {
            session()->flash('error', 'No chat selected. Please select a chat first.');
            return;
        }

        try {
            $user = Auth::user();
            $isDoctor = Auth::guard('doctor')->check();
            $isSuperAdmin = Auth::guard('super_admin')->check();

            $senderType = $isDoctor ? get_class($user) : ($isSuperAdmin ? 'App\Models\SuperAdmin' : null);

            if (!$senderType) {
                session()->flash('error', 'Unauthorized access.');
                return;
            }

            $attachmentPath = null;
            $messageType = 'text';

            if ($this->attachment) {
                $messageType = $this->determineMessageType($this->attachment);
                $attachmentPath = $this->attachment->store('chat_attachments', 'public');
            }

            $messageText = empty(trim($this->newMessage)) && $this->attachment ? 'Sent an attachment' : $this->newMessage;

            $message = $this->chatService->sendMessage(
                $this->selectedChat,
                $user->id,
                $senderType,
                $messageText,
                $attachmentPath,
                $messageType
            );

            $this->resetFormState();

            $this->messages[] = [
                'id' => $message->id,
                'content' => $message->message,
                'sender_type' => $senderType,
                'sender_name' => $user->name,
                'created_at' => $message->created_at,
                'attachment' => $message->attachment
            ];

            if ($isDoctor) {
                SendDoctorMessageEmail::dispatch($user, $this->selectedChat->user, $messageText)->onQueue('emails');
            }

            session()->flash('message_sent', 'Message sent successfully');

        } catch (\Exception $e) {
            session()->flash('error', 'Failed to send message. Please try again.');
        }
    }

    private function determineMessageType($attachment)
    {
        $extension = strtolower($attachment->getClientOriginalExtension());

        return match (true) {
            in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']) => 'image',
            in_array($extension, ['mp3', 'wav', 'ogg']) => 'audio',
            in_array($extension, ['mp4', 'avi', 'mov', 'webm']) => 'video',
            default => 'file'
        };
    }

    private function resetFormState()
    {
        $this->newMessage = '';
        $this->attachment = null;
        $this->uploadComplete = false;
        session()->forget('upload_success');
        $this->dispatch('fileCleared');
    }

    public function refreshOrdersList()
    {
        $this->loadOrders();
    }

    public function render()
    {
        return view('livewire.doctor.chat-component');
    }
  /**
 * Start a general chat (not related to any specific order)
 */
    public function startGeneralChat($userId)
    {
        $user = Auth::user();
        $isDoctor = Auth::guard('doctor')->check();

        if (!$isDoctor) {
            session()->flash('error', 'Only doctors can start general chats.');
            return;
        }

        try {
            // Create general chat (order_id = null)
            $chat = Chat::firstOrCreate([
                'user_id' => $userId,
                'doctor_id' => $user->id,
                'order_id' => null
            ], [
                'title' => 'General Chat'
            ]);

            $this->selectOrder(null, $userId);
            session()->flash('success', 'General chat started successfully.');

        } catch (\Exception $e) {
            session()->flash('error', 'Failed to start general chat.');
        }
    }

}