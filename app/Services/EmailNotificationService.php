<?php

namespace App\Services;

use App\Contracts\NotificationProviderInterface;
use App\Models\Notification;
use Illuminate\Support\Str;

class EmailNotificationService implements NotificationProviderInterface
{
    public function send(Notification $notification): string
    {
        return 'email_'.Str::uuid();
    }
}
