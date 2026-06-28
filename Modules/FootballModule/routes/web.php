<?php

use Illuminate\Support\Facades\Route;
use Modules\FootballModule\Controllers\FootballController;

Route::get('/live-football', [FootballController::class, 'index'])->name('modules.football.index');
