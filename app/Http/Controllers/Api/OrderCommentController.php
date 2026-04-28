<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderComment;
class OrderCommentController extends Controller
{
public function store(Request $request, Order $order)
{
     $request->validate([
        'comment' => 'required|string|max:1000',
    ]);

    $guard = null;
    if (auth('doctor')->check()) {
        $guard = auth('doctor');
    } elseif (auth('dispensary')->check()) {
        $guard = auth('dispensary');
    } elseif (auth('super_admin')->check()) {
        $guard = auth('super_admin');
    } else {
        return response()->json(['success' => false, 'message' => 'Unauthenticated'], 401);
    }
    $comment = new OrderComment([
        'comment' => $request->comment,
    ]);
    $comment->commenter()->associate($guard->user());
    $comment->order()->associate($order);
    $comment->save();
    // Render partial
    $html = view('layouts.partials.order-comment-item', ['note' => $comment])->render();
    return response()->json([
        'success' => true,
        'comment_html' => $html
    ]);
}

}
