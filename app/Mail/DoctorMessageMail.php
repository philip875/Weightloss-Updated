<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DoctorMessageMail extends Mailable
{
    use Queueable, SerializesModels;
    public $doctor;
    public $user;
    public $messageContent;
    public $attachment;
    public $messageType;

    /**
     * Create a new message instance.
     */
    public function __construct($doctor, $user, $messageContent, $attachment = null, $messageType = 'text')
    {
        $this->doctor = $doctor;
        $this->user = $user;
        $this->messageContent = $messageContent;
        $this->attachment = $attachment;
        $this->messageType = $messageType;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $loginUrl = url('/login');
        $subject = "New Message from Dr. {$this->doctor->name}";
        
        // Update subject if there's an attachment
        if ($this->attachment) {
            $subject = "New " . ucfirst($this->messageType) . " from Dr. {$this->doctor->name}";
        }
        
        return $this->subject($subject)
                    ->view('emails.chats.chat-message', compact('loginUrl'));
    }
}