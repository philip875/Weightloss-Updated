<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Order;
use App\Services\DoctorAvailabilityService;
use App\Services\OrderAssignmentService;
use Illuminate\Http\Request;

/**
 * Super-admin view of the prescriber queue: live workload per doctor,
 * online/offline, and a one-click "reassign this doctor's queue" action
 * for when someone's unexpectedly off (illness, etc.).
 */
class PrescriberWorkloadController extends Controller
{
    protected DoctorAvailabilityService $availability;
    protected OrderAssignmentService $assignment;

    public function __construct(
        DoctorAvailabilityService $availability,
        OrderAssignmentService $assignment
    ) {
        $this->availability = $availability;
        $this->assignment = $assignment;
    }

    public function index()
    {
        $doctors = Doctor::where('is_active', true)
            ->withCount([
                'assignedOrders as pending_count' => fn($q) => $q->where('status', 'pending'),
                'assignedOrders as awaiting_info_count' => fn($q) => $q->where('status', 'awaiting_customer_info'),
                'assignedOrders as prescribed_count' => fn($q) => $q->where('status', 'prescribed'),
            ])
            ->orderByDesc('is_available')
            ->orderByDesc('last_seen_at')
            ->get()
            ->map(function ($d) {
                $d->online = $this->availability->isOnline($d);
                $d->open_queue = $d->pending_count + $d->awaiting_info_count;
                return $d;
            });

        $unassignedCount = Order::whereNull('doctor_id')
            ->whereIn('status', ['pending', 'awaiting_customer_info'])
            ->count();

        return view('superadmin.prescribers.workload', compact('doctors', 'unassignedCount'));
    }

    public function reassign(Request $request, Doctor $doctor)
    {
        $request->validate([
            'reason' => 'nullable|string|max:255',
        ]);

        $moved = $this->assignment->reassignDoctor(
            $doctor,
            $request->input('reason', 'admin_forced')
        );

        return back()->with('success', "Reassigned {$moved} order(s) from {$doctor->name} to other available prescribers.");
    }

    public function setAvailability(Request $request, Doctor $doctor)
    {
        $request->validate(['is_available' => 'required|boolean']);

        $doctor->forceFill([
            'is_available' => $request->boolean('is_available'),
        ])->save();

        if (!$request->boolean('is_available')) {
            $this->assignment->releaseDoctor($doctor);
        }

        return back()->with('success', "Set {$doctor->name} to " . ($doctor->is_available ? 'on-shift' : 'off-shift') . '.');
    }
}
