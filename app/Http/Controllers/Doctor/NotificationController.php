<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Get notifications for doctor
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $limit = $request->get('limit', 10);
            $unreadOnly = $request->boolean('unread_only', false);

            $notifications = $this->notificationService->getNotifications('doctor', $limit, $unreadOnly);

            return response()->json([
                'success' => true,
                'notifications' => $notifications,
                'unread_count' => $this->notificationService->getUnreadNotificationCount('doctor')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch notifications'
            ], 500);
        }
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'notification_id' => 'required|integer|exists:order_notifications,id'
            ]);

            $success = $this->notificationService->markNotificationAsRead($request->notification_id);

            return response()->json([
                'success' => $success,
                'message' => $success ? 'Notification marked as read' : 'Failed to mark notification as read'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark notification as read'
            ], 500);
        }
    }

    /**
     * Mark all notifications as read for doctor
     */
    public function markAllAsRead(): JsonResponse
    {
        try {
            $success = $this->notificationService->markAllNotificationsAsRead('doctor');

            return response()->json([
                'success' => $success,
                'message' => $success ? 'All notifications marked as read' : 'Failed to mark all notifications as read'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark all notifications as read'
            ], 500);
        }
    }

    /**
     * Get unread notification count
     */
    public function getUnreadCount(): JsonResponse
    {
        try {
            $count = $this->notificationService->getUnreadNotificationCount('doctor');

            return response()->json([
                'success' => true,
                'unread_count' => $count
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get unread count'
            ], 500);
        }
    }
}

// Super Admin Notification Controller
namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Get notifications for super admin
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $limit = $request->get('limit', 10);
            $unreadOnly = $request->boolean('unread_only', false);

            $notifications = $this->notificationService->getNotifications('super_admin', $limit, $unreadOnly);

            return response()->json([
                'success' => true,
                'notifications' => $notifications,
                'unread_count' => $this->notificationService->getUnreadNotificationCount('super_admin')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch notifications'
            ], 500);
        }
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'notification_id' => 'required|integer|exists:order_notifications,id'
            ]);

            $success = $this->notificationService->markNotificationAsRead($request->notification_id);

            return response()->json([
                'success' => $success,
                'message' => $success ? 'Notification marked as read' : 'Failed to mark notification as read'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark notification as read'
            ], 500);
        }
    }

    /**
     * Mark all notifications as read for super admin
     */
    public function markAllAsRead(): JsonResponse
    {
        try {
            $success = $this->notificationService->markAllNotificationsAsRead('super_admin');

            return response()->json([
                'success' => $success,
                'message' => $success ? 'All notifications marked as read' : 'Failed to mark all notifications as read'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark all notifications as read'
            ], 500);
        }
    }

    /**
     * Get unread notification count
     */
    public function getUnreadCount(): JsonResponse
    {
        try {
            $count = $this->notificationService->getUnreadNotificationCount('super_admin');

            return response()->json([
                'success' => true,
                'unread_count' => $count
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get unread count'
            ], 500);
        }
    }

    /**
     * Send custom notification
     */
    public function sendCustomNotification(Request $request): JsonResponse
    {
        try {
            $request->validate([
                'order_id' => 'required|integer|exists:orders,id',
                'message' => 'required|string|max:255',
                'user_type' => 'required|in:doctor,super_admin,both'
            ]);

            $order = \App\Models\Order::findOrFail($request->order_id);

            $this->notificationService->sendCustomNotification(
                $order,
                $request->message,
                $request->user_type,
                'admin_message'
            );

            return response()->json([
                'success' => true,
                'message' => 'Notification sent successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send notification'
            ], 500);
        }
    }
}
