<?php

use Illuminate\Support\Facades\Route;
use Modules\AchievementModule\Controllers\AchievementController;

Route::get('/achievements', [AchievementController::class, 'index'])->name('modules.achievements.index');
Route::post('/achievements', [AchievementController::class, 'store'])->name('modules.achievements.store');
Route::patch('/achievements/{achievement}', [AchievementController::class, 'update'])->name('modules.achievements.update');
Route::delete('/achievements/{achievement}', [AchievementController::class, 'destroy'])->name('modules.achievements.destroy');
