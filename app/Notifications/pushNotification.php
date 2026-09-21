<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class pushNotification extends Notification
{
    use Queueable;

    protected array $data;

    /**
     * @param array $data
     */
    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    /**
     * هیچ کانالی استفاده نمی‌کنیم (فعلاً)
     */
    public function via($notifiable): array
    {
        return [];
    }

    /**
     * اگر جایی نیاز به toArray شد
     */
    public function toArray($notifiable): array
    {
        return $this->data;
    }
}
