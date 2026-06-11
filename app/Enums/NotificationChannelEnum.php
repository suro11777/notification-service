<?php

namespace App\Enums;

/**
 * Каналы уведомлений
 */
enum NotificationChannelEnum: string
{
    /** Sms */
    case SMS = 'sms';
    /** Email */
    case EMAIL = 'email';
}
