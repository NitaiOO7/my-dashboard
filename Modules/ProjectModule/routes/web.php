<?php

use Illuminate\Support\Facades\Route;
use Modules\ProjectModule\Controllers\ProjectController;

Route::get('/projects', [ProjectController::class, 'index'])->name('modules.projects.index');
Route::post('/projects', [ProjectController::class, 'store'])->name('modules.projects.store');
Route::patch('/projects/{project}', [ProjectController::class, 'update'])->name('modules.projects.update');
Route::delete('/projects/{project}', [ProjectController::class, 'destroy'])->name('modules.projects.destroy');
