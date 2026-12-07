<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\ChapterPage;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class ChapterPageController extends Controller
{
    public function index(Chapter $chapter): View
    {
        $chapter->load(['manga', 'pages']);

        return view('admin.chapters.pages', [
            'chapter' => $chapter,
            'pages' => $chapter->pages,
        ]);
    }

    public function store(
        Request $request,
        Chapter $chapter
    ): RedirectResponse {
        $request->validate([
            'images' => [
                'required',
                'array',
                'min:1',
                'max:20',
            ],
            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
        ], [
            'images.required' =>
                'Выберите изображения страниц.',
            'images.max' =>
                'За один раз можно загрузить до 20 страниц.',
            'images.*.image' =>
                'Файл должен быть изображением.',
            'images.*.mimes' =>
                'Разрешены JPG, JPEG, PNG и WebP.',
            'images.*.max' =>
                'Размер изображения не должен превышать 10 МБ.',
        ]);

        $images = collect($request->file('images'))
            ->sort(function ($first, $second) {
                return strnatcasecmp(
                    $first->getClientOriginalName(),
                    $second->getClientOriginalName()
                );
            })
            ->values();

        $uploadedPaths = [];

        try {
            DB::transaction(function () use (
                $chapter,
                $images,
                &$uploadedPaths
            ) {
                $lockedChapter = Chapter::query()
                    ->lockForUpdate()
                    ->findOrFail($chapter->id);

                $number = (int) $lockedChapter->pages()
                    ->max('page_number');

                foreach ($images as $image) {
                    $path = $image->store(
                        'chapters/' . $lockedChapter->id,
                        'public'
                    );

                    if (!$path) {
                        throw new RuntimeException(
                            'Не удалось сохранить изображение.'
                        );
                    }

                    $uploadedPaths[] = $path;

                    $lockedChapter->pages()->create([
                        'page_number' => ++$number,
                        'image_path' => $path,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('public')
                ->delete($uploadedPaths);

            throw $exception;
        }

        return back()->with(
            'success',
            'Загружено страниц: ' . count($uploadedPaths)
        );
    }

    public function update(
        Request $request,
        Chapter $chapter,
        ChapterPage $page
    ): RedirectResponse {
        $this->checkOwnership($chapter, $page);

        $data = $request->validate([
            'page_number' => [
                'required',
                'integer',
                'min:1',
            ],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
        ], [
            'page_number.required' =>
                'Введите номер страницы.',
            'page_number.integer' =>
                'Номер страницы должен быть целым числом.',
            'page_number.min' =>
                'Номер страницы должен быть не меньше 1.',
            'image.image' =>
                'Выберите изображение.',
            'image.mimes' =>
                'Разрешены JPG, JPEG, PNG и WebP.',
            'image.max' =>
                'Максимальный размер изображения — 10 МБ.',
        ]);

        $newPath = null;
        $oldPath = null;

        try {
            DB::transaction(function () use (
                $request,
                $chapter,
                $page,
                $data,
                &$newPath,
                &$oldPath
            ) {
                $lockedChapter = Chapter::query()
                    ->lockForUpdate()
                    ->findOrFail($chapter->id);

                $currentPage = $lockedChapter->pages()
                    ->whereKey($page->id)
                    ->firstOrFail();

                $newNumber = (int) $data['page_number'];

                $maxNumber = (int) $lockedChapter->pages()
                    ->max('page_number');

                if ($newNumber > $maxNumber) {
                    throw ValidationException::withMessages([
                        'page_number' =>
                            'Номер превышает количество страниц.',
                    ]);
                }

                $oldNumber = $currentPage->page_number;

                if ($newNumber !== $oldNumber) {
                    $otherPage = $lockedChapter->pages()
                        ->where('page_number', $newNumber)
                        ->first();

                    if ($otherPage !== null) {
                        // Временный свободный номер.
                        $currentPage->update([
                            'page_number' => $maxNumber + 1,
                        ]);

                        $otherPage->update([
                            'page_number' => $oldNumber,
                        ]);
                    }

                    $currentPage->update([
                        'page_number' => $newNumber,
                    ]);
                }

                if ($request->hasFile('image')) {
                    $oldPath = $currentPage->image_path;

                    $newPath = $request->file('image')
                        ->store(
                            'chapters/' . $chapter->id,
                            'public'
                        );

                    if (!$newPath) {
                        throw new RuntimeException(
                            'Не удалось сохранить изображение.'
                        );
                    }

                    $currentPage->update([
                        'image_path' => $newPath,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            if ($newPath) {
                Storage::disk('public')->delete($newPath);
            }

            throw $exception;
        }

        if ($oldPath) {
            $this->deleteUnusedImage($oldPath);
        }

        return back()->with(
            'success',
            'Страница успешно обновлена.'
        );
    }

    public function destroy(
        Request $request,
        Chapter $chapter,
        ChapterPage $page
    ): RedirectResponse {
        $this->checkOwnership($chapter, $page);

        $request->validate([
            'confirmation' => ['required', 'accepted'],
        ]);

        $path = DB::transaction(function () use (
            $chapter,
            $page
        ) {
            $lockedChapter = Chapter::query()
                ->lockForUpdate()
                ->findOrFail($chapter->id);

            $currentPage = $lockedChapter->pages()
                ->whereKey($page->id)
                ->firstOrFail();

            $path = $currentPage->image_path;

            $currentPage->delete();

            // Восстанавливаем последовательность номеров.
            $remainingPages = $lockedChapter->pages()
                ->reorder('page_number')
                ->get();

            foreach ($remainingPages as $index => $item) {
                $number = $index + 1;

                if ($item->page_number !== $number) {
                    $item->update([
                        'page_number' => $number,
                    ]);
                }
            }

            return $path;
        });

        $this->deleteUnusedImage($path);

        return back()->with(
            'success',
            'Страница удалена. Нумерация обновлена.'
        );
    }

    private function checkOwnership(
        Chapter $chapter,
        ChapterPage $page
    ): void {
        abort_unless(
            (int) $page->chapter_id === (int) $chapter->id,
            404
        );
    }

    private function deleteUnusedImage(string $path): void
    {
        if (!str_starts_with($path, 'chapters/')) {
            return;
        }

        if (
            !ChapterPage::where('image_path', $path)->exists()
        ) {
            Storage::disk('public')->delete($path);
        }
    }
}
