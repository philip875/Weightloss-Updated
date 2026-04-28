<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AmendmentChargeDueMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order,
        public float $amountDifference,
        public bool $isReminder = false,
    ) {}

    public function envelope(): Envelope
    {
        $prefix = $this->isReminder ? 'Reminder: ' : '';
        return new Envelope(
            subject: $prefix . 'Action needed — £' . number_format($this->amountDifference, 2) . ' payment for your amended prescription',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.amendment-charge-due',
            with: [
                'order' => $this->order,
                'amountDifference' => $this->amountDifference,
                'isReminder' => $this->isReminder,
                'payUrl' => url('/customer/prescribe/orders/' . $this->order->id),
            ],
        );
    }
}
