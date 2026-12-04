
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReaderController;

Route::post(
    '/manga/{manga:slug}/read/{chapter}/progress',
    [ReaderController::class, 'saveProgress']
)
    ->whereNumber('chapter')
    ->scopeBindings()
    ->middleware('auth')
    ->name('reader.progress');
