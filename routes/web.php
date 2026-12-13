<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\DashboardController;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'storeLogin'])->name('login.store');
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'storeRegister'])->name('register.store');
    Route::get('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'resetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'storeResetPassword'])->name('password.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/reset-password', [AuthController::class, 'password'])->name('password.edit');
    Route::patch('/reset-password', [AuthController::class, 'updatePassword'])->name('password.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('assistant')->name('assistant.')->group(function (): void {
        Route::get('/', [AiAssistantController::class, 'index'])->name('index');
        Route::post('/new', [AiAssistantController::class, 'new'])->name('new');
        Route::get('/conversations/{conversation}', [AiAssistantController::class, 'show'])->name('show');
        Route::post('/message', [AiAssistantController::class, 'message'])->name('message');
    });

    foreach (glob(base_path('Modules/*/routes/web.php')) as $moduleRoutes) {
        require $moduleRoutes;
    }
});
