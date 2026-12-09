<?php

use Illuminate\Support\Facades\Route;
use Modules\Engagement\Http\Controllers\EngagementController;

Route::middleware(['auth:sanctum'])->prefix('v1')->group(function () {
    Route::apiResource('engagements', EngagementController::class)->names('engagement');
});
