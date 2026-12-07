<?php

use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {

    Route::post(
        '/manga/{manga:slug}/review',
        [ReviewController::class, 'store']
    )->middleware('throttle:20,1')
        ->name('reviews.store');

    Route::delete(
        '/manga/{manga:slug}/review',
        [ReviewController::class, 'destroy']
    )->name('reviews.destroy');

});
