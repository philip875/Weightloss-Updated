<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\OrderNotification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SuperAdminNotificationController extends Controller
{
    /**
     * Get notifications for super admin.
     */
    public function index(): JsonResponse
    {
        try {
          $notifications = OrderNotification::with(['order.customer', 'order.doctor'])
    ->orderBy('created_at', 'desc') // latest first
    ->take(20)
    ->get()
    ->map(function ($notification) {
        return [
            'id' => $notification->id,
            'type' => $notification->type,
            'created_at' => $notification->created_at,
            'is_read' => $notification->is_read,
            'order' => [
                'id' => $notification->order->id,
                'total' => $notification->order->total_amount ?? 0,
                'status' => $notification->order->status ?? 'pending',
                'customer' => [
                    'name' => $notification->order->customer->name ?? 'Guest Customer',
                    'email' => $notification->order->customer->email ?? 'N/A'
                ],
                'doctor' => [
                    'name' => $notification->order->doctor->name ?? 'N/A'
                ]
            ],
            'data' => [
                'message' => $this->formatMessage($notification)
            ]
        ];
    });


            $unreadCount = OrderNotification::unread()->count();

            return response()->json([
                'notifications' => $notifications,
                'unread_count' => $unreadCount,
                'success' => true
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'notifications' => [],
                'unread_count' => 0,
                'success' => false,
                'error' => 'Failed to load notifications'
            ], 500);
        }
    }
    /**
     * Mark a notification as read.
     */
    public function markAsRead(Request $request): JsonResponse
    {
        try {
            $notificationId = $request->input('notification_id');
            $notification = OrderNotification::find($notificationId);
            if ($notification) {
                $notification->update([
                    'is_read' => true,
                    'read_at' => now()
                ]);
            }
            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to mark notification as read'
            ], 500);
        }
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead(): JsonResponse
    {
        try {
            OrderNotification::unread()->update([
                'is_read' => true,
                'read_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to mark all notifications as read'
            ], 500);
        }
    }

    /**
     * Format notification message.
     */
    private function formatMessage(OrderNotification $notification): string
    {
        $customerName = $notification->order->customer->name ?? 'Guest Customer';
        $orderId = $notification->order->id;

        switch ($notification->type) {
            case 'order_created':
                return "New order #{$orderId} placed by {$customerName}";
            case 'order_updated':
                return "Order #{$orderId} updated by {$customerName}";
            case 'order_cancelled':
                return "Order #{$orderId} cancelled by {$customerName}";
            case 'order_approved':
                return "Order #{$orderId} approved for {$customerName}";
            case 'order_shipped':
                return "Order #{$orderId} shipped to {$customerName}";
            case 'order_delivered':
                return "Order #{$orderId} delivered to {$customerName}";
            case 'order_rejected':
                return "Order #{$orderId} rejected for {$customerName}";
            default:
                return "Order #{$orderId} notification from {$customerName}";
        }
    }
}