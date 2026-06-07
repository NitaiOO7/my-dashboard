<?php

use Illuminate\Support\Facades\Route;
use Modules\AnalyticsModule\Controllers\AnalyticsController;

Route::get('/analytics', [AnalyticsController::class, 'index'])->name('modules.analytics.index');
