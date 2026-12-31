<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', HomeController::class)->name('home');
Route::get('/layanan-kb', [ServiceController::class, 'index'])->name('services.index');
Route::get('/layanan-kb/{service:slug}', [ServiceController::class, 'show'])->name('services.show');
Route::get('/pendaftaran', RegistrationController::class)->name('registration');
Route::get('/informasi', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/informasi/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/kontak', ContactController::class)->name('contact');

// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::resource('articles', AdminArticleController::class)->except(['show']);
        Route::resource('services', AdminServiceController::class)->except(['show']);
        Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    });
});
