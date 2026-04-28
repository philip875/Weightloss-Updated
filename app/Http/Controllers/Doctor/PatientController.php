<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\OrderNotification;
use App\Models\GpDetail;
use App\Models\GpEmailLog;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\Doctor;
use App\Mail\GpNotificationMail;
class PatientController extends Controller
{
    protected $orderRepository;

    public function __construct(OrderRepositoryInterface $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $orders = Order::whereIn('status', ['pending', 'approved'])->paginate(30);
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
        $statusHistory = $this->orderRepository->updateOrderStatus(
            $id,
            'approved',
            ''
        );

        return redirect()->route('doctor.patients.all')->with('success', 'Order approved successfully.');
    }

    public function updateStatus(UpdateOrderStatusRequest $request, $id)
    {
        $order = $this->orderRepository->getOrderById($id);
        $statusHistory = $this->orderRepository->updateOrderStatus(
            $id,
            'rejected',
            ''
        );

        return redirect()->route('doctor.patients.all')
            ->with('success', 'Order status updated to Rejected successfully');
    }

    public function allPatients()
    {
        $orders = Order::whereIn('status', ['approved'])->paginate(30);
        return view('doctor.pages.patient.index', compact('orders'));
    }

public function awaitingPatients()
{
    $orders = Order::where('status', 'pending')->paginate(1000000);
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
 public function prescribeOrder(Request $request, $orderId)
{
    try {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id'
        ]);
        $order = Order::findOrFail($orderId);
        if ($order->doctor_id) {
            $existingDoctor = Doctor::find($order->doctor_id);
            return response()->json([
                'success' => false,
                'message' => 'This order has already been prescribed by Dr. ' . ($existingDoctor ? $existingDoctor->name : 'Another Doctor')
            ], 422);
        }
        $doctor = auth('doctor')->user();
        if ($request->doctor_id != $doctor->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized: You can only prescribe orders for yourself.'
            ], 403);
        }
        $order->update([
            'doctor_id' => $doctor->id,
            'prescribed_at' => now()
        ]);
        return response()->json([
            'success' => true,
            'message' => 'Order prescribed successfully!',
            'doctor_name' => $doctor->name,
            'order_id' => $order->id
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
        return response()->json([
            'success' => false,
            'message' => 'An unexpected error occurred while prescribing the order. Please try again.'
        ], 500);
    }
}

    public function sendGpNotification(Request $request, $orderId)
    {
        $emailLog = null;

        try {
            $request->validate([
                'gp_email' => 'required|email'
            ]);

            $order = Order::with(['customer.gpDetail.gpLocation', 'shippingDetails', 'items.product'])->findOrFail($orderId);

            if ($order->doctor_id != auth()->guard('doctor')->id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized access'
                ], 403);
            }

            $gpEmail = $request->gp_email;
            $gpDetail = $order->customer->gpDetail;
            $gpLocation = $gpDetail ? $gpDetail->gpLocation : null;

            // Get effective GP email from location or detail
            $effectiveEmail = null;
            if ($gpDetail) {
                $effectiveEmail = $gpDetail->effective_email;
            }

            // Validate that the provided email matches the effective email
            if ($effectiveEmail && $effectiveEmail !== $gpEmail) {
                return response()->json([
                    'success' => false,
                    'message' => 'Email address does not match GP database records'
                ], 422);
            }

            // If no GP detail exists yet, create one (legacy support)
            if (!$gpDetail) {
                GpDetail::create([
                    'user_id' => $order->customer->id,
                    'gp_email' => $gpEmail
                ]);
            }

            // Prepare order items for logging
            $orderItems = $order->items->map(function($item) {
                return [
                    'product_name' => $item->product_name,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                ];
            })->toArray();

            // Create comprehensive email log
            $emailLog = GpEmailLog::create([
                'order_id' => $order->id,
                'doctor_id' => auth()->guard('doctor')->id(),
                'customer_id' => $order->customer->id,
                'gp_location_id' => $gpLocation ? $gpLocation->id : null,
                'recipient_email' => $gpEmail,
                'from_email' => config('mail.gp_notifications.address'),
                'subject' => 'Patient Treatment Notification - ' . $order->customer->name,
                'gp_practice_name' => $gpLocation ? $gpLocation->practice_name : ($gpDetail->gp_practice_name ?? null),
                'gp_practice_code' => $gpLocation ? $gpLocation->practice_code : null,
                'patient_name' => $order->customer->name,
                'patient_email' => $order->customer->email,
                'order_items' => $orderItems,
                'status' => 'pending',
                'sent_from_ip' => $request->ip(),
                'sent_by_user_agent' => $request->userAgent(),
            ]);

            // Send email
            Mail::to($gpEmail)->send(new GpNotificationMail($order));

            // Mark as sent
            $emailLog->markAsSent();

            Log::info('GP notification sent successfully', [
                'email_log_id' => $emailLog->id,
                'order_id' => $order->id,
                'recipient' => $gpEmail,
                'doctor_id' => auth()->guard('doctor')->id(),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'GP notification sent successfully to ' . $gpEmail,
                'email_log_id' => $emailLog->id,
            ]);

        } catch (\Exception $e) {
            Log::error('Error sending GP notification: ' . $e->getMessage(), [
                'order_id' => $orderId,
                'email' => $request->gp_email ?? 'unknown',
                'trace' => $e->getTraceAsString()
            ]);

            // Mark as failed if log was created
            if ($emailLog) {
                $emailLog->markAsFailed($e->getMessage());
            } elseif (isset($order)) {
                // Create failed log if email log wasn't created yet
                GpEmailLog::create([
                    'order_id' => $order->id,
                    'doctor_id' => auth()->guard('doctor')->id(),
                    'customer_id' => $order->customer->id,
                    'recipient_email' => $request->gp_email,
                    'from_email' => config('mail.gp_notifications.address'),
                    'subject' => 'Patient Treatment Notification - ' . $order->customer->name,
                    'patient_name' => $order->customer->name,
                    'patient_email' => $order->customer->email,
                    'status' => 'failed',
                    'error_message' => $e->getMessage(),
                    'sent_from_ip' => $request->ip(),
                    'sent_by_user_agent' => $request->userAgent(),
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to send GP notification. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ], 500);
        }
    }
}
