<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\InfoRequest;
use App\Models\Order;
use App\Services\InfoRequestService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InfoRequestController extends Controller
{
    protected InfoRequestService $service;

    public function __construct(InfoRequestService $service)
    {
        $this->service = $service;
    }

    public function store(Request $request, Order $order)
    {
        $request->validate([
            'question' => 'required|string|min:5|max:2000',
        ]);

        $doctor = Auth::guard('doctor')->user();
        if (!$doctor) {
            abort(403);
        }
        if ($order->doctor_id !== null && (int) $order->doctor_id !== (int) $doctor->id) {
            abort(403, 'This order is assigned to another doctor.');
        }

        $infoRequest = $this->service->open($order, $doctor, $request->string('question')->toString());

        return response()->json([
            'success'         => true,
            'message'         => 'Customer has been notified and the order is now awaiting their response.',
            'info_request_id' => $infoRequest->id,
            'order_status'    => $order->fresh()->status,
        ]);
    }

    public function index(Order $order)
    {
        $doctor = Auth::guard('doctor')->user();
        if (!$doctor) {
            abort(403);
        }
        if ($order->doctor_id !== null && (int) $order->doctor_id !== (int) $doctor->id) {
            abort(403);
        }

        return response()->json([
            'success'  => true,
            'requests' => $order->infoRequests()->orderByDesc('created_at')->get(),
        ]);
    }
}
