<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\RefundRequest;
use App\Models\Order;
use App\Services\RefundCalculator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RefundController extends Controller
{
    protected RefundCalculator $calculator;

    public function __construct(RefundCalculator $calculator)
    {
        $this->calculator = $calculator;
    }

    public function store(Request $request, Order $order)
    {
        try {
            // Check authorization
            if ($order->user_id !== Auth::id()) {
                return response()->json(['error' => 'Unauthorized access to this order'], 403);
            }

            // Check for existing refund request
            $existingRequest = RefundRequest::where('order_id', $order->id)
                ->whereIn('status', ['pending', 'approved', 'processed'])
                ->first();

            if ($existingRequest) {
                return response()->json([
                    'success' => false,
                    'error' => 'A refund request already exists for this order'
                ], 400);
            }

            // Validate input with detailed error messages
            $request->validate([
                'reason' => [
                    'required',
                    'string',
                    'min:10',
                    'max:1000'
                ]
            ], [
                'reason.required' => 'Please provide a reason for the refund.',
                'reason.min' => 'Reason must be at least 10 characters long.',
                'reason.max' => 'Reason cannot exceed 1000 characters.'
            ]);

            // Customer-initiated refunds are treated as cancellations — the
            // refund amount is computed server-side from the order total less
            // the admin fee. Never trust a client-supplied amount.
            $calc = $this->calculator->compute(
                (float) $order->total,
                RefundCalculator::REASON_CUSTOMER_CANCEL
            );

            if ($calc['refund_amount'] <= 0) {
                return response()->json([
                    'success' => false,
                    'error'   => 'This order is below the minimum refundable amount once the admin fee has been applied.'
                ], 422);
            }

            // Get payment transaction ID safely
            $transactionId = null;
            if ($order->payment) {
                $transactionId = $order->payment->payment_id ?? $order->payment->transaction_id ?? null;
            }

            Log::info('Creating refund request', [
                'order_id' => $order->id,
                'customer_id' => Auth::id(),
                'original_amount' => $calc['original_amount'],
                'admin_fee' => $calc['admin_fee'],
                'refund_amount' => $calc['refund_amount'],
                'currency' => 'GBP',
                'reason' => $request->reason,
                'transaction_id' => $transactionId,
                'status' => 'pending'
            ]);

            $refundRequest = RefundRequest::create([
                'order_id' => $order->id,
                'customer_id' => Auth::id(),
                'refund_amount' => $calc['refund_amount'],
                'currency' => 'GBP',
                'reason' => trim($request->reason) . ' [Admin fee retained: £' . number_format($calc['admin_fee'], 2) . ']',
                'transaction_id' => $transactionId,
                'status' => 'pending'
            ]);

            Log::info('Refund request created successfully', [
                'refund_request_id' => $refundRequest->id,
                'order_number' => $order->order_number
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Refund request submitted. £' . number_format($calc['admin_fee'], 2) . ' admin fee will be retained; £' . number_format($calc['refund_amount'], 2) . ' will be returned once approved.',
                'data' => [
                    'refund_request_id' => $refundRequest->id,
                    'order_number' => $order->order_number,
                    'original_amount' => number_format($calc['original_amount'], 2),
                    'admin_fee' => number_format($calc['admin_fee'], 2),
                    'refund_amount' => number_format($calc['refund_amount'], 2),
                    'status' => $refundRequest->status,
                    'created_at' => $refundRequest->created_at->format('Y-m-d H:i:s')
                ]
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Refund request validation failed', [
                'order_id' => $order->id,
                'errors' => $e->errors()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Refund request creation failed', [
                'order_id' => $order->id ?? null,
                'user_id' => Auth::id(),
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'stack_trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'An unexpected error occurred while processing your refund request. Please try again or contact support if the problem persists.'
            ], 500);
        }
    }

    public function index()
    {
        try {
            $refundRequests = RefundRequest::with(['order'])
                ->where('customer_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->paginate(10);

            return view('customer.refunds.index', compact('refundRequests'));

        } catch (\Exception $e) {
            Log::error('Failed to load refund requests', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to load refund requests. Please try again.');
        }
    }

    public function show(RefundRequest $refundRequest)
    {
        try {
            // Validate ownership
            if ($refundRequest->customer_id !== Auth::id()) {
                abort(403, 'You are not authorized to view this refund request.');
            }

            return view('customer.refunds.show', compact('refundRequest'));

        } catch (\Exception $e) {
            Log::error('Failed to show refund request', [
                'refund_request_id' => $refundRequest->id ?? null,
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return back()->with('error', 'Failed to load refund request details.');
        }
    }
}
