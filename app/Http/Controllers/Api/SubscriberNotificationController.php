<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\Subscriber;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use OpenApi\Attributes as OA;

#[OA\Get(
    path: '/subscribers/{subscriber}/notifications',
    operationId: 'GetSubscriberNotifications',
    summary: 'История уведомлений подписчика',
    tags: ['Notifications'],
    parameters: [
        new OA\Parameter(
            name: 'subscriber',
            description: 'ID подписчика',
            in: 'path',
            required: true,
            schema: new OA\Schema(type: 'integer')
        ),
    ],
    responses: [
        new OA\Response(
            response: 200,
            description: 'List of notifications',
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: 'data',
                        type: 'array',
                        items: new OA\Items(
                            ref: '#/components/schemas/Notification'
                        )
                    ),
                ]
            )
        ),
    ]
)]
class SubscriberNotificationController extends Controller
{
    public function __invoke(Subscriber $subscriber): AnonymousResourceCollection
    {
        return NotificationResource::collection($subscriber
            ->notifications()
            ->latest()
            ->paginate()
        );
    }
}
