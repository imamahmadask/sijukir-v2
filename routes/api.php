<?php

use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::post('/receive-notification', [NotificationController::class, 'receive'])->middleware(['throttle:api', 'decrypt.json']);
