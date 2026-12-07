<?php

use App\Http\Controllers\Admin\ChapterController;
use App\Http\Controllers\Admin\ChapterPageController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', AdminMiddleware::class])
    ->group(function () {

        Route::resource(
            'chapters',
            ChapterController::class
        )->except(['show']);

        Route::get(
            '/chapters/{chapter}/pages',
            [ChapterPageController::class, 'index']
        )->name('chapters.pages.index');

        Route::post(
            '/chapters/{chapter}/pages',
            [ChapterPageController::class, 'store']
        )->name('chapters.pages.store');

        Route::patch(
            '/chapters/{chapter}/pages/{page}',
            [ChapterPageController::class, 'update']
        )->name('chapters.pages.update');

        Route::delete(
            '/chapters/{chapter}/pages/{page}',
            [ChapterPageController::class, 'destroy']
        )->name('chapters.pages.destroy');

    });
