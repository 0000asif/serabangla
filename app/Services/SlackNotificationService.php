<?php

namespace App\Services;

use App\Models\Order;
use App\Notifications\OrderCreatedSlackNotification;
use Illuminate\Support\Facades\Log;

class SlackNotificationService
{
  /**
   * Send order notification to Slack
   */
  public function sendOrderNotification(Order $order)
  {
    try {
      $order->notify(new OrderCreatedSlackNotification($order));
      Log::info('Slack notification sent successfully for order: ' . $order->order_id);
      return true;
    } catch (\Exception $e) {
      Log::error('Failed to send Slack notification: ' . $e->getMessage());
      return false;
    }
  }

  /**
   * Send custom message to Slack
   */
  public function sendCustomMessage($message, $fields = [])
  {
    try {
      $notification = new class ($message, $fields) extends \Illuminate\Notifications\Notification {
        protected $message;
        protected $fields;

        public function __construct($message, $fields)
        {
          $this->message = $message;
          $this->fields = $fields;
        }

        public function via($notifiable)
        {
          return ['slack'];
        }

        public function toSlack($notifiable)
        {
          $slackMessage = (new \Illuminate\Notifications\Messages\SlackMessage)
            ->content($this->message);

          if (!empty($this->fields)) {
            $slackMessage->attachment(function ($attachment) {
              $attachment->fields($this->fields);
            });
          }

          return $slackMessage;
        }
      };

      // Use a dummy notifiable
      $notifiable = new class {
        public function routeNotificationForSlack()
        {
          return config('services.slack.webhook_url');
        }
      };

      $notifiable->notify($notification);
      return true;
    } catch (\Exception $e) {
      Log::error('Failed to send custom Slack message: ' . $e->getMessage());
      return false;
    }
  }
}