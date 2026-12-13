<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BirthdayPageController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Birthday Surprise Experience Routes
|--------------------------------------------------------------------------
*/
Route::name('birthday.')->group(function (): void {
    Route::get('/', [BirthdayPageController::class, 'home'])->name('home');
    Route::get('/birthday', [BirthdayPageController::class, 'wishes'])->name('wishes');
    Route::get('/our-memories', [BirthdayPageController::class, 'memories'])->name('memories');
    Route::get('/love-story', [BirthdayPageController::class, 'loveStory'])->name('love-story');
    Route::get('/special-surprise', [BirthdayPageController::class, 'specialSurprise'])->name('special-surprise');
    Route::get('/forever', [BirthdayPageController::class, 'forever'])->name('forever');
    Route::post('/forever', [BirthdayPageController::class, 'respondForever'])->name('forever.respond');
    Route::get('/date-planner', [BirthdayPageController::class, 'datePlanner'])->name('date-planner');
    Route::post('/date-planner', [BirthdayPageController::class, 'storeDateInvitation'])->name('date-planner.store');
    Route::get('/final-surprise', [BirthdayPageController::class, 'finalSurprise'])->name('final-surprise');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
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

/*
|--------------------------------------------------------------------------
| Authenticated Admin & Dashboard Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/reset-password', [AuthController::class, 'password'])->name('password.edit');
    Route::patch('/reset-password', [AuthController::class, 'updatePassword'])->name('password.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/gallery', [GalleryController::class, 'index'])->name('gallery');
        Route::post('/gallery', [GalleryController::class, 'storeImage'])->name('gallery.store');
        Route::patch('/gallery/{galleryImage}', [GalleryController::class, 'updateImage'])->name('gallery.update');
        Route::delete('/gallery/{galleryImage}', [GalleryController::class, 'destroyImage'])->name('gallery.destroy');

        Route::post('/memories', [GalleryController::class, 'storeMemory'])->name('memories.store');
        Route::patch('/memories/{memory}', [GalleryController::class, 'updateMemory'])->name('memories.update');
        Route::delete('/memories/{memory}', [GalleryController::class, 'destroyMemory'])->name('memories.destroy');

        Route::get('/messages', [MessageController::class, 'index'])->name('messages');
        Route::post('/messages', [MessageController::class, 'storeMessage'])->name('messages.store');
        Route::patch('/messages/{birthdayMessage}', [MessageController::class, 'updateMessage'])->name('messages.update');
        Route::delete('/messages/{birthdayMessage}', [MessageController::class, 'destroyMessage'])->name('messages.destroy');

        Route::post('/milestones', [MessageController::class, 'storeMilestone'])->name('milestones.store');
        Route::patch('/milestones/{milestone}', [MessageController::class, 'updateMilestone'])->name('milestones.update');
        Route::delete('/milestones/{milestone}', [MessageController::class, 'destroyMilestone'])->name('milestones.destroy');

        Route::patch('/date-invitations/{dateInvitation}', [MessageController::class, 'updateInvitation'])->name('date-invitations.update');
        Route::delete('/date-invitations/{dateInvitation}', [MessageController::class, 'destroyInvitation'])->name('date-invitations.destroy');

        Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
        Route::patch('/settings', [SettingsController::class, 'update'])->name('settings.update');
    });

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
