<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\SlackNotificationService;
use Illuminate\Console\Command;

class TestSlackNotification extends Command
{
    protected $signature = 'slack:test {order_id?}';
    protected $description = 'Test Slack notification for an order';

    public function handle(SlackNotificationService $slackService)
    {
        $orderId = $this->argument('order_id');

        if ($orderId) {
            $order = Order::where('order_id', $orderId)->first();
        } else {
            $order = Order::latest()->first();
        }

        if (!$order) {
            $this->error('No order found!');
            return 1;
        }

        $this->info('Sending Slack notification for order: ' . $order->order_id);

        if ($slackService->sendOrderNotification($order)) {
            $this->info('✅ Slack notification sent successfully!');
            return 0;
        } else {
            $this->error('❌ Failed to send Slack notification.');
            return 1;
        }
    }
}