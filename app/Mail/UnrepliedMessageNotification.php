<?php
namespace App\Mail;

use App\Models\Message;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UnrepliedMessageNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $chatMessage;  // Changed from $message
    public $user;
    public $interval;

    public function __construct(Message $message, User $user, $interval)
    {
        $this->chatMessage = $message;  // Changed from $message
        $this->user = $user;
        $this->interval = $interval;
    }

    public function build()
    {
        $intervalText = $this->getIntervalText($this->interval);

        return $this->subject("You have an unread message - Please login to respond")
                    ->view('emails.chats.unreplied-message')
                    ->with([
                        'chatMessage' => $this->chatMessage,  // Changed to chatMessage
                        'user' => $this->user,
                        'intervalText' => $intervalText,
                        'loginUrl' => url('/login')
                    ]);
    }

    private function getIntervalText($interval)
    {
        $intervals = [
            '1m' => '1 minute',
            '4h' => '4 hours',
            '8h' => '8 hours',
            '24h' => '24 hours'
        ];

        return $intervals[$interval] ?? $interval;
    }
}
