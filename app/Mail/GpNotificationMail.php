<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;

class GpNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address(
                config('mail.gp_notifications.address', config('mail.from.address')),
                config('mail.gp_notifications.name', 'My Weightloss Centre - Prescriber Team')
            ),
            replyTo: [
                new Address(
                    config('mail.gp_notifications.reply_to', config('mail.from.address')),
                    'Prescriber Support'
                ),
            ],
            subject: 'Patient Treatment Notification - ' . $this->order->customer->name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.gp-notification',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
