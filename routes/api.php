<?php

use Illuminate\Support\Facades\Route;
use ItmoSoft\Health\Http\Controllers\HealthController;

$middleware = config('health.endpoint.middleware', ['api']);

Route::middleware($middleware)->group(function () {
    Route::get(config('health.endpoint.path', 'health'), HealthController::class)
        ->name('health.status');

    Route::get(config('health.endpoint.liveness_path', 'health/live'), [HealthController::class, 'live'])
        ->name('health.live');

    Route::get(config('health.endpoint.readiness_path', 'health/ready'), [HealthController::class, 'ready'])
        ->name('health.ready');
});
