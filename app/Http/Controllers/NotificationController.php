<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\OrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    /**
     * Get notifications for current portal
     */
    public function index(Request $request)
    {
        try {
            $targetType = $this->getTargetTypeFromGuard();
            
            $notifications = OrderNotification::with(['order.customer'])
                ->forTarget($targetType)
                ->recent()
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            $unreadCount = OrderNotification::unread()
                ->forTarget($targetType)
                ->count();

            return response()->json([
                'success' => true,
                'notifications' => $notifications,
                'unread_count' => $unreadCount
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch notifications: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch notifications'
            ], 500);
        }
    }

    /**
     * Get unread notification count
     */
    public function getUnreadCount(Request $request)
    {
        try {
            $targetType = $this->getTargetTypeFromGuard();
            
            $count = OrderNotification::unread()
                ->forTarget($targetType)
                ->count();

            return response()->json([
                'success' => true,
                'count' => $count
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get unread count: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'count' => 0
            ]);
        }
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Request $request)
    {
        try {
            $notificationId = $request->input('notification_id');
            $targetType = $this->getTargetTypeFromGuard();
            
            if ($notificationId) {
                $notification = OrderNotification::where('id', $notificationId)
                    ->where('target_type', $targetType)
                    ->first();
                    
                if ($notification) {
                    $notification->markAsRead();
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Notification marked as read'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to mark notification as read: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark notification as read'
            ], 500);
        }
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(Request $request)
    {
        try {
            $targetType = $this->getTargetTypeFromGuard();
            
            OrderNotification::unread()
                ->forTarget($targetType)
                ->update([
                    'is_read' => true,
                    'read_at' => now()
                ]);

            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to mark all notifications as read: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark all notifications as read'
            ], 500);
        }
    }

    /**
     * Determine target type based on current authentication guard
     */
    private function getTargetTypeFromGuard()
    {
        if (auth()->guard('doctor')->check()) {
            return 'doctor';
        } elseif (auth()->guard('dispensary')->check()) {
            return 'dispensary';
        } elseif (auth()->guard('super_admin')->check()) {
            return 'super_admin';
        } elseif (auth()->guard('web')->check()) {
            return 'customer';
        }
        
        throw new \Exception('Unable to determine notification target type');
    }
}