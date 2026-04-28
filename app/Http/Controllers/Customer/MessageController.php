<?php
namespace App\Http\Controllers\Customer;
namespace App\Http\Controllers;
use App\Events\NewMessage;
use App\Models\Chat;
use App\Models\Message;
use Illuminate\Http\Request;
class MessageController extends Controller
{
    public function index(Chat $chat)
    {
        $this->authorize('view', $chat);
        
        return response()->json($chat->messages()->with('sender')->latest()->paginate(20));
    }

    public function store(Request $request, Chat $chat)
    {
        $this->authorize('view', $chat);
        
        $request->validate(['message' => 'required|string']);

        if (auth()->guard('doctor')->check()) {
            $message = $chat->messages()->create([
                'sender_id' => auth()->guard('doctor')->id(),
                'sender_type' => Doctor::class,
                'message' => $request->message,
            ]);
        } else {
            $message = $chat->messages()->create([
                'sender_id' => auth()->id(),
                'sender_type' => User::class,
                'message' => $request->message,
            ]);
        }

        broadcast(new NewMessage($message))->toOthers();

        return response()->json($message->load('sender'));
    }
}