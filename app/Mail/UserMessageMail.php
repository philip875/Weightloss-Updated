<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $doctor;
    public $messageContent;
    public $attachment;
    public $messageType;

    /**
     * Create a new message instance.
     */
    public function __construct($user, $doctor, $messageContent, $attachment = null, $messageType = 'text')
    {
        $this->user = $user;
        $this->doctor = $doctor;
        $this->messageContent = $messageContent;
        $this->attachment = $attachment;
        $this->messageType = $messageType;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = "New Message from {$this->user->name}";
        
        // Update subject if there's an attachment
        if ($this->attachment) {
            $subject = "New " . ucfirst($this->messageType) . " from {$this->user->name}";
        }
        
        return $this->subject($subject)
                    ->view('emails.chats.user-message-to-doctor');
    }
}
