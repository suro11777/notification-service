<?php

namespace App\Enums;

/**
 * Каналы уведомлений
 */
enum NotificationStatusEnum: string
{
    /** В очереди */
    case QUEUED = 'queued';
    /** Отправлено */
    case SENT = 'sent';
    /** Доставлено */
    case DELIVERED = 'delivered';
    /** Неуспешный */
    case FAILED = 'failed';
}
