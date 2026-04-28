<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderReminder;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReminderController extends Controller
{
    /**
     * Get reminder data for an order
     */
    public function getReminderData(Order $order)
    {
        if (!$order->hasActiveReminder()) {
            return response()->json(['hasReminder' => false]);
        }

        $reminder = $order->reminder;
        $remainingTime = $reminder->getRemainingTime();

        if (!$remainingTime) {
            return response()->json(['hasReminder' => false]);
        }

        return response()->json([
            'hasReminder' => true,
            'remainingTime' => [
                'days' => $remainingTime->d,
                'hours' => $remainingTime->h,
                'minutes' => $remainingTime->i,
                'seconds' => $remainingTime->s
            ],
            'endDate' => $reminder->reminder_end_date->toISOString(),
            'totalDays' => $reminder->reminder_days
        ]);
    }

    /**
     * Get all active reminders for the authenticated customer
     */
    public function getActiveReminders()
    {
        $orders = auth()->user()->orders()
            ->with('reminder')
            ->whereHas('reminder', function($query) {
                $query->where('is_active', true)
                      ->where('reminder_end_date', '>', Carbon::now());
            })
            ->get();

        $reminders = [];
        foreach ($orders as $order) {
            $remainingTime = $order->reminder->getRemainingTime();
            if ($remainingTime) {
                $reminders[] = [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'remaining_time' => [
                        'days' => $remainingTime->days,
                        'hours' => $remainingTime->h,
                        'minutes' => $remainingTime->i,
                        'seconds' => $remainingTime->s
                    ],
                    'end_date' => $order->reminder->reminder_end_date->toISOString(),
                    'total_days' => $order->reminder->reminder_days
                ];
            }
        }

        return response()->json($reminders);
    }
}
