<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\SlackMessage;
use Illuminate\Notifications\Notification;

class OrderCreatedSlackNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['slack'];
    }

    public function toSlack($notifiable)
    {
        // Get product details (if you have product model relationship)
        $productDetails = $this->getProductDetails();

        return (new SlackMessage)
            ->success()
            ->content("🛒 *New Order Received!*")
            ->attachment(function ($attachment) use ($productDetails) {
                $attachment
                    ->title("Order #{$this->order->order_id}")
                    ->fields([
                        '👤 Customer' => $this->order->customer_name,
                        '📱 Phone' => $this->order->customer_phone,
                        '📍 Address' => $this->order->customer_address,
                        '📦 Product' => $productDetails,
                        '🔢 Quantity' => $this->order->quantity,
                        '💰 Subtotal' => number_format($this->order->subtotal, 2) . ' BDT',
                        '🚚 Delivery Charge' => number_format($this->order->delivery ?? 0, 2) . ' BDT',
                        '💵 Total' => number_format($this->order->total, 2) . ' BDT',
                        '📝 Note' => $this->order->order_note ?? 'No note',
                        '🕐 Time' => now()->format('Y-m-d H:i:s'),
                        '📊 Status' => ucfirst($this->order->status),
                        // '🔄 Order Count' => $this->getCustomerOrderCount(),
                    ])
                    ->markdown(['text']);
            });
    }

    private function getProductDetails()
    {
        // If you have product relationship
        if ($this->order->product_id && class_exists(\App\Models\Product::class)) {
            $product = \App\Models\Product::find($this->order->product_id);
            if ($product) {
                return "{$product->name} (ID: {$this->order->product_id})";
            }
        }

        // Fallback to product field
        return $this->order->product ?? 'Product details not available';
    }

    private function getCustomerOrderCount()
    {
        if ($this->order->customer_id) {
            $customer = Customer::find($this->order->customer_id);
            if ($customer) {
                return $customer->order_count . ' orders';
            }
        }
        return 'New customer';
    }
}