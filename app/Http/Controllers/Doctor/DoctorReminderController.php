<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderReminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DoctorReminderController extends Controller
{
    /**
     * Set or update reminder for an order
     */
    public function setReminder(Request $request, $orderId)
    {
         try {
            $request->validate([
                'reminder_days' => 'required|integer|min:1|max:365'
            ]);

            $order = Order::findOrFail($orderId);
            // Ensure we get an integer
            $reminderDays = (int) $request->reminder_days;

            // Create or update reminder
            $reminder = $order->createReminder($reminderDays);

            Log::info('Reminder created/updated successfully', ['reminder_id' => $reminder->id]);

            return response()->json([
                'success' => true,
                'message' => "Reminder set for {$reminderDays} days successfully!",
                'data' => [
                    'reminder_days' => $reminder->reminder_days,
                    'start_date' => $reminder->reminder_start_date->format('M d, Y H:i'),
                    'end_date' => $reminder->reminder_end_date->format('M d, Y H:i'),
                    'status' => $reminder->getStatusText()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error setting reminder: ' . $e->getMessage(), [
                'order_id' => $orderId,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Failed to set reminder: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get reminder data for an order
     */
    public function getReminderData($orderId)
    {
        try {
            $order = Order::with('reminder')->findOrFail($orderId);

            // Check if order belongs to authenticated doctor
            $doctorId = auth()->guard('doctor')->id();
            if ($order->doctor_id != $doctorId) {
                return response()->json(['error' => 'Unauthorized access'], 403);
            }

            if (!$order->reminder || !$order->reminder->is_active) {
                return response()->json(['hasReminder' => false]);
            }

            $reminder = $order->reminder;
            $remainingTime = $reminder->getRemainingTime();
            $progressPercentage = $reminder->getTimeElapsedPercentage();

            return response()->json([
                'hasReminder' => true,
                'reminder_days' => $reminder->reminder_days,
                'start_date' => $reminder->reminder_start_date->format('M d, Y H:i'),
                'end_date' => $reminder->reminder_end_date->format('M d, Y H:i'),
                'progress_percentage' => round($progressPercentage, 1),
                'status' => $reminder->getStatusText(),
                'remaining_time' => $remainingTime ? [
                    'days' => $remainingTime->days,
                    'hours' => $remainingTime->h,
                    'minutes' => $remainingTime->i,
                    'seconds' => $remainingTime->s
                ] : null,
                'email_status' => $reminder->email_status ?? [],
                'emails_sent' => count($reminder->email_status ?? [])
            ]);

        } catch (\Exception $e) {
            Log::error('Error getting reminder data: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Cancel reminder for an order
     */
    public function cancelReminder($orderId)
    {
        try {
            $order = Order::with('reminder')->findOrFail($orderId);

            // Check if order belongs to authenticated doctor
            $doctorId = auth()->guard('doctor')->id();
            if ($order->doctor_id != $doctorId) {
                return response()->json(['error' => 'Unauthorized access'], 403);
            }

            if (!$order->reminder) {
                return response()->json(['error' => 'No reminder found'], 404);
            }

            $order->reminder->update(['is_active' => false]);

            return response()->json([
                'success' => true,
                'message' => 'Reminder cancelled successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error cancelling reminder: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
