<?php

namespace App\Http\Controllers\Dispensary;

use App\Http\Controllers\Controller;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DispensaryNotificationController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Get notifications for dispensary
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $limit = $request->get('limit', 10);
            $unreadOnly = $request->boolean('unread_only', false);

            $notifications = $this->notificationService->getNotifications('dispensary', $limit, $unreadOnly);

            return response()->json([
                'success' => true,
                'notifications' => $notifications,
                'unread_count' => $this->notificationService->getUnreadNotificationCount('dispensary')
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
     * Mark all notifications as read for dispensary
     */
    public function markAllAsRead(): JsonResponse
    {
        try {
            $success = $this->notificationService->markAllNotificationsAsRead('dispensary');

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
            $count = $this->notificationService->getUnreadNotificationCount('dispensary');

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