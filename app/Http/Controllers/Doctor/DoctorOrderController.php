<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\OrderAuditLog;
use App\Models\OrderNotification;
use App\Models\GpDetail;
use App\Models\GpEmailLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\Doctor;
use App\Mail\GpNotificationMail;
use App\Services\GpNotificationService;
use App\Services\OrderStateMachine;
use App\Services\PrescriptionService;
use App\Services\RefundCalculator;
use App\Models\Prescription;
use App\Models\RefundRequest;

/**
 * Doctor Order Controller
 *
 * Handles doctor-related order operations including:
 * - Viewing and managing patient orders
 * - Approving/rejecting orders
 * - Prescribing medications
 * - Setting reminders
 * - Sending GP notifications
 */
class DoctorOrderController extends Controller
{
    protected $orderRepository;
    protected $gpNotificationService;
    protected $stateMachine;

    public function __construct(
        OrderRepositoryInterface $orderRepository,
        GpNotificationService $gpNotificationService,
        OrderStateMachine $stateMachine
    ) {
        $this->orderRepository = $orderRepository;
        $this->gpNotificationService = $gpNotificationService;
        $this->stateMachine = $stateMachine;
    }

    /**
     * Abort with 403 if the order is already assigned to a different doctor.
     * Orders with a null doctor_id remain in the shared unassigned queue.
     */
    private function authorizeDoctorForOrder(Order $order): void
    {
        $doctorId = auth('doctor')->id();
        if ($order->doctor_id !== null && (int) $order->doctor_id !== (int) $doctorId) {
            abort(403, 'This order is assigned to another doctor.');
        }
    }

    /**
     * Display a listing of the resource.
     *
     * Orders are auto-assigned to prescribers now, so the default view is
     * "my queue" (orders assigned to me) plus any unassigned orders in the
     * shared pool that this prescriber can claim.
     */
    public function index()
    {
        $doctorId = auth('doctor')->id();
        $orders = Order::whereIn('status', ['pending', 'approved', 'awaiting_customer_info'])
            ->where(function ($q) use ($doctorId) {
                $q->where('doctor_id', $doctorId)->orWhereNull('doctor_id');
            })
            ->orderBy('created_at')
            ->paginate(30);
        return view('doctor.pages.orders.index', compact('orders'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $order = $this->orderRepository->getOrderById($id);
        // dd($order);
        if (!$order) {
            abort(404, 'Order not found.');
        }

        $this->authorizeDoctorForOrder($order);

        $order->load(['customer.gpDetail.gpLocation']);

        $reminderData = $this->getReminderData($order);
         return view('doctor.orders.show', compact('order', 'reminderData'));
    }

   private function getReminderData($order)
{
    try {
        if (!$order->relationLoaded('reminder')) {
            $order->load('reminder');
        }

        if (!$order->reminder || !$order->reminder->is_active) {
            return ['hasReminder' => false];
        }

        $reminder = $order->reminder;
        $remainingTime = $reminder->getRemainingTime(); // already returns single array
        $progressPercentage = $reminder->getTimeElapsedPercentage();

        // Calculate emails sent
        $emailStatus = $reminder->email_status ?? [];
        $emailsSent = count(array_filter($emailStatus, fn($status) => $status === true || $status === 'sent'));

        return [
            'hasReminder' => true,
            'reminder_days' => $reminder->reminder_days,
            'start_date' => $reminder->reminder_start_date->format('M d, Y H:i'),
            'end_date' => $reminder->reminder_end_date->format('M d, Y H:i'),
            'progress_percentage' => round($progressPercentage, 1),
            'status' => $reminder->getStatusText(),
            'remaining_time' => $remainingTime ? [
                'days' => $remainingTime->days,
                'hours' => $remainingTime->h,
                'minutes' => $remainingTime->i,
                'seconds' => $remainingTime->s
            ] : null,
            'email_status' => $emailStatus,
            'emails_sent' => $emailsSent,
            'is_expired' => $reminder->isExpired()
        ];

    } catch (\Exception $e) {
        Log::error('Error getting reminder data: ' . $e->getMessage());
        return ['hasReminder' => false, 'error' => $e->getMessage()];
    }
}


    /**
     * Get reminder data via AJAX
     */
    public function getReminderDataAjax($orderId)
    {
        try {
            $order = Order::with('reminder')->findOrFail($orderId);

            // Check if order belongs to authenticated doctor
            $doctorId = auth()->guard('doctor')->id();
            if ($order->doctor_id != $doctorId) {
                return response()->json(['error' => 'Unauthorized access'], 403);
            }

            $reminderData = $this->getReminderData($order);

            return response()->json($reminderData);

        } catch (\Exception $e) {
            Log::error('Error getting reminder data: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Set or update reminder for an order
     */
    public function setReminder(Request $request, $orderId)
    {
        try {
            Log::info('Setting reminder for order: ' . $orderId, $request->all());

            $request->validate([
                'reminder_days' => 'required|integer|min:1|max:365'
            ]);

            $order = Order::findOrFail($orderId);

            // Check if order belongs to authenticated doctor
            $doctorId = auth()->guard('doctor')->id();
            if ($order->doctor_id != $doctorId) {
                return response()->json(['error' => 'Unauthorized access'], 403);
            }

            // Ensure we get an integer
            $reminderDays = (int) $request->reminder_days;

            // Create or update reminder
            $reminder = $order->createReminder($reminderDays);

            Log::info('Reminder created/updated successfully', ['reminder_id' => $reminder->id]);

            return response()->json([
                'success' => true,
                'message' => "Reminder set for {$reminderDays} days successfully!",
                'data' => [
                    'reminder_days' => $reminder->reminder_days,
                    'start_date' => $reminder->reminder_start_date->format('M d, Y H:i'),
                    'end_date' => $reminder->reminder_end_date->format('M d, Y H:i'),
                    'status' => $reminder->getStatusText()
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Error setting reminder: ' . $e->getMessage(), [
                'order_id' => $orderId,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Failed to set reminder: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel reminder for an order
     */
    public function cancelReminder($orderId)
    {
        try {
            $order = Order::with('reminder')->findOrFail($orderId);

            // Check if order belongs to authenticated doctor
            $doctorId = auth()->guard('doctor')->id();
            if ($order->doctor_id != $doctorId) {
                return response()->json(['error' => 'Unauthorized access'], 403);
            }

            if (!$order->reminder) {
                return response()->json(['error' => 'No reminder found'], 404);
            }

            $order->reminder->update(['is_active' => false]);

            return response()->json([
                'success' => true,
                'message' => 'Reminder cancelled successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error cancelling reminder: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function approveOrder($id)
{
         $order = $this->orderRepository->getOrderById($id);
         if (!$order) {
             abort(404, 'Order not found.');
         }
         $this->authorizeDoctorForOrder($order);

         // Claim unassigned orders to the approving doctor so subsequent
         // actions stay with them.
         if ($order->doctor_id === null) {
             $order->doctor_id = auth('doctor')->id();
             $order->save();
         }

         $this->stateMachine->transition($order, 'approved');

        return redirect()->route('doctor.patients.all')->with('success', 'Order approved successfully.');
    }

    public function updateStatus(UpdateOrderStatusRequest $request, $id)
    {
        $order = $this->orderRepository->getOrderById($id);
        if (!$order) {
            abort(404, 'Order not found.');
        }
        $this->authorizeDoctorForOrder($order);

        $this->stateMachine->transition($order, 'rejected', [
            'reason' => $request->input('reason'),
        ]);

        // If the order had already been paid for, raise a refund request
        // minus the admin fee. The refund is processed when a super-admin
        // approves it (which will call SuperPayments in Phase 3).
        $paidPayment = $order->allPayments()
            ->where('status', 'paid')
            ->where('amount', '>', 0)
            ->whereIn('payment_type', ['original', null])
            ->first();

        if ($paidPayment) {
            $calculator = app(RefundCalculator::class);
            $calc = $calculator->compute(
                (float) $paidPayment->amount,
                RefundCalculator::REASON_DOCTOR_REJECT
            );

            if ($calc['refund_amount'] > 0) {
                RefundRequest::create([
                    'order_id'       => $order->id,
                    'customer_id'    => $order->user_id,
                    'refund_amount'  => $calc['refund_amount'],
                    'currency'       => 'GBP',
                    'reason'         => 'Prescription rejected by doctor. Admin fee retained: £'
                                       . number_format($calc['admin_fee'], 2),
                    'transaction_id' => $paidPayment->payment_id,
                    'status'         => 'pending',
                ]);

                OrderAuditLog::record(
                    $order->id,
                    'refund.requested',
                    'rejected',
                    'rejected',
                    $calc
                );
            }
        }

        return redirect()->route('doctor.patients.all')
            ->with('success', 'Order status updated to Rejected successfully');
    }

    public function allPatients()
    {
        // Scope "my patients" to orders assigned to the authenticated doctor.
        $orders = Order::whereIn('status', ['approved'])
            ->where('doctor_id', auth('doctor')->id())
            ->paginate(30);
        return view('doctor.pages.patient.index', compact('orders'));
    }

public function awaitingPatients()
{
    // Show each doctor THEIR pending queue plus the shared pool of
    // unassigned pending orders they can claim.
    $doctorId = auth('doctor')->id();
    $orders = Order::where('status', 'pending')
        ->where(function ($q) use ($doctorId) {
            $q->where('doctor_id', $doctorId)->orWhereNull('doctor_id');
        })
        ->orderBy('created_at')
        ->paginate(50);

        $notification = OrderNotification::where('target_type', 'doctor')
    ->where('type', 'order_pending')
    ->first();

if ($notification) {
    $notification->update([
        'is_read' => true,
        'read_at' => now(),
    ]);
}
    return view('doctor.pages.patient.index', compact('orders'));
}


    public function rejectedPatients()
    {
        $orders = Order::whereIn('status', ['rejected'])->paginate(30);
          $notification = OrderNotification::where('target_type', 'doctor')
    ->where('type', 'order_rejected')
    ->first();

if ($notification) {
    $notification->update([
        'is_read' => true,
        'read_at' => now(),
    ]);
}
        return view('doctor.pages.patient.index', compact('orders'));
    }
 /**
  * Issue a prescription: creates Prescription + items, renders PDF,
  * moves the order to 'prescribed'.
  */
 public function prescribeOrder(Request $request, $orderId, PrescriptionService $prescriptionService)
{
    try {
        $request->validate([
            'directions'                    => 'required|string|min:10|max:2000',
            'items'                         => 'required|array|min:1',
            'items.*.medication_name'       => 'required|string|max:255',
            'items.*.quantity'              => 'required|integer|min:1',
            'items.*.product_id'            => 'nullable|integer|exists:products,id',
            'items.*.strength'              => 'nullable|string|max:100',
            'items.*.dose'                  => 'nullable|string|max:100',
            'items.*.frequency'             => 'nullable|string|max:100',
            'items.*.route'                 => 'nullable|string|max:50',
            'items.*.duration'              => 'nullable|string|max:100',
            'items.*.notes'                 => 'nullable|string|max:255',
        ]);

        $order = Order::findOrFail($orderId);
        $doctor = auth('doctor')->user();
        if (!$doctor) {
            return response()->json(['success' => false, 'message' => 'Not authenticated.'], 403);
        }

        // Another doctor already owns this order — block.
        if ($order->doctor_id && (int) $order->doctor_id !== (int) $doctor->id) {
            $existingDoctor = Doctor::find($order->doctor_id);
            return response()->json([
                'success' => false,
                'message' => 'This order is assigned to Dr. ' . ($existingDoctor->name ?? 'Another Doctor')
            ], 422);
        }

        // Claim unassigned orders for this prescriber.
        if (!$order->doctor_id) {
            $order->doctor_id = $doctor->id;
            $order->save();
        }

        if (!in_array($order->status, ['approved', 'pending', 'awaiting_customer_info'], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot issue a prescription from status: ' . $order->status
            ], 422);
        }

        $prescription = $prescriptionService->issue(
            $order,
            $doctor,
            $request->input('directions'),
            $request->input('items')
        );

        $order->forceFill(['prescribed_at' => now()])->save();

        // The state machine only allows prescribed after approved/amended —
        // pull through approved first if we're coming from elsewhere.
        if ($order->status !== 'approved' && $order->status !== 'amended') {
            $order->status = 'approved';
            $order->save();
        }
        $this->stateMachine->transition($order, 'prescribed', [
            'doctor_id'           => $doctor->id,
            'doctor_name'         => $doctor->name,
            'prescription_id'     => $prescription->id,
            'prescription_number' => $prescription->prescription_number,
        ]);

        return response()->json([
            'success'             => true,
            'message'             => 'Prescription issued and PDF generated.',
            'doctor_name'         => $doctor->name,
            'order_id'            => $order->id,
            'prescription_id'     => $prescription->id,
            'prescription_number' => $prescription->prescription_number,
            'pdf_url'             => route('doctor.prescriptions.pdf', $prescription->id),
        ]);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Order not found.'
        ], 404);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid data provided.',
            'errors' => $e->errors()
        ], 422);

    } catch (\Exception $e) {
        Log::error('Prescription issue failed', [
            'order_id' => $orderId,
            'error'    => $e->getMessage(),
        ]);
        return response()->json([
            'success' => false,
            'message' => 'An unexpected error occurred while issuing the prescription. Please try again.'
        ], 500);
    }
}

 /**
  * JSON list of the order's current items — populates the prescribe modal.
  */
 public function itemsForPrescription($orderId)
 {
     $doctor = auth('doctor')->user();
     if (!$doctor) { abort(403); }

     $order = Order::with('items.product')->findOrFail($orderId);
     $this->authorizeDoctorForOrder($order);

     return response()->json([
         'success' => true,
         'items'   => $order->items->map(fn($i) => [
             'product_id'   => $i->product_id,
             'product_name' => $i->product_name ?: optional($i->product)->title,
             'quantity'     => $i->quantity,
         ])->values(),
     ]);
 }

 /**
  * Stream the stored prescription PDF. Only the issuing doctor may view it
  * through this endpoint; dispensary and customer have their own routes.
  */
 public function prescriptionPdf($prescriptionId)
 {
     $doctor = auth('doctor')->user();
     if (!$doctor) { abort(403); }

     $prescription = Prescription::findOrFail($prescriptionId);

     if ((int) $prescription->doctor_id !== (int) $doctor->id) {
         abort(403, 'This prescription was issued by another doctor.');
     }

     if (!$prescription->pdf_path || !\Illuminate\Support\Facades\Storage::disk('local')->exists($prescription->pdf_path)) {
         abort(404, 'Prescription PDF missing. Please regenerate.');
     }

     return response(
         \Illuminate\Support\Facades\Storage::disk('local')->get($prescription->pdf_path),
         200,
         [
             'Content-Type'        => 'application/pdf',
             'Content-Disposition' => 'inline; filename="' . $prescription->prescription_number . '.pdf"',
         ]
     );
 }

    /**
     * Send GP notification email
     */
    public function sendGpNotification(Request $request, $orderId)
    {
        $request->validate([
            'gp_email' => 'required|email'
        ]);

        $order = Order::with(['customer.gpDetail.gpLocation', 'shippingDetails', 'items.product'])
            ->findOrFail($orderId);

        // Check authorization
        if ($order->doctor_id != auth()->guard('doctor')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access'
            ], 403);
        }

        // Send notification using service
        $result = $this->gpNotificationService->sendNotification(
            $order,
            $request->gp_email,
            auth()->guard('doctor')->id(),
            [
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]
        );

        $statusCode = $result['success'] ? 200 : 500;
        return response()->json($result, $statusCode);
    }
}
