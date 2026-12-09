<?php

namespace App\Http\Controllers;

use App\Models\Manga;
use App\Models\Chapter;
use App\Models\ReadingProgress;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class ReaderController extends Controller
{
    public function show(
        Request $request,
        Manga $manga,
        Chapter $chapter
    ): View {
        // Проверяем принадлежность главы произведению.
        abort_unless(
            (int) $chapter->manga_id === (int) $manga->id,
            404
        );

        // Получаем все страницы текущей главы.
        $pages = $chapter->pages()
            ->reorder('page_number')
            ->get()
            ->values();

        abort_if(
            $pages->isEmpty(),
            404,
            'В этой главе пока нет страниц.'
        );

        // Общее количество страниц.
        $totalPages = $pages->count();

        // Получаем номер страницы из URL.
        $rawPage = $request->query('page', '1');

        $pageNumber = is_string($rawPage)
            ? filter_var(
                $rawPage,
                FILTER_VALIDATE_INT,
                [
                    'options' => [
                        'min_range' => 1,
                        'max_range' => $totalPages,
                    ],
                ]
            )
            : false;

        abort_if(
            $pageNumber === false,
            404,
            'Страница не найдена.'
        );

        $currentPage = $pages->get($pageNumber - 1);

        // Загружаем список глав произведения.
        $chapters = $manga->chapters()
            ->withCount('pages')
            ->reorder('number')
            ->get()
            ->values();

        // Главы, доступные для чтения.
        $availableChapters = $chapters
            ->filter(fn ($item) => $item->pages_count > 0)
            ->values();

        $chapterIndex = $availableChapters->search(
            fn ($item) => $item->id === $chapter->id
        );

        $previousChapter = null;
        $nextChapter = null;

        if ($chapterIndex !== false) {
            if ($chapterIndex > 0) {
                $previousChapter = $availableChapters->get(
                    $chapterIndex - 1
                );
            }

            $nextChapter = $availableChapters->get(
                $chapterIndex + 1
            );
        }

        // Формируем ссылки для перелистывания.
        $previousPageUrl = null;
        $nextPageUrl = null;

        if ($pageNumber > 1) {
            $previousPageUrl = route('reader.show', [
                'manga' => $manga->slug,
                'chapter' => $chapter->id,
                'page' => $pageNumber - 1,
            ]);
        } elseif ($previousChapter) {
            $previousPageUrl = route('reader.show', [
                'manga' => $manga->slug,
                'chapter' => $previousChapter->id,
                'page' => $previousChapter->pages_count,
            ]);
        }

        if ($pageNumber < $totalPages) {
            $nextPageUrl = route('reader.show', [
                'manga' => $manga->slug,
                'chapter' => $chapter->id,
                'page' => $pageNumber + 1,
            ]);
        } elseif ($nextChapter) {
            $nextPageUrl = route('reader.show', [
                'manga' => $manga->slug,
                'chapter' => $nextChapter->id,
                'page' => 1,
            ]);
        }

        // Проверяем наличие изображения в Storage.
        $imageExists = Storage::disk('public')->exists(
            $currentPage->image_path
        );

        $imageUrl = $imageExists
            ? asset('storage/' . $currentPage->image_path)
            : null;

        return view('reader.show', [
            'manga' => $manga,
            'chapter' => $chapter,
            'chapters' => $chapters,
            'currentPage' => $currentPage,
            'pageNumber' => $pageNumber,
            'totalPages' => $totalPages,
            'previousChapter' => $previousChapter,
            'nextChapter' => $nextChapter,
            'previousPageUrl' => $previousPageUrl,
            'nextPageUrl' => $nextPageUrl,
            'imageUrl' => $imageUrl,
        ]);
    }
    public function saveProgress(Request $request, Manga $manga, Chapter $chapter): JsonResponse
    {
        abort_unless((int) $chapter->manga_id === (int) $manga->id, 404);

        $validated = $request->validate([
            'chapter_page_id' => ['required', 'integer'],
            'scroll_position' => ['sometimes', 'integer', 'between:0,10000'],
            'observed_at' => ['sometimes', 'integer', 'min:0'],
        ]);

        $page = $chapter->pages()->findOrFail($validated['chapter_page_id']);
        abort_unless(Storage::disk('public')->exists($page->image_path), 404);

        $observed = min($validated['observed_at'] ?? now()->getTimestampMs(), now()->getTimestampMs());
        DB::transaction(function () use ($request, $manga, $page, $validated, $observed) {
            $user = $request->user();
            $user->newQuery()->whereKey($user->id)->lockForUpdate()->firstOrFail();
            $progress = ReadingProgress::firstOrNew(['user_id' => $user->id, 'manga_id' => $manga->id]);
            if ($progress->observed_at > $observed) {
                return;
            }
            $progress->chapter_page_id = $page->id;
            $progress->scroll_position = $validated['scroll_position'] ?? 0;
            $progress->observed_at = $observed;
            $progress->save();
        });
        return response()->json(['saved' => true]);
    }
}
