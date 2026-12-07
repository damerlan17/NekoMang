<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Manga;
use App\Models\Genre;
use App\Models\Chapter;
use App\Models\ChapterPage;
use App\Models\Review;
use App\Models\Library;
use App\Models\Favorite;
use App\Models\ReadingProgress;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $statistics = [
            [
                'label' => 'Произведения',
                'value' => Manga::count(),
                'icon' => '📚',
                'route' => 'admin.manga.index',
            ],
            [
                'label' => 'Пользователи',
                'value' => User::count(),
                'icon' => '👥',
                'route' => 'admin.users.index',
            ],
            [
                'label' => 'Жанры',
                'value' => Genre::count(),
                'icon' => '🏷',
                'route' => 'admin.genres.index',
            ],
            [
                'label' => 'Главы',
                'value' => Chapter::count(),
                'icon' => '📖',
                'route' => 'admin.chapters.index',
            ],
            [
                'label' => 'Страницы',
                'value' => ChapterPage::count(),
                'icon' => '🖼',
                'route' => null,
            ],
            [
                'label' => 'Оценки и отзывы',
                'value' => Review::count(),
                'icon' => '★',
                'route' => 'admin.reviews.index',
            ],
        ];

        $activity = [
            'Записи в библиотеках' => Library::count(),
            'Записи в избранном' => Favorite::count(),
            'Сохранённые позиции чтения' => ReadingProgress::count(),
            'Просмотры произведений' => Manga::sum('views'),
        ];

        $latestManga = Manga::query()
            ->withCount('chapters')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $latestUsers = User::query()
            ->with('role')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'statistics' => $statistics,
            'activity' => $activity,
            'latestManga' => $latestManga,
            'latestUsers' => $latestUsers,
        ]);
    }
}
