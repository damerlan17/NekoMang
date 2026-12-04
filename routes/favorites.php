
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FavoriteController;

Route::middleware('auth')->group(function () {

    Route::get('/favorites', [
        FavoriteController::class,
        'index',
    ])->name('favorites.index');

    Route::post('/favorites/{manga:slug}', [
        FavoriteController::class,
        'store',
    ])->name('favorites.store');

    Route::delete('/favorites/{manga:slug}', [
        FavoriteController::class,
        'destroy',
    ])->name('favorites.destroy');

});
