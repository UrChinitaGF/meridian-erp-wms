<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

// Generic WMS event notification (database channel). Carries the prototype's
// notification categories: Order / Payment / Stock / Reconciliation.
class WmsEventNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $category,
        public string $message,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'category' => $this->category,
            'message' => $this->message,
        ];
    }
}
