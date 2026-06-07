<?php

use Illuminate\Support\Facades\Route;
use Modules\LinkedInModule\Controllers\LinkedInController;

Route::get('/linkedin-stats', [LinkedInController::class, 'index'])->name('modules.linkedin.index');
Route::post('/experience', [LinkedInController::class, 'storeExperience'])->name('modules.experience.store');
Route::patch('/experience/{experience}', [LinkedInController::class, 'updateExperience'])->name('modules.experience.update');
Route::delete('/experience/{experience}', [LinkedInController::class, 'destroyExperience'])->name('modules.experience.destroy');
Route::post('/social-links', [LinkedInController::class, 'storeSocial'])->name('modules.social.store');
Route::patch('/social-links/{social}', [LinkedInController::class, 'updateSocial'])->name('modules.social.update');
Route::delete('/social-links/{social}', [LinkedInController::class, 'destroySocial'])->name('modules.social.destroy');
