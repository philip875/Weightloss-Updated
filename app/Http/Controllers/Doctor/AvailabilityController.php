<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\OrderAuditLog;
use App\Services\OrderAssignmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AvailabilityController extends Controller
{
    protected OrderAssignmentService $assignmentService;

    public function __construct(OrderAssignmentService $assignmentService)
    {
        $this->assignmentService = $assignmentService;
    }

    public function update(Request $request)
    {
        $request->validate([
            'is_available' => 'required|boolean',
        ]);

        $doctor = Auth::guard('doctor')->user();
        if (!$doctor) {
            abort(403);
        }

        $goingOffShift = !$request->boolean('is_available');

        $doctor->forceFill([
            'is_available' => $request->boolean('is_available'),
            'last_seen_at' => now(),
        ])->save();

        $released = 0;
        if ($goingOffShift) {
            $released = $this->assignmentService->releaseDoctor($doctor);
        }

        return response()->json([
            'success'        => true,
            'is_available'   => $doctor->is_available,
            'released_count' => $released,
            'message'        => $goingOffShift
                ? "You're off-shift. {$released} unreviewed order(s) were redistributed."
                : "You're back on shift and available for new orders.",
        ]);
    }
}
