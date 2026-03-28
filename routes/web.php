<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FilesController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\FavoritesController;
use App\Http\Controllers\SharedController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\Admin\AdminController;

/* ── Guest routes ─────────────────────────────────────────── */
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', fn() => view('auth.register'))->name('register');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

/* ── Authenticated routes ─────────────────────────────────── */
Route::middleware('auth')->group(function () {

    Route::get('/',              [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/files',         [FilesController::class, 'index'])->name('files.index');
    Route::get('/files/{id}',    [FilesController::class, 'index'])->name('files.show');
    Route::get('/upload',        [UploadController::class, 'index'])->name('upload.index');
    Route::get('/search',        [SearchController::class, 'index'])->name('search.index');
    Route::get('/favorites',     [FavoritesController::class, 'index'])->name('favorites.index');
    Route::get('/shared',        [SharedController::class, 'index'])->name('shared.index');
    Route::get('/trash',         [TrashController::class, 'index'])->name('trash.index');
    Route::get('/profile',       [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/settings',      [SettingsController::class, 'index'])->name('settings.index');
    Route::get('/notifications', [NotificationsController::class, 'index'])->name('notifications.index');
    Route::get('/help',          fn() => view('help.index'))->name('help.index');
    Route::get('/unauthorized',  fn() => view('errors.403'))->name('unauthorized');

    /* Admin */
    Route::middleware('can:admin')->group(function () {
        Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    });
});

/* ── Stubs for routes referenced in views (no 500s) ──────── */
Route::post('/folders',   fn() => back())->name('folders.store')->middleware('auth');
Route::post('/upload',    fn() => back())->name('upload.store')->middleware('auth');
Route::get('/maintenance',fn() => view('maintenance'))->name('maintenance');
Route::get('/share/{token}', fn($token) => view('share.show', ['token' => $token, 'file' => null]))->name('share.show');
