
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\MangaController;
use App\Http\Controllers\ReaderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LibraryController;

use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

use App\Http\Controllers\Admin\DashboardController;

// ==========================================
// Общедоступные маршруты
// ==========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/catalog', [CatalogController::class, 'index'])
    ->name('catalog.index');

Route::get('/manga/{manga:slug}', [MangaController::class, 'show'])
    ->name('manga.show');

Route::get(
    '/manga/{manga:slug}/read/{chapter}',
    [ReaderController::class, 'show']
)
    ->whereNumber('chapter')
    ->scopeBindings()
    ->name('reader.show');

// ==========================================
// Маршруты для гостей
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/register', [
        RegisterController::class,
        'create',
    ])->name('register');

    Route::post('/register', [
        RegisterController::class,
        'store',
    ])->middleware('throttle:10,1')
        ->name('register.store');

    Route::get('/login', [
        LoginController::class,
        'create',
    ])->name('login');

    Route::post('/login', [
        LoginController::class,
        'store',
    ])->name('login.store');

    Route::get('/forgot-password', [
        ForgotPasswordController::class,
        'create',
    ])->name('password.request');

    Route::post('/forgot-password', [
        ForgotPasswordController::class,
        'store',
    ])->middleware('throttle:5,1')
        ->name('password.email');

    Route::get('/reset-password/{token}', [
        ResetPasswordController::class,
        'create',
    ])->name('password.reset');

    Route::post('/reset-password', [
        ResetPasswordController::class,
        'store',
    ])->middleware('throttle:5,1')
        ->name('password.update');

});

// ==========================================
// Авторизованные пользователи
// ==========================================

Route::middleware('auth')->group(function () {

    // Личный кабинет

    Route::get('/profile', [
        ProfileController::class,
        'index',
    ])->name('profile.index');

    Route::get('/profile/edit', [
        ProfileController::class,
        'edit',
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update',
    ])->name('profile.update');

    Route::patch('/profile/password', [
        ProfileController::class,
        'updatePassword',
    ])->middleware('throttle:5,1')
        ->name('profile.password');

    Route::delete('/profile/avatar', [
        ProfileController::class,
        'destroyAvatar',
    ])->name('profile.avatar.destroy');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy',
    ])->middleware('throttle:5,1')
        ->name('profile.destroy');

    // Личная библиотека

    Route::get('/library', [
        LibraryController::class,
        'index',
    ])->name('library.index');

    Route::post('/library/{manga:slug}', [
        LibraryController::class,
        'store',
    ])->name('library.store');

    Route::delete('/library/{manga:slug}', [
        LibraryController::class,
        'destroy',
    ])->name('library.destroy');

    // Выход из аккаунта

    Route::post('/logout', [
        LogoutController::class,
        'destroy',
    ])->name('logout');

});

// ==========================================
// Панель администратора
// ==========================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/', [
            DashboardController::class,
            'index',
        ])->name('dashboard');

    });

require __DIR__ . '/favorites.php';
require __DIR__ . '/favorites.php';
require __DIR__ . '/progress.php';
