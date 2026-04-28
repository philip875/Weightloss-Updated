<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\OrderReminder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReminderEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $reminder;
    public $percentage;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order, OrderReminder $reminder, $percentage)
    {
        $this->order = $order;
        $this->reminder = $reminder;
        $this->percentage = $percentage;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->getSubjectByPercentage();

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.customer.remainder',
             with: [
                'order' => $this->order,
                'reminder' => $this->reminder,
                'percentage' => $this->percentage,
                'reminderType' => $this->getReminderType(),
                'urgencyLevel' => $this->getUrgencyLevel(),
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }

    /**
     * Get subject based on percentage
     */
    private function getSubjectByPercentage()
    {
        switch ($this->percentage) {
            case 25:
                return 'Order Reminder - 25% Time Elapsed | ' . config('app.name');
            case 50:
                return 'Order Reminder - 50% Time Elapsed | ' . config('app.name');
            case 75:
                return 'URGENT: Order Reminder - 75% Time Elapsed | ' . config('app.name');
            case 100:
                return 'FINAL REMINDER: Time Completed | ' . config('app.name');
            default:
                return 'Order Reminder | ' . config('app.name');
        }
    }

    /**
     * Get reminder type for email content
     */
    private function getReminderType()
    {
        switch ($this->percentage) {
            case 25:
                return 'First Reminder';
            case 50:
                return 'Second Reminder';
            case 75:
                return 'Urgent Reminder';
            case 100:
                return 'Final Reminder';
            default:
                return 'Reminder';
        }
    }

    /**
     * Get urgency level
     */
    private function getUrgencyLevel()
    {
        if ($this->percentage >= 75) {
            return 'high';
        } elseif ($this->percentage >= 50) {
            return 'medium';
        } else {
            return 'low';
        }
    }
}
