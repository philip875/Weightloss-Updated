<?php

namespace App\Mail;

use App\Models\InfoRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Sent to the customer when a prescriber raises an InfoRequest against
 * their order. The prescriber's question is shown in the email body and
 * the customer is directed to reply via the portal chat.
 */
class InfoRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public InfoRequest $infoRequest;

    public function __construct(InfoRequest $infoRequest)
    {
        $this->infoRequest = $infoRequest;
    }

    public function build()
    {
        $this->infoRequest->loadMissing(['order', 'doctor']);
        $portalUrl = url('/chat');

        return $this->subject('Your prescriber needs more information about your order')
            ->view('emails.info-request', [
                'question' => $this->infoRequest->question,
                'doctor'   => $this->infoRequest->doctor,
                'order'    => $this->infoRequest->order,
                'portalUrl' => $portalUrl,
            ]);
    }
}
