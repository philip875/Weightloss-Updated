<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\RefundRequest;
use App\Services\SuperPaymentsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RefundController extends Controller
{
    protected $superPaymentsService;

    public function __construct(SuperPaymentsService $superPaymentsService)
    {
        $this->superPaymentsService = $superPaymentsService;
    }

    public function index(Request $request)
    {
        $query = RefundRequest::with(['order', 'customer', 'processedBy']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search by order number or customer name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('order', function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%");
            })->orWhereHas('customer', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $refundRequests = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('superadmin.refunds.index', compact('refundRequests'));
    }

    public function show(RefundRequest $refundRequest)
    {
        $refundRequest->load(['order', 'customer', 'processedBy']);
        return view('superadmin.refunds.show', compact('refundRequest'));
    }

    public function approve(RefundRequest $refundRequest, Request $request)
    {
        $request->validate([
            'admin_notes' => 'nullable|string|max:1000'
        ]);

        $refundRequest->update([
            'status' => 'approved',
            'admin_notes' => $request->admin_notes,
            'processed_by' => Auth::id(),
            'processed_at' => now()
        ]);

        return redirect()->route('super-admin.refunds.show', $refundRequest)
            ->with('success', 'Refund request approved successfully.');
    }

    public function reject(RefundRequest $refundRequest, Request $request)
    {
        $request->validate([
            'admin_notes' => 'required|string|max:1000'
        ]);

        $refundRequest->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes,
            'processed_by' => Auth::id(),
            'processed_at' => now()
        ]);

        return redirect()->route('super-admin.refunds.show', $refundRequest)
            ->with('success', 'Refund request rejected.');
    }

    public function processRefund(RefundRequest $refundRequest, Request $request)
    {
        if ($refundRequest->status !== 'approved') {
            return redirect()->back()->with('error', 'Only approved refund requests can be processed.');
        }

        if (!$this->superPaymentsService->isConfigured()) {
            return redirect()->back()->with('error', 'Super Payments API is not configured.');
        }

        $request->validate([
            'brand_id' => 'nullable|string',
            'test_mode' => 'boolean'
        ]);

       DB::beginTransaction();
try {
    $result = $this->superPaymentsService->processRefund(
        $refundRequest->transaction_id,
        (int) ($request->amount * 100),
        $refundRequest->currency,
        'refund-' . $refundRequest->id,
        $request->brand_id,
        $request->boolean('test_mode', false)
    );
    if ($result['success']) {
        $refundRequest->update([
            'status' => 'processed',
            'refund_transaction_id' => $result['refund_id'],
            'processed_by' => Auth::id(),
            'processed_at' => now()
        ]);

        DB::commit();

        return redirect()->route('super-admin.refunds.show', $refundRequest)
            ->with('success', 'Refund processed successfully via Super Payments.');
    } else {
        DB::rollback();

        return redirect()->back()->with('error', 'Refund processing failed: ' . $result['error']);
    }
} catch (\Exception $e) {
    DB::rollback();

    return redirect()->back()->with('error', 'An error occurred while processing the refund: ' . $e->getMessage());
}

    }
}
