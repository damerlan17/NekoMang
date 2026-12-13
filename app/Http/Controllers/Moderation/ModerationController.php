<?php

namespace App\Http\Controllers\Moderation;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ModerationController extends Controller
{
    public function index(Request $request): View
    {
        $readersCount = User::whereHas(
            'role',
            fn ($query) => $query->where('slug', 'reader')
        )->count();

        $moderatorsCount = User::whereHas(
            'role',
            fn ($query) => $query->where('slug', 'moderator')
        )->count();

        $blockedCount = $this->manageableUsers($request)
            ->where('is_blocked', true)
            ->count();

        $reviewsCount = Review::count();

        $latestReviews = Review::with(['user', 'manga'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('moderation.dashboard', [
            'readersCount' => $readersCount,
            'moderatorsCount' => $moderatorsCount,
            'blockedCount' => $blockedCount,
            'reviewsCount' => $reviewsCount,
            'latestReviews' => $latestReviews,
        ]);
    }

    public function users(Request $request): View
    {
        $search = $request->query('search', '');

        $search = is_string($search)
            ? mb_substr(trim($search), 0, 100)
            : '';

        $blockedOnly = $request->routeIs(
            'moderation.blocks.index'
        );

        $query = $this->manageableUsers($request)
            ->with(['role', 'blockedBy']);

        if ($blockedOnly) {
            $query->where('is_blocked', true);
        }

        if ($search !== '') {
            $pattern = $this->searchPattern($search);

            $query->whereRaw(
                "username LIKE ? ESCAPE '!'",
                [$pattern]
            );
        }

        $users = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->appends(['search' => $search]);

        return view('moderation.users', [
            'users' => $users,
            'search' => $search,
            'blockedOnly' => $blockedOnly,
        ]);
    }

    public function reviews(Request $request): View
    {
        $search = $request->query('search', '');

        $search = is_string($search)
            ? mb_substr(trim($search), 0, 100)
            : '';

        $query = Review::query()
            ->with(['user.role', 'manga']);

        if ($search !== '') {
            $pattern = $this->searchPattern($search);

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

        $reviews = $query
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->appends(['search' => $search]);

        return view('moderation.reviews', [
            'reviews' => $reviews,
            'search' => $search,
        ]);
    }

    private function manageableUsers(Request $request)
    {
        $roles = $request->user()->isAdmin()
            ? ['reader', 'moderator']
            : ['reader'];

        return User::query()
            ->whereHas(
                'role',
                fn ($query) => $query->whereIn('slug', $roles)
            );
    }

    private function searchPattern(string $search): string
    {
        return '%' . str_replace(
                ['!', '%', '_'],
                ['!!', '!%', '!_'],
                $search
            ) . '%';
    }
}
