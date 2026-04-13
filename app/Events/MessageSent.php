<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;   // ← Changed
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow   // ← Changed to Now
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public Message $message;

    public function __construct(Message $message)
    {
        $this->message = $message;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('chat.' . $this->message->receiver_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        return [
            'id'          => $this->message->id,
            'sender_id'   => $this->message->sender_id,
            'receiver_id' => $this->message->receiver_id,
            'body'        => $this->message->body,
            'product_id'  => $this->message->product_id,
            'product'     => $this->message->product ? [
                'id'    => $this->message->product->id,
                'title' => $this->message->product->title,
                'price' => $this->message->product->price,
                'image' => $this->message->product->image,
            ] : null,
            'sender' => [
                'id'   => $this->message->sender->id,
                'name' => $this->message->sender->name,
            ],
            'created_at'  => $this->message->created_at->toISOString(),
            'is_read'     => false,
        ];
    }
}   