<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\InfoRequest;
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

    public function index()
    {
        $requests = InfoRequest::query()
            ->whereHas('order', fn($q) => $q->where('user_id', Auth::id()))
            ->where('status', InfoRequest::STATUS_OPEN)
            ->with(['order', 'doctor'])
            ->orderBy('created_at')
            ->get();

        return response()->json([
            'success'  => true,
            'requests' => $requests,
        ]);
    }

    public function respond(Request $request, InfoRequest $infoRequest)
    {
        $request->validate([
            'response' => 'required|string|min:1|max:5000',
        ]);

        if ($infoRequest->order->user_id !== Auth::id()) {
            abort(403);
        }
        if (!$infoRequest->isOpen()) {
            return response()->json([
                'success' => false,
                'message' => 'This information request is no longer open.'
            ], 422);
        }

        $resolved = $this->service->resolve($infoRequest, $request->string('response')->toString());

        return response()->json([
            'success'       => true,
            'message'       => 'Thanks — your prescriber has been notified.',
            'info_request'  => $resolved,
            'order_status'  => $resolved->order->fresh()->status,
        ]);
    }
}
