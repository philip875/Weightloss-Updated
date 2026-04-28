<?php
namespace App\Repositories;
use App\Mail\OrderCreated;
use App\Mail\OrderStatusUpdated;
use App\Mail\OrderShipped;
use App\Mail\OrderDelivered;
use App\Mail\PaymentConfirmation;
use App\Mail\WeightLossWelcome;
use App\Mail\WeightLossProgress;
use App\Mail\WeightLossGoalAchieved;
use App\Models\Order;
use App\Models\User;
use App\Repositories\Interfaces\EmailRepositoryInterface;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\DoctorMessageMail;
use App\Mail\UserMessageMail;

class EmailRepository implements EmailRepositoryInterface
{
    /**
     * Send an email notification about order creation
     *
     * @param Order $order The order that was created
     * @return bool Whether the email was sent successfully
     */
    public function sendOrderCreatedNotification(Order $order)
    {
        // dd($order);
        try {
            $customer = $order->customer;
             $doctor = $order->doctor;
            $dispensary = $order->dispensary;
            $order->load(['discounts']);

            // Send to customer
            Mail::to($customer->email)->send(new OrderCreated($order));

            // Send to doctor if applicable
            // if ($doctor) {
            //     Mail::to($doctor->email)->send(new OrderCreated($order, 'doctor'));
            // }

            // Send to dispensary if applicable
            // if ($dispensary) {
            //     Mail::to($dispensary->email)->send(new OrderCreated($order, 'dispensary'));
            // }
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send order created notification: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'trace' => $e->getTraceAsString()
            ]);

            return false;
        }
    }

    /**
     * Send an email notification about order status updates
     *
     * @param Order $order The order with updated status
     * @param string $previousStatus The previous status of the order
     * @param string $comment Optional comment about the status change
     * @return bool Whether the email was sent successfully
     */
    public function sendOrderStatusUpdatedNotification(Order $order, $previousStatus, $comment = null)
    {
        // dd($order, $previousStatus);
        try {
            $customer = $order->customer;
            if ($order->status != $previousStatus) {
                Mail::to($customer->email)->send(new OrderStatusUpdated($order, $previousStatus, $comment));
                if (in_array($order->status, ['processing', 'cancelled', 'refunded'])) {
                    $dispensary = $order->dispensary;
                    if ($dispensary) {
                        Mail::to($dispensary->email)->send(new OrderStatusUpdated($order, $previousStatus, $comment, 'dispensary'));
                    }
                }
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send order status notification: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'new_status' => $order->status,
                'previous_status' => $previousStatus,
                'trace' => $e->getTraceAsString()
            ]);

            return false;
        }
    }

    /**
     * Send an email notification when an order is shipped
     *
     * @param Order $order The shipped order
     * @param string $trackingNumber Optional tracking number
     * @param string $carrier Optional shipping carrier
     * @return bool Whether the email was sent successfully
     */
    public function sendOrderShippedNotification(Order $order, $trackingNumber = null, $carrier = null)
    {
        try {
            $customer = $order->customer;
            $shippingDetails = $order->shippingDetails;

            // Use provided tracking info or get from shipping details
            $trackingNumber = $trackingNumber ?? $shippingDetails->tracking_number;
            $carrier = $carrier ?? $shippingDetails->shipping_carrier;

            Mail::to($customer->email)->send(new OrderShipped($order, $trackingNumber, $carrier));

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send order shipped notification: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'tracking_number' => $trackingNumber ?? 'none',
                'trace' => $e->getTraceAsString()
            ]);

            return false;
        }
    }

    /**
     * Send an email notification when an order is delivered
     *
     * @param Order $order The delivered order
     * @param string $notes Optional delivery notes
     * @return bool Whether the email was sent successfully
     */
    public function sendOrderDeliveredNotification(Order $order, $notes = null)
    {
        try {
            $customer = $order->customer;
            $shippingDetails = $order->shippingDetails;

            // Use provided notes or get from shipping details
            $notes = $notes ?? $shippingDetails->delivery_notes;

            Mail::to($customer->email)->send(new OrderDelivered($order, $notes));

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send order delivered notification: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'trace' => $e->getTraceAsString()
            ]);

            return false;
        }
    }

    /**
     * Send a payment confirmation email
     *
     * @param Order $order The order that was paid for
     * @param array $paymentDetails Optional additional payment details
     * @return bool Whether the email was sent successfully
     */
    public function sendPaymentConfirmationNotification(Order $order, array $paymentDetails = [])
    {
        try {
            $customer = $order->customer;
            $payment = $order->payment;

            Mail::to($customer->email)->send(new PaymentConfirmation($order, $payment, $paymentDetails));

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send payment confirmation: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'payment_id' => $order->payment ? $order->payment->id : 'none',
                'trace' => $e->getTraceAsString()
            ]);

            return false;
        }
    }

    /**
     * Send a welcome email for weight loss program
     *
     * @param User $user The user to send the welcome email to
     * @param array $programDetails Optional program details
     * @return bool Whether the email was sent successfully
     */
    public function sendWeightLossWelcomeEmail(User $user, array $programDetails = [])
    {
        try {
            Mail::to($user->email)->send(new WeightLossWelcome($user, $programDetails));

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send weight loss welcome email: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'trace' => $e->getTraceAsString()
            ]);

            return false;
        }
    }

    /**
     * Send a progress update email for weight loss program
     *
     * @param User $user The user to send the progress email to
     * @param array $progressData Data about user's progress
     * @return bool Whether the email was sent successfully
     */
    public function sendWeightLossProgressEmail(User $user, array $progressData)
    {
        try {
            Mail::to($user->email)->send(new WeightLossProgress($user, $progressData));

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send weight loss progress email: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'trace' => $e->getTraceAsString()
            ]);

            return false;
        }
    }

    /**
     * Send a goal achievement email for weight loss program
     *
     * @param User $user The user to send the goal achievement email to
     * @param array $achievementData Data about the goal achievement
     * @return bool Whether the email was sent successfully
     */
    public function sendWeightLossGoalAchievedEmail(User $user, array $achievementData)
    {
        try {
            Mail::to($user->email)->send(new WeightLossGoalAchieved($user, $achievementData));

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send weight loss goal achievement email: ' . $e->getMessage(), [
                'user_id' => $user->id,
                'trace' => $e->getTraceAsString()
            ]);

            return false;
        }
    }
    /**
     * Clean HTML content for email notifications
     * Removes HTML tags but preserves basic formatting
     *
     * @param string $htmlContent
     * @return string
     */
    private function cleanHtmlForEmail($htmlContent)
    {
        if (empty($htmlContent)) {
            return '';
        }

        // Remove all HTML tags
        $cleanContent = strip_tags($htmlContent);
        
        // Decode HTML entities
        $cleanContent = html_entity_decode($cleanContent, ENT_QUOTES, 'UTF-8');
        
        // Clean up extra whitespace
        $cleanContent = preg_replace('/\s+/', ' ', $cleanContent);
        
        // Trim whitespace
        $cleanContent = trim($cleanContent);
        
        return $cleanContent;
    }

    /**
     * Send a message from doctor to user
 *
 * @param \App\Models\Doctor $doctor The doctor sending the message
 * @param \App\Models\User $user The user receiving the message
 * @param string $message The message content
 * @return bool Whether the email was sent successfully
 */
public function sendDoctorMessageToUser($doctor, $user, $message, $attachment = null, $messageType = 'text')
{
    try {
        // Validate inputs - message can be empty if there's an attachment
        if (!$doctor || !$user || (empty($message) && empty($attachment))) {
            Log::error('Invalid parameters for sendDoctorMessageToUser', [
                'doctor_exists' => !is_null($doctor),
                'user_exists' => !is_null($user),
                'message_exists' => !is_null($message),
                'attachment_exists' => !is_null($attachment)
            ]);
            return false;
        }

        // Check if user has valid email
        if (!$user->email || !filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
            Log::error('Invalid user email for doctor message', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);
            return false;
        }

        // Prepare message content for email - clean HTML tags
        $emailMessage = $this->cleanHtmlForEmail($message);
        if (empty($emailMessage) && $attachment) {
            $emailMessage = "Dr. {$doctor->name} sent you a " . ucfirst($messageType);
        }

        Log::info('Sending doctor message email', [
            'doctor_id' => $doctor->id,
            'doctor_name' => $doctor->name,
            'user_id' => $user->id,
            'user_email' => $user->email,
            'message_length' => strlen($emailMessage),
            'has_attachment' => !empty($attachment),
            'message_type' => $messageType
        ]);

        Mail::to($user->email)->send(new DoctorMessageMail($doctor, $user, $emailMessage, $attachment, $messageType));

        Log::info('Doctor message email sent successfully', [
            'doctor_id' => $doctor->id,
            'user_id' => $user->id,
            'has_attachment' => !empty($attachment)
        ]);

        return true;
    } catch (\Exception $e) {
        Log::error('Failed to send doctor message email: ' . $e->getMessage(), [
            'doctor_id' => $doctor->id ?? 'null',
            'user_id' => $user->id ?? 'null',
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        return false;
    }
}

/**
 * Send a message from user to doctor
 *
 * @param \App\Models\User $user The user sending the message
 * @param \App\Models\Doctor $doctor The doctor receiving the message
 * @param string $message The message content
 * @return bool Whether the email was sent successfully
 */
public function sendUserMessageToDoctor($user, $doctor, $message, $attachment = null, $messageType = 'text')
{
    try {
        // Validate inputs - message can be empty if there's an attachment
        if (!$user || !$doctor || (empty($message) && empty($attachment))) {
            Log::error('Invalid parameters for sendUserMessageToDoctor', [
                'user_exists' => !is_null($user),
                'doctor_exists' => !is_null($doctor),
                'message_exists' => !is_null($message),
                'attachment_exists' => !is_null($attachment)
            ]);
            return false;
        }

        // Check if doctor has valid email
        if (!$doctor->email || !filter_var($doctor->email, FILTER_VALIDATE_EMAIL)) {
            Log::error('Invalid doctor email for user message', [
                'doctor_id' => $doctor->id,
                'email' => $doctor->email
            ]);
            return false;
        }

        // Prepare message content for email - clean HTML tags
        $emailMessage = $this->cleanHtmlForEmail($message);
        if (empty($emailMessage) && $attachment) {
            $emailMessage = "{$user->name} sent you a " . ucfirst($messageType);
        }

        Log::info('Sending user message email to doctor', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'doctor_id' => $doctor->id,
            'doctor_email' => $doctor->email,
            'message_length' => strlen($emailMessage),
            'has_attachment' => !empty($attachment),
            'message_type' => $messageType
        ]);

        Mail::to($doctor->email)->send(new UserMessageMail($user, $doctor, $emailMessage, $attachment, $messageType));

        Log::info('User message email sent to doctor successfully', [
            'user_id' => $user->id,
            'doctor_id' => $doctor->id,
            'has_attachment' => !empty($attachment)
        ]);

        return true;
    } catch (\Exception $e) {
        Log::error('Failed to send user message email to doctor: ' . $e->getMessage(), [
            'user_id' => $user->id ?? 'null',
            'doctor_id' => $doctor->id ?? 'null',
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ]);
        return false;
    }
}
// App\Repositories\EmailRepository.php
public function sendAdminMessageToUser($admin, $user, $message)
{
    // Implement the email sending logic for admin messages
    try {
        \Mail::send('emails.admin_message_to_user', [
            'admin' => $admin,
            'user' => $user,
            'messageContent' => $message,
        ], function ($mail) use ($user, $admin) {
            $mail->to($user->email)
                 ->subject('New Message from Administrator')
                 ->from(config('mail.from.address'), $admin->name ?? 'Administrator');
        });

        return true;
    } catch (\Exception $e) {
        Log::error('Failed to send admin message email: ' . $e->getMessage());
        return false;
    }
}
}
