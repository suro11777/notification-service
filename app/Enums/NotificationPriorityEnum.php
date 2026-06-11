<?php

namespace App\Enums;

/**
 * Каналы уведомлений
 */
enum NotificationPriorityEnum: string
{
    /** Высокий */
    case HIGH = 'high';
    /** Стандартный */
    case NORMAL = 'normal';
}
