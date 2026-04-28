<?php
namespace App\Repositories\Interfaces;

use App\Models\Order;
use App\Models\User;
interface EmailRepositoryInterface
{
    /**
     * Send an email notification about order creation
     */
    public function sendOrderCreatedNotification(Order $order);

    /**
     * Send an email notification about order status updates
     */
    public function sendOrderStatusUpdatedNotification(Order $order, $previousStatus, $comment = null);

    /**
     * Send an email notification when an order is shipped
     */
    public function sendOrderShippedNotification(Order $order, $trackingNumber = null, $carrier = null);

    /**
     * Send an email notification when an order is delivered
     */
    public function sendOrderDeliveredNotification(Order $order, $notes = null);

    /**
     * Send a payment confirmation email
     */
    public function sendPaymentConfirmationNotification(Order $order, array $paymentDetails = []);

    /**
     * Send a welcome email for weight loss program
     */
    public function sendWeightLossWelcomeEmail(User $user, array $programDetails = []);

    /**
     * Send a progress update email for weight loss program
     */
    public function sendWeightLossProgressEmail(User $user, array $progressData);

    /**
     * Send a goal achievement email for weight loss program
     */
    public function sendWeightLossGoalAchievedEmail(User $user, array $achievementData);
    public function sendDoctorMessageToUser($doctor, $user, $message, $attachment = null, $messageType = 'text');
    public function sendUserMessageToDoctor($user, $doctor, $message, $attachment = null, $messageType = 'text');
// App\Repositories\Interfaces\EmailRepositoryInterface.php
public function sendAdminMessageToUser($admin, $user, $message);
}
