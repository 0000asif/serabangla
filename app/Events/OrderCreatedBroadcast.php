<?php

namespace App\Events;

use App\Models\Order;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OrderCreatedBroadcast implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;
    public $message;
    public $notification_type;

    public function __construct(Order $order, $type = 'new_order')
    {
        $this->order = $order;
        $this->notification_type = $type;

        // Customize message based on order
        $this->message = "🛒 New Order #{$order->order_id} from {$order->customer_name}";
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn()
    {
        // Send to admin channel
        return new Channel('admin-orders');

        // Or use private channel for specific admin
        // return new PrivateChannel('admin.' . $admin->id);
    }

    /**
     * Customize the broadcast name
     */
    public function broadcastAs()
    {
        return 'order.created';
    }

    /**
     * Get the data to broadcast
     */
    public function broadcastWith()
    {
        return [
            'order_id' => $this->order->order_id,
            'customer_name' => $this->order->customer_name,
            'customer_phone' => $this->order->customer_phone,
            'total' => number_format($this->order->total, 2),
            'status' => $this->order->status,
            'time' => $this->order->created_at->format('H:i:s'),
            'message' => $this->message,
            'type' => $this->notification_type,
            'order_url' => route('admin.order.show', $this->order->id),
            'is_high_value' => $this->order->total > 5000,
        ];
    }
}