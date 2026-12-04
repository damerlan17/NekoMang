<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $favorites = $user->favorites()
            ->with([
                'manga' => function ($query) {
                    $query->withCount('chapters');
                },
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(12);

        return view('favorites.index', [
            'user' => $user,
            'favorites' => $favorites,
        ]);
    }

    public function store(
        Request $request,
        Manga $manga
    ): RedirectResponse {
        $request->user()
            ->favorites()
            ->firstOrCreate([
                'manga_id' => $manga->id,
            ]);

        return back()->with(
            'success',
            'Произведение добавлено в избранное.'
        );
    }

    public function destroy(
        Request $request,
        Manga $manga
    ): RedirectResponse {
        $request->user()
            ->favorites()
            ->where('manga_id', $manga->id)
            ->delete();

        return back()->with(
            'success',
            'Произведение удалено из избранного.'
        );
    }
}
