<?php
namespace App\Jobs;

use App\Models\User;
use App\Models\Doctor;
use App\Repositories\EmailRepository;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendDoctorMessageEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $doctor;
    public $user;
    public $messageText;

    public function __construct($doctor, $user, $messageText)
    {
        $this->doctor = $doctor;
        $this->user = $user;
        $this->messageText = $messageText;
    }

    public function handle(EmailRepository $emailRepository)
    {
        $emailRepository->sendDoctorMessageToUser(
            $this->doctor,
            $this->user,
            $this->messageText
        );
    }
}