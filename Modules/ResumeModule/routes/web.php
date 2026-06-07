<?php

use Illuminate\Support\Facades\Route;
use Modules\ResumeModule\Controllers\ResumeController;

Route::get('/resume', [ResumeController::class, 'index'])->name('modules.resume.index');
Route::post('/education', [ResumeController::class, 'storeEducation'])->name('modules.education.store');
Route::patch('/education/{education}', [ResumeController::class, 'updateEducation'])->name('modules.education.update');
Route::delete('/education/{education}', [ResumeController::class, 'destroyEducation'])->name('modules.education.destroy');
