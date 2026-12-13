
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Moderation\ModerationController;
use App\Http\Controllers\Moderation\BlockController;
use App\Http\Controllers\Moderation\ReviewController;

Route::prefix('moderation')
    ->name('moderation.')
    ->middleware(['auth', 'moderator'])
    ->group(function () {

        Route::get('/', [
            ModerationController::class,
            'index',
        ])->name('dashboard');

        Route::get('/users', [
            ModerationController::class,
            'users',
        ])->name('users.index');

        Route::get('/reviews', [
            ModerationController::class,
            'reviews',
        ])->name('reviews.index');

        Route::get('/blocks', [
            ModerationController::class,
            'users',
        ])->name('blocks.index');

        Route::post('/users/{user}/block', [
            BlockController::class,
            'store',
        ])
            ->whereNumber('user')
            ->middleware('throttle:20,1')
            ->name('users.block');

        Route::delete('/users/{user}/block', [
            BlockController::class,
            'destroy',
        ])
            ->whereNumber('user')
            ->middleware('throttle:20,1')
            ->name('users.unblock');

        Route::delete('/reviews/{review}', [
            ReviewController::class,
            'destroy',
        ])
            ->whereNumber('review')
            ->middleware('throttle:20,1')
            ->name('reviews.destroy');

    });
