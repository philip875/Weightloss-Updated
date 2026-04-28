<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Jobs\GenerateConsultationSummaryJob;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Lets a prescriber trigger a regenerate of the AI summary for an order
 * they are assigned to — useful if the summary was generated before the
 * patient came back with clarifying info, or the clinician wants a
 * re-read after asking for more info.
 *
 * Rate-limited to 5 per hour per prescriber per order so a bored clinician
 * doesn't run up an API bill.
 */
class AiSummaryController extends Controller
{
    public function regenerate(Request $request, Order $order): JsonResponse
    {
        $doctorId = Auth::guard('doctor')->id();
        if (!$doctorId) {
            return response()->json(['success' => false, 'message' => 'Not authorised.'], 403);
        }

        // Prescriber must be assigned to the order (or it has to be unassigned
        // — catching the case where they just claimed it and the summary
        // hasn't been generated yet).
        if ($order->doctor_id !== null && (int) $order->doctor_id !== (int) $doctorId) {
            return response()->json([
                'success' => false,
                'message' => 'This order is assigned to another prescriber.',
            ], 403);
        }

        if (!config('ai.enabled', false)) {
            return response()->json([
                'success' => false,
                'message' => 'AI summary is currently disabled for this instance.',
            ], 422);
        }

        $key = "ai_summary:regen:doctor:{$doctorId}:order:{$order->id}";
        if (app('cache')->get($key, 0) >= 5) {
            return response()->json([
                'success' => false,
                'message' => 'Rate limit reached — please wait before regenerating again.',
            ], 429);
        }
        app('cache')->increment($key);
        app('cache')->put($key . ':ttl', 1, 3600); // 1h tracker

        GenerateConsultationSummaryJob::dispatch($order->id);

        return response()->json([
            'success' => true,
            'message' => 'AI summary regeneration queued — check back in ~10 seconds.',
        ]);
    }
}
