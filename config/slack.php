<?php

return [
  'webhook_url' => env('SLACK_WEBHOOK_URL'),
  'channel' => env('SLACK_CHANNEL', '#orders'),
  'enabled' => env('SLACK_ENABLED', true),
  'notifications' => [
    'order_created' => true,
    'order_status_changed' => true,
    'high_value_threshold' => 5000, // BDT
  ],
];