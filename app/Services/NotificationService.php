<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderNotification;
use Illuminate\Support\Facades\Log;
use Pusher\Pusher;

class NotificationService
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
            // Get configuration values
            $key = config('broadcasting.connections.pusher.key');
            $secret = config('broadcasting.connections.pusher.secret');
            $appId = config('broadcasting.connections.pusher.app_id');
            $cluster = config('broadcasting.connections.pusher.options.cluster');
            $useTLS = config('broadcasting.connections.pusher.options.useTLS', true);

            // Validate that all required configuration is present
            if (empty($key) || empty($secret) || empty($appId)) {
                Log::warning('Pusher configuration missing. Broadcasting disabled.', [
                    'key_present' => !empty($key),
                    'secret_present' => !empty($secret),
                    'app_id_present' => !empty($appId),
                ]);
                $this->pusher = null;
                return;
            }

            $config = [
                'key' => $key,
                'secret' => $secret,
                'app_id' => $appId,
                'cluster' => $cluster ?: 'mt1',
                'useTLS' => $useTLS,
            ];

            $this->pusher = new Pusher(
                $config['key'],
                $config['secret'],
                $config['app_id'],
                [
                    'cluster' => $config['cluster'],
                    'useTLS' => $config['useTLS'],
                    'encrypted' => true
                ]
            );

            Log::info('Pusher initialized successfully', [
                'cluster' => $config['cluster'],
                'useTLS' => $config['useTLS']
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to initialize Pusher: ' . $e->getMessage());
            $this->pusher = null;
        }
    }

    /**
     * Send notification to both doctor and super admin when order is created
     */
    public function sendOrderCreatedNotifications(Order $order)
    {
        try {
            $order->load(['customer']);
            $this->sendDoctorNotification($order);
            $this->sendSuperAdminNotification($order);
        } catch (\Exception $e) {
            Log::error('Failed to send order notifications: ' . $e->getMessage());
        }
    }

    /**
     * Send notification to doctor
     */
    public function sendDoctorNotification(Order $order, string $type = 'order_created', array $additionalData = [])
    {
        try {

            $notification = $this->createNotificationRecord($order, null, $type, $additionalData);

            // Prepare broadcast data for doctor
            $broadcastData = $this->prepareDoctorBroadcastData($order, $notification, $type);

            // Broadcast to doctor channel
            $this->broadcastToChannel('doctor-notifications', 'order.created', $broadcastData);

            return $notification;

        } catch (\Exception $e) {
            Log::error('Failed to send doctor notification: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Send notification to super admin
     */
    public function sendSuperAdminNotification(Order $order, string $type = 'order_created', array $additionalData = [])
    {
        try {
            // Create notification record for super admin
            $notification = $this->createNotificationRecord($order, null, $type, $additionalData, 'super_admin');

            // Prepare broadcast data for super admin
            $broadcastData = $this->prepareSuperAdminBroadcastData($order, $notification, $type);

            // Broadcast to super admin channel
            $this->broadcastToChannel('super-admin-notifications', 'order.notification', $broadcastData);

            return $notification;

        } catch (\Exception $e) {
            Log::error('Failed to send super admin notification: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Send notification to dispensary when order is approved
     */
    public function sendDispensaryNotification(Order $order, string $type = 'order_approved', array $additionalData = [])
    {
        try {
            // Create notification record for dispensary
            $notification = $this->createNotificationRecord($order, null, $type, $additionalData, 'dispensary');

            // Prepare broadcast data for dispensary
            $broadcastData = $this->prepareDispensaryBroadcastData($order, $notification, $type);

            // Broadcast to dispensary channel
            $this->broadcastToChannel('dispensary-notifications', 'order.approved', $broadcastData);

            return $notification;

        } catch (\Exception $e) {
            Log::error('Failed to send dispensary notification: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Send order status update notifications
     */
    public function sendOrderStatusUpdateNotifications(Order $order, string $oldStatus, string $newStatus)
    {
        $statusNotificationTypes = [
            'approved' => 'order_approved',
            'shipped' => 'order_shipped',
            'delivered' => 'order_delivered',
            'rejected' => 'order_rejected',
            'cancelled' => 'order_cancelled'
        ];
        $notificationType = $statusNotificationTypes[$newStatus] ?? 'order_updated';
        $this->sendSuperAdminNotification($order, $notificationType, ['old_status' => $oldStatus, 'new_status' => $newStatus]);
        if ($newStatus === 'approved') {
            $this->sendDispensaryNotification($order, $notificationType, ['old_status' => $oldStatus, 'new_status' => $newStatus]);
        }
    }

    /**
     * Send shipping update notifications
     */
    public function sendShippingUpdateNotifications(Order $order, array $shippingData)
    {
        $additionalData = [
            'tracking_number' => $shippingData['tracking_number'] ?? null,
            'carrier' => $shippingData['carrier'] ?? null,
            'shipping_status' => $shippingData['shipping_status'] ?? null
        ];

        $this->sendDoctorNotification($order, 'shipping_updated', $additionalData);
        $this->sendSuperAdminNotification($order, 'shipping_updated', $additionalData);
    }

    /**
     * Create notification record in database
     */
  private function createNotificationRecord(
    Order $order,
    $userId = null,
    string $type = 'order_created',
    array $additionalData = [],
    string $userType = 'doctor'
) {
    $baseData = [
        'order_id' => $order->id,
        'customer_name' => $order->customer->name ?? 'Guest Customer',
        'customer_email' => $order->customer->email ?? 'N/A',
        'total_amount' => $order->total ?? 0,
        'status' => $order->status ?? 'pending',
        'created_at' => $order->created_at->toDateTimeString(),
        'user_type' => $userType
    ];

    $notificationData = array_merge($baseData, $additionalData);

    return OrderNotification::create([
        'order_id' => $order->id,
        'user_id' => $userId,
        'target_type' => $userType, // Add this line - this was missing!
        'type' => $type,
        'data' => $notificationData,
        'is_read' => false,
    ]);
}

    /**
     * Prepare broadcast data for doctor
     */
    private function prepareDoctorBroadcastData(Order $order, OrderNotification $notification, string $type)
    {
        $messages = [
            'order_created' => 'New consultation order from ' . ($order->customer->name ?? 'Guest Customer'),
            'order_approved' => 'Order #' . $order->id . ' has been approved',
            'order_shipped' => 'Order #' . $order->id . ' has been shipped',
            'order_delivered' => 'Order #' . $order->id . ' has been delivered',
            'order_rejected' => 'Order #' . $order->id . ' has been rejected',
            'shipping_updated' => 'Shipping information updated for Order #' . $order->id
        ];

        return [
            'id' => $notification->id,
            'order_id' => $order->id,
            'customer_name' => $order->customer->name ?? 'Guest Customer',
            'customer_email' => $order->customer->email ?? 'N/A',
            'total_amount' => $order->total ?? 0,
            'status' => $order->status,
            'created_at' => $order->created_at->diffForHumans(),
            'message' => $messages[$type] ?? 'Order notification',
            'type' => $type
        ];
    }

    /**
     * Prepare broadcast data for super admin
     */
    private function prepareSuperAdminBroadcastData(Order $order, OrderNotification $notification, string $type)
    {
        $messages = [
            'order_created' => 'New order #' . $order->id . ' from ' . ($order->customer->name ?? 'Guest Customer'),
            'order_approved' => 'Order #' . $order->id . ' approved by doctor',
            'order_shipped' => 'Order #' . $order->id . ' has been shipped',
            'order_delivered' => 'Order #' . $order->id . ' has been delivered',
            'order_rejected' => 'Order #' . $order->id . ' has been rejected',
            'shipping_updated' => 'Shipping updated for Order #' . $order->id
        ];

        return [
            'id' => $notification->id,
            'order_id' => $order->id,
            'customer_name' => $order->customer->name ?? 'Guest Customer',
            'customer_email' => $order->customer->email ?? 'N/A',
            'total_amount' => $order->total ?? 0,
            'status' => $order->status,
            'created_at' => $order->created_at->diffForHumans(),
            'message' => $messages[$type] ?? 'Order notification',
            'type' => $type,
            'doctor_name' => $order->doctor->name ?? 'N/A'
        ];
    }

    /**
     * Prepare broadcast data for dispensary
     */
    private function prepareDispensaryBroadcastData(Order $order, OrderNotification $notification, string $type)
    {
        $messages = [
            'order_approved' => 'Order #' . $order->id . ' approved by ' . ($order->doctor->name ?? 'Doctor'),
            'order_shipped' => 'Order #' . $order->id . ' has been shipped',
            'order_delivered' => 'Order #' . $order->id . ' has been delivered',
        ];

        return [
            'id' => $notification->id,
            'order_id' => $order->id,
            'customer_name' => $order->customer->name ?? 'Guest Customer',
            'customer_email' => $order->customer->email ?? 'N/A',
            'doctor_name' => $order->doctor->name ?? 'Doctor',
            'total_amount' => $order->total ?? 0,
            'status' => $order->status,
            'created_at' => $order->created_at->diffForHumans(),
            'message' => $messages[$type] ?? 'Order notification',
            'type' => $type
        ];
    }

    /**
     * Broadcast message to specific channel
     */
    private function broadcastToChannel(string $channel, string $event, array $data)
    {
        if (!$this->pusher) {
            Log::warning('Pusher not initialized, cannot broadcast notification. Notification saved to database only.', [
                'channel' => $channel,
                'event' => $event
            ]);
            return false;
        }

        try {
            $this->pusher->trigger($channel, $event, $data);
            Log::info("Notification broadcasted to {$channel} channel", ['event' => $event]);
            return true;
        } catch (\Exception $e) {
            Log::error("Failed to broadcast to {$channel}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send custom notification to specific user type
     */
    public function sendCustomNotification(Order $order, string $message, string $userType = 'both', string $type = 'custom')
    {
        $additionalData = ['custom_message' => $message];

        if ($userType === 'doctor' || $userType === 'both') {
            $this->sendDoctorNotification($order, $type, $additionalData);
        }

        if ($userType === 'super_admin' || $userType === 'both') {
            $this->sendSuperAdminNotification($order, $type, $additionalData);
        }

        if ($userType === 'dispensary' || $userType === 'both') {
            $this->sendDispensaryNotification($order, $type, $additionalData);
        }
    }

    /**
     * Mark notification as read
     */
    public function markNotificationAsRead(int $notificationId)
    {
        try {
            $notification = OrderNotification::find($notificationId);
            if ($notification) {
                $notification->update(['is_read' => true]);
                return true;
            }
            return false;
        } catch (\Exception $e) {
            Log::error('Failed to mark notification as read: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Mark all notifications as read for specific user type
     */
    public function markAllNotificationsAsRead(string $userType = null)
    {
        try {
            $query = OrderNotification::where('is_read', false);

            if ($userType) {
                $query->whereJsonContains('data->user_type', $userType);
            }

            $query->update(['is_read' => true]);
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to mark all notifications as read: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get notifications for specific user type
     */
    public function getNotifications(string $userType, int $limit = 10, bool $unreadOnly = false)
    {
        try {
            $query = OrderNotification::with('order.customer', 'order.doctor')
                ->whereJsonContains('data->user_type', $userType)
                ->orderBy('created_at', 'desc');

            if ($unreadOnly) {
                $query->where('is_read', false);
            }

            return $query->limit($limit)->get();
        } catch (\Exception $e) {
            Log::error('Failed to get notifications: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Get unread notification count for specific user type
     */
    public function getUnreadNotificationCount(string $userType)
    {
        try {
            return OrderNotification::where('is_read', false)
                ->whereJsonContains('data->user_type', $userType)
                ->count();
        } catch (\Exception $e) {
            Log::error('Failed to get unread notification count: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Check if Pusher is properly configured
     */
    public function isPusherConfigured(): bool
    {
        return $this->pusher !== null;
    }

}