<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MangaController extends Controller
{
    public function show(Request $request, Manga $manga): View
    {
        // Загружаем жанры и главы произведения.
        $manga->load([
            'genres',
            'chapters' => function ($query) {
                $query->withCount('pages');
            },
        ]);

        // Получаем количество отзывов и средний рейтинг.
        $manga->loadCount('reviews');
        $manga->loadAvg('reviews', 'rating');

        // Увеличиваем просмотры один раз за сессию.
        $sessionKey = 'viewed_manga.' . $manga->id;

        if (!$request->session()->has($sessionKey)) {
            Manga::query()
                ->whereKey($manga->id)
                ->toBase()
                ->increment('views');

            $request->session()->put($sessionKey, true);

            $manga->views++;
        }

        // Первая глава, содержащая страницы.
        $firstChapter = $manga->chapters
            ->first(fn ($chapter) => $chapter->pages_count > 0);

        // Русские названия типов произведений.
        $types = [
            'manga' => 'Манга',
            'manhwa' => 'Манхва',
            'manhua' => 'Маньхуа',
        ];

        // Русские названия статусов.
        $statuses = [
            'ongoing' => 'Выходит',
            'completed' => 'Завершено',
            'hiatus' => 'На паузе',
            'cancelled' => 'Отменено',
        ];

        $progress = $request->user()?->readingProgress()->where('manga_id', $manga->id)->with(['chapterPage.chapter', 'manga'])->first();
        $readingPosition = \App\Support\ReadingPosition::from($progress);

        return view('manga.show', [
            'readingPosition' => $readingPosition,
            'manga' => $manga,
            'firstChapter' => $firstChapter,
            'types' => $types,
            'statuses' => $statuses,
        ]);
    }
}
