<?php

use Illuminate\Support\Facades\Route;
use Modules\CricketModule\Controllers\CricketController;

Route::get('/live-cricket', [CricketController::class, 'index'])->name('modules.cricket.index');
