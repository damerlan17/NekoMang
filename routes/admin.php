<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MangaController;
use App\Http\Controllers\Admin\GenreController;
use App\Http\Middleware\AdminMiddleware;

Route::prefix('admin')
    ->name('admin.')
    ->middleware([
        'auth',
        AdminMiddleware::class,
    ])
    ->group(function () {

        Route::get('/', [
            DashboardController::class,
            'index',
        ])->name('dashboard');

        // Управление мангой

        Route::get('/manga/{manga}/delete', [
            MangaController::class,
            'confirmDelete',
        ])->name('manga.delete');

        Route::resource(
            'manga',
            MangaController::class
        )->except(['show']);

        // Управление жанрами

        Route::get('/genres/{genre}/delete', [
            GenreController::class,
            'confirmDelete',
        ])->name('genres.delete');

        Route::resource(
            'genres',
            GenreController::class
        )->except(['show']);

    });
