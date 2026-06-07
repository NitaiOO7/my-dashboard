<?php

use Illuminate\Support\Facades\Route;
use Modules\GitHubModule\Controllers\GitHubController;

Route::get('/github-stats', [GitHubController::class, 'index'])->name('modules.github.index');
