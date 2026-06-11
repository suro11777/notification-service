<?php

namespace App\Services;

use App\Contracts\NotificationProviderInterface;
use App\Enums\NotificationChannelEnum;

class NotificationProviderService
{
    public function make(NotificationChannelEnum $channel): NotificationProviderInterface
    {
        return match ($channel) {
            NotificationChannelEnum::SMS => app(SmsNotificationService::class),
            NotificationChannelEnum::EMAIL => app(EmailNotificationService::class),
        };
    }
}
