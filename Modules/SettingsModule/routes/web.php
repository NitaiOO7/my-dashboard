<?php

use Illuminate\Support\Facades\Route;
use Modules\SettingsModule\Controllers\SettingsController;

Route::get('/settings', [SettingsController::class, 'index'])->name('modules.settings.index');
