<?php

namespace App\Mail;

use App\Models\PrescriptionReorderReminder;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReorderDueSoonMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PrescriptionReorderReminder $reminder) {}

    public function envelope(): Envelope
    {
        $days = $this->reminder->daysUntilRunout();
        $subject = $days <= 0
            ? 'Your ' . $this->reminder->medication_name . ' has run out'
            : 'Your ' . $this->reminder->medication_name . " runs out in {$days} day" . ($days === 1 ? '' : 's');

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.reorder-due-soon',
            with: [
                'reminder' => $this->reminder,
                'daysUntilRunout' => $this->reminder->daysUntilRunout(),
                'reorderUrl' => route('customer.consultation.reorder', $this->reminder->order_id),
                'dismissUrl' => route('customer.reminders.dismiss', $this->reminder->id),
            ],
        );
    }
}
