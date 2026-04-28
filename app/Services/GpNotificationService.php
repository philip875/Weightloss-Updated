<?php

namespace App\Services;

use App\Models\Order;
use App\Models\GpDetail;
use App\Models\GpEmailLog;
use App\Mail\GpNotificationMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class GpNotificationService
{
    /**
     * Send GP notification email
     *
     * @param Order $order
     * @param string $gpEmail
     * @param int $doctorId
     * @param array $requestData (ip, user_agent)
     * @return array
     */
    public function sendNotification(Order $order, string $gpEmail, int $doctorId, array $requestData = [])
    {
        $emailLog = null;

        try {
            $gpDetail = $order->customer->gpDetail;
            $gpLocation = $gpDetail ? $gpDetail->gpLocation : null;

            // Validate email matches database
            $effectiveEmail = $gpDetail ? $gpDetail->effective_email : null;

            if ($effectiveEmail && $effectiveEmail !== $gpEmail) {
                return [
                    'success' => false,
                    'message' => 'Email address does not match GP database records'
                ];
            }

            // Create GP detail if doesn't exist (legacy support)
            if (!$gpDetail) {
                GpDetail::create([
                    'user_id' => $order->customer->id,
                    'gp_email' => $gpEmail
                ]);
            }

            // Create email log
            $emailLog = $this->createEmailLog($order, $gpEmail, $doctorId, $gpLocation, $gpDetail, $requestData);

            // Send email
            Mail::to($gpEmail)->send(new GpNotificationMail($order));

            // Mark as sent
            $emailLog->markAsSent();

            Log::info('GP notification sent successfully', [
                'email_log_id' => $emailLog->id,
                'order_id' => $order->id,
                'recipient' => $gpEmail,
                'doctor_id' => $doctorId,
            ]);

            return [
                'success' => true,
                'message' => 'GP notification sent successfully to ' . $gpEmail,
                'email_log_id' => $emailLog->id,
            ];

        } catch (\Exception $e) {
            Log::error('Error sending GP notification: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'email' => $gpEmail,
                'trace' => $e->getTraceAsString()
            ]);

            // Mark as failed if log was created
            if ($emailLog) {
                $emailLog->markAsFailed($e->getMessage());
            } else {
                // Create failed log
                $this->createFailedLog($order, $gpEmail, $doctorId, $e->getMessage(), $requestData);
            }

            return [
                'success' => false,
                'message' => 'Failed to send GP notification. Please try again.',
                'error' => config('app.debug') ? $e->getMessage() : null,
            ];
        }
    }

    /**
     * Create email log entry
     */
    private function createEmailLog(Order $order, string $gpEmail, int $doctorId, $gpLocation, $gpDetail, array $requestData)
    {
        // Prepare order items
        $orderItems = $order->items->map(function($item) {
            return [
                'product_name' => $item->product_name,
                'quantity' => $item->quantity,
                'price' => $item->price,
            ];
        })->toArray();

        return GpEmailLog::create([
            'order_id' => $order->id,
            'doctor_id' => $doctorId,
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
            'sent_from_ip' => $requestData['ip'] ?? null,
            'sent_by_user_agent' => $requestData['user_agent'] ?? null,
        ]);
    }

    /**
     * Create failed email log
     */
    private function createFailedLog(Order $order, string $gpEmail, int $doctorId, string $errorMessage, array $requestData)
    {
        return GpEmailLog::create([
            'order_id' => $order->id,
            'doctor_id' => $doctorId,
            'customer_id' => $order->customer->id,
            'recipient_email' => $gpEmail,
            'from_email' => config('mail.gp_notifications.address'),
            'subject' => 'Patient Treatment Notification - ' . $order->customer->name,
            'patient_name' => $order->customer->name,
            'patient_email' => $order->customer->email,
            'status' => 'failed',
            'error_message' => $errorMessage,
            'sent_from_ip' => $requestData['ip'] ?? null,
            'sent_by_user_agent' => $requestData['user_agent'] ?? null,
        ]);
    }
}

