<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $search = is_string($search)
            ? mb_substr(trim($search), 0, 100)
            : '';

        $rating = $request->query('rating', '');

        $rating = is_string($rating)
        && in_array(
            $rating,
            ['1', '2', '3', '4', '5'],
            true
        )
            ? $rating
            : '';

        $query = Review::query()
            ->with(['user', 'manga']);

        if ($search !== '') {
            $pattern = '%' . str_replace(
                    ['!', '%', '_'],
                    ['!!', '!%', '!_'],
                    $search
                ) . '%';

            $query->where(function ($builder) use ($pattern) {

                $builder->whereRaw(
                    "comment LIKE ? ESCAPE '!'",
                    [$pattern]
                );

                $builder->orWhereHas(
                    'user',
                    fn ($userQuery) => $userQuery->whereRaw(
                        "username LIKE ? ESCAPE '!'",
                        [$pattern]
                    )
                );

                $builder->orWhereHas(
                    'manga',
                    fn ($mangaQuery) => $mangaQuery->whereRaw(
                        "title LIKE ? ESCAPE '!'",
                        [$pattern]
                    )
                );
            });
        }

        if ($rating !== '') {
            $query->where('rating', (int) $rating);
        }

        $reviews = $query
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'search' => $search,
            'rating' => $rating,
            'totalReviews' => Review::count(),
            'averageRating' => (float) Review::avg('rating'),
            'commentsCount' => Review::query()
                ->whereNotNull('comment')
                ->where('comment', '<>', '')
                ->count(),
        ]);
    }

    public function destroy(
        Request $request,
        Review $review
    ): RedirectResponse {
        $request->validate([
            'confirmation' => [
                'required',
                'accepted',
            ],
        ], [
            'confirmation.required' =>
                'Подтвердите удаление отзыва.',
            'confirmation.accepted' =>
                'Подтвердите удаление отзыва.',
        ]);

        $review->delete();

        return back()->with(
            'success',
            'Оценка и отзыв успешно удалены.'
        );
    }
}
