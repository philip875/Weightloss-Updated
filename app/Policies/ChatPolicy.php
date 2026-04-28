<?php
namespace App\Policies;
use App\Models\Chat;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ChatPolicy
{
    use HandlesAuthorization;

    public function view($user, Chat $chat)
    {
        if ($user instanceof Doctor) {
            return $chat->doctor_id === $user->id;
        } elseif ($user instanceof User) {
            return $chat->user_id === $user->id;
        }
        
        return false;
    }
}