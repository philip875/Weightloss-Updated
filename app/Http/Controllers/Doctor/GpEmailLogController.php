<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\GpEmailLog;
use Illuminate\Http\Request;

class GpEmailLogController extends Controller
{
    /**
     * Display GP email logs for the authenticated doctor
     */
    public function index(Request $request)
    {
        $doctorId = auth()->guard('doctor')->id();

        $query = GpEmailLog::where('doctor_id', $doctorId)
            ->with(['order', 'customer', 'gpLocation']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by patient name or GP email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('patient_name', 'like', "%{$search}%")
                  ->orWhere('recipient_email', 'like', "%{$search}%")
                  ->orWhere('gp_practice_name', 'like', "%{$search}%");
            });
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('sent_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('sent_at', '<=', $request->date_to);
        }

        $emailLogs = $query->latest('created_at')->paginate(20);

        // Statistics
        $stats = [
            'total' => GpEmailLog::where('doctor_id', $doctorId)->count(),
            'sent' => GpEmailLog::where('doctor_id', $doctorId)->where('status', 'sent')->count(),
            'failed' => GpEmailLog::where('doctor_id', $doctorId)->where('status', 'failed')->count(),
            'pending' => GpEmailLog::where('doctor_id', $doctorId)->where('status', 'pending')->count(),
        ];

        return view('doctor.gp-email-logs.index', compact('emailLogs', 'stats'));
    }

    /**
     * Display a specific email log
     */
    public function show($id)
    {
        $doctorId = auth()->guard('doctor')->id();

        $emailLog = GpEmailLog::where('doctor_id', $doctorId)
            ->with(['order', 'customer', 'gpLocation'])
            ->findOrFail($id);

        return view('doctor.gp-email-logs.show', compact('emailLog'));
    }
}

