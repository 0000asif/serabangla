<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AdminNotification implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;
    public $type;
    public $data;
    public $icon;

    public function __construct($message, $type = 'info', $data = [], $icon = null)
    {
        $this->message = $message;
        $this->type = $type; // success, error, warning, info
        $this->data = $data;
        $this->icon = $icon ?? $this->getIconForType($type);
    }

    public function broadcastOn()
    {
        return new Channel('admin-notifications');
    }

    public function broadcastAs()
    {
        return 'admin.notification';
    }

    public function broadcastWith()
    {
        return [
            'message' => $this->message,
            'type' => $this->type,
            'data' => $this->data,
            'icon' => $this->icon,
            'timestamp' => now()->toDateTimeString(),
        ];
    }

    private function getIconForType($type)
    {
        return [
            'success' => '✅',
            'error' => '❌',
            'warning' => '⚠️',
            'info' => 'ℹ️',
        ][$type] ?? '📢';
    }
}