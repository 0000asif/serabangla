<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserNotification implements ShouldBroadcast
{
  use Dispatchable, InteractsWithSockets, SerializesModels;

  public $user;
  public $message;
  public $order_id;
  public $type;

  public function __construct(User $user, $message, $order_id = null, $type = 'order_confirmation')
  {
    $this->user = $user;
    $this->message = $message;
    $this->order_id = $order_id;
    $this->type = $type;
  }

  public function broadcastOn()
  {
    // Private channel for specific user
    return new PrivateChannel('user.' . $this->user->id);
  }

  public function broadcastAs()
  {
    return 'user.notification';
  }

  public function broadcastWith()
  {
    return [
      'message' => $this->message,
      'order_id' => $this->order_id,
      'type' => $this->type,
      'time' => now()->format('H:i:s'),
    ];
  }
}