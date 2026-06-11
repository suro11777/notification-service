<?php

namespace App\Jobs;

use App\Enums\NotificationStatusEnum;
use App\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class MockDeliveryReportJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(public readonly int $notificationId) {}

    public function handle(): void
    {
        $notification = Notification::query()->find($this->notificationId);

        if (! $notification) {
            return;
        }

        if ($notification->status !== NotificationStatusEnum::SENT) {
            return;
        }

        $notification->update([
            'status' => NotificationStatusEnum::DELIVERED,
            'delivered_at' => now(),
        ]);
    }
}
