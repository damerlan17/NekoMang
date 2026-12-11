<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class FavoriteController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('library.index', [
            'section' => 'favorites',
        ]);
    }

    public function store(
        Request $request,
        Manga $manga
    ): RedirectResponse {
        $request->user()->favorites()->firstOrCreate([
            'manga_id' => $manga->id,
        ]);

        return back()->with(
            'success',
            'Манга добавлена в избранное.'
        );
    }

    public function destroy(
        Request $request,
        Manga $manga
    ): RedirectResponse {
        $request->user()->favorites()
            ->where('manga_id', $manga->id)
            ->delete();

        return back()->with(
            'success',
            'Манга удалена из избранного.'
        );
    }
}
