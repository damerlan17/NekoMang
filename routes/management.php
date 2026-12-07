<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', AdminMiddleware::class])
    ->group(function () {

        Route::get('/users', [
            UserController::class,
            'index',
        ])->name('users.index');

        Route::get('/users/{user}/edit', [
            UserController::class,
            'edit',
        ])->name('users.edit');

        Route::patch('/users/{user}', [
            UserController::class,
            'update',
        ])->name('users.update');

        Route::get('/users/{user}/delete', [
            UserController::class,
            'confirmDelete',
        ])->name('users.delete');

        Route::delete('/users/{user}', [
            UserController::class,
            'destroy',
        ])->name('users.destroy');

        Route::get('/reviews', [
            ReviewController::class,
            'index',
        ])->name('reviews.index');

        Route::delete('/reviews/{review}', [
            ReviewController::class,
            'destroy',
        ])->name('reviews.destroy');

    });
