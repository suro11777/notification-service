<?php

namespace App\Services;

use App\Contracts\NotificationProviderInterface;
use App\Models\Notification;
use Illuminate\Support\Str;

class SmsNotificationService implements NotificationProviderInterface
{
    public function send(Notification $notification): string
    {
        return 'sms_'.Str::uuid();
    }
}
