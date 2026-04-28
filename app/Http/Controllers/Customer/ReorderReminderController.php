<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PrescriptionReorderReminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Customer-facing view of their reorder reminders + dismiss action.
 *
 * Different from the existing ReminderController (doctor-set follow-up
 * timers). This controller handles PrescriptionReorderReminder rows —
 * system-generated from prescription duration.
 */
class ReorderReminderController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $active = PrescriptionReorderReminder::query()
            ->with(['order', 'prescriptionItem'])
            ->activeFor($userId)
            ->orderBy('remind_at')
            ->get();

        $past = PrescriptionReorderReminder::query()
            ->with(['order'])
            ->where('user_id', $userId)
            ->whereIn('status', ['dismissed', 'reordered', 'cancelled'])
            ->orderByDesc('updated_at')
            ->limit(20)
            ->get();

        return view('customer.reminders.index', compact('active', 'past'));
    }

    public function dismiss(Request $request, PrescriptionReorderReminder $reminder)
    {
        if ($reminder->user_id !== Auth::id()) abort(403);

        $reminder->dismiss();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }
        return back()->with('success', 'Reminder dismissed.');
    }
}
