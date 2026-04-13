<?php
//ini MessageController.php//
namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Events\MessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Get all users you've had conversations with,
     * plus unread count and last message for each.
     */
    public function index()
    {
        $userId = Auth::id();

        // Get IDs of users we've chatted with
        $contactIds = Message::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->get(['sender_id', 'receiver_id'])
            ->flatMap(fn($m) => [$m->sender_id, $m->receiver_id])
            ->unique()
            ->filter(fn($id) => $id !== $userId)
            ->values();

        $contacts = User::whereIn('id', $contactIds)
            ->get()
            ->map(function ($user) use ($userId) {
                // Last message in this conversation
                $last = Message::where(function ($q) use ($userId, $user) {
                        $q->where('sender_id', $userId)->where('receiver_id', $user->id);
                    })->orWhere(function ($q) use ($userId, $user) {
                        $q->where('sender_id', $user->id)->where('receiver_id', $userId);
                    })
                    ->latest()
                    ->first();

                // Unread count
                $unread = Message::where('sender_id', $user->id)
                    ->where('receiver_id', $userId)
                    ->where('is_read', false)
                    ->count();

                return [
                    'id'           => $user->id,
                    'name'         => $user->name,
                    'last_message' => $last?->body,
                    'last_time'    => $last?->created_at?->diffForHumans(),
                    'unread'       => $unread,
                ];
            })
            ->sortByDesc(fn($c) => $c['last_time'])
            ->values();

        return response()->json($contacts);
    }

    /**
     * Get full conversation with a user.
     * Optionally pass ?product_id= to pre-context a product.
     */
    public function conversation(User $user, Request $request)
    {
        $userId = Auth::id();

        $messages = Message::where(function ($q) use ($userId, $user) {
                $q->where('sender_id', $userId)->where('receiver_id', $user->id);
            })->orWhere(function ($q) use ($userId, $user) {
                $q->where('sender_id', $user->id)->where('receiver_id', $userId);
            })
            ->with(['sender:id,name', 'receiver:id,name', 'product:id,title,price,image'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark as read
        Message::where('sender_id', $user->id)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'messages' => $messages,
            'user'     => [
                'id'   => $user->id,
                'name' => $user->name,
            ],
        ]);
    }

    /**
     * Send a message, optionally linked to a product.
     */
    public function send(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'body'        => 'required|string|max:1000',
            'product_id'  => 'nullable|exists:products,id',
        ]);

        $message = Message::create([
            'sender_id'   => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'body'        => $request->body,
            'product_id'  => $request->product_id,
            'is_read'     => false,
        ]);

        $message->load('sender:id,name', 'receiver:id,name', 'product:id,title,price,image');

        // Broadcast via Reverb
        broadcast(new MessageSent($message))->toOthers();

        return response()->json($message);
    }

    /**
     * Get total unread count for the authenticated user.
     */
    public function unreadCount()
    {
        $count = Message::where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }
}