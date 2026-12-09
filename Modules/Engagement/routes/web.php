<?php

use Illuminate\Support\Facades\Route;
use Modules\Engagement\Http\Controllers\EngagementController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('engagements', EngagementController::class)->names('engagement');
});
