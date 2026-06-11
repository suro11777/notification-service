<?php

use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\SubscriberNotificationController;

Route::post('/notifications', NotificationController::class)->middleware('throttle:notifications');
Route::get('/subscribers/{subscriber}/notifications', SubscriberNotificationController::class);
