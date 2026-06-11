<?php

namespace App\Services;

use App\Enums\NotificationPriorityEnum;
use App\Enums\NotificationStatusEnum;
use App\Jobs\SendNotificationJob;
use App\Models\Notification;
use App\Models\NotificationRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class NotificationService
{
    /**
     * @throws Throwable
     */
    public function send(array $attributes, string $idempotencyKey)
    {
        DB::transaction(function () use ($attributes, $idempotencyKey) {
            $request = NotificationRequest::query()
                ->firstOrCreate(
                    [
                        'idempotency_key' => $idempotencyKey,
                    ],
                    [
                        'payload_hash' => sha1(json_encode($attributes)),
                        'status' => 'processed',
                    ]
                );

            if (! $request->wasRecentlyCreated) {
                return;
            }

            foreach ($attributes['subscriber_ids'] as $subscriberId) {
                $notification = Notification::query()
                    ->create([
                        'uuid' => Str::uuid(),
                        'subscriber_id' => $subscriberId,
                        'notification_request_id' => $request->getKey(),
                        'channel' => $attributes['channel'],
                        'priority' => $attributes['priority'],
                        'message' => $attributes['message'],
                        'status' => NotificationStatusEnum::QUEUED,
                    ]);

                SendNotificationJob::dispatch($notification->getKey())
                    ->onQueue(
                        $attributes['priority'] === NotificationPriorityEnum::HIGH->value
                            ? 'notifications_high'
                            : 'notifications_normal'
                    )
                    ->afterCommit();
            }
        });
    }
}
