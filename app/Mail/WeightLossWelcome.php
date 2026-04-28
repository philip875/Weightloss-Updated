<?php
namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WeightLossWelcome extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $programDetails;

    /**
     * Create a new message instance.
     *
     * @param User $user
     * @param array $programDetails
     * @return void
     */
    public function __construct(User $user, array $programDetails = [])
    {
        $this->user = $user;
        $this->programDetails = $programDetails;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Welcome to Your Weight Loss Journey')
                   ->view('emails.weightloss.welcome');
    }
}