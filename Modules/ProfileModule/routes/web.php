<?php

use Illuminate\Support\Facades\Route;
use Modules\ProfileModule\Controllers\ProfileController;

Route::get('/profile', [ProfileController::class, 'index'])->name('modules.profile.index');
Route::patch('/profile', [ProfileController::class, 'update'])->name('modules.profile.update');
Route::post('/profile/skills', [ProfileController::class, 'storeSkill'])->name('modules.skills.store');
Route::patch('/profile/skills/{skill}', [ProfileController::class, 'updateSkill'])->name('modules.skills.update');
Route::delete('/profile/skills/{skill}', [ProfileController::class, 'destroySkill'])->name('modules.skills.destroy');
