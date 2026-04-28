<?php
namespace App\Repositories;
use App\Models\Chat;
use App\Events\MessageSent;
use App\Repositories\Interfaces\ChatRepositoryInterface;
use Illuminate\Support\Facades\Storage;
namespace App\Repositories\Chat;
use App\Models\Chat;
class ChatRepository implements ChatRepositoryInterface
{
    public function sendMessage(array $data)
    {
        return Chat::create($data);
    }

    public function getChatHistory($sender, $receiver)
    {
        return Chat::where(function ($q) use ($sender, $receiver) {
            $q->where('sender_id', $sender->id)
              ->where('sender_type', get_class($sender))
              ->where('receiver_id', $receiver->id)
              ->where('receiver_type', get_class($receiver));
        })->orWhere(function ($q) use ($sender, $receiver) {
            $q->where('sender_id', $receiver->id)
              ->where('sender_type', get_class($receiver))
              ->where('receiver_id', $sender->id)
              ->where('receiver_type', get_class($sender));
        })->orderBy('created_at')->get();
    }
}

