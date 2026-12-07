<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Manga;
use App\Models\Genre;
use App\Models\ChapterPage;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

class MangaController extends Controller
{
    private const TYPES = [
        'manga' => 'Манга',
        'manhwa' => 'Манхва',
        'manhua' => 'Маньхуа',
    ];

    private const STATUSES = [
        'ongoing' => 'Выходит',
        'completed' => 'Завершено',
        'hiatus' => 'На паузе',
        'cancelled' => 'Отменено',
    ];

    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $search = is_string($search)
            ? mb_substr(trim($search), 0, 100)
            : '';

        $query = Manga::query()
            ->with('genres')
            ->withCount('chapters');

        if ($search !== '') {
            $escaped = str_replace(
                ['!', '%', '_'],
                ['!!', '!%', '!_'],
                $search
            );

            $pattern = '%' . $escaped . '%';

            $query->where(function ($builder) use ($pattern) {
                $builder
                    ->whereRaw(
                        "title LIKE ? ESCAPE '!'",
                        [$pattern]
                    )
                    ->orWhereRaw(
                        "author LIKE ? ESCAPE '!'",
                        [$pattern]
                    )
                    ->orWhereRaw(
                        "slug LIKE ? ESCAPE '!'",
                        [$pattern]
                    );
            });
        }

        $manga = $query
            ->orderByDesc('id')
            ->paginate(12)
            ->appends(['search' => $search]);

        return view('admin.manga.index', [
            'manga' => $manga,
            'search' => $search,
            'types' => self::TYPES,
            'statuses' => self::STATUSES,
        ]);
    }

    public function create(): View
    {
        return view('admin.manga.create', [
            'manga' => new Manga([
                'type' => 'manga',
                'status' => 'ongoing',
            ]),
            'genres' => Genre::orderBy('name')->get(),
            'selectedGenres' => [],
            'types' => self::TYPES,
            'statuses' => self::STATUSES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $genreIds = $data['genres'] ?? [];

        unset(
            $data['genres'],
            $data['cover'],
            $data['remove_cover']
        );

        $data['slug'] = $this->uniqueSlug(
            $data['title']
        );

        $newCover = null;

        try {
            if ($request->hasFile('cover')) {
                $newCover = $this->uploadCover($request);
                $data['cover'] = $newCover;
            }

            DB::transaction(function () use ($data, $genreIds) {
                $manga = Manga::create($data);

                $manga->genres()->sync($genreIds);
            });

        } catch (Throwable $exception) {

            $this->deleteCover($newCover);

            throw $exception;
        }

        return redirect()
            ->route('admin.manga.index')
            ->with('success', 'Произведение успешно добавлено.');
    }

    public function edit(Manga $manga): View
    {
        return view('admin.manga.edit', [
            'manga' => $manga,
            'genres' => Genre::orderBy('name')->get(),
            'selectedGenres' => $manga
                ->genres()
                ->pluck('genres.id')
                ->all(),
            'types' => self::TYPES,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(
        Request $request,
        Manga $manga
    ): RedirectResponse {
        $data = $this->validatedData($request);

        $genreIds = $data['genres'] ?? [];

        $oldCover = $manga->cover;
        $newCover = null;

        unset(
            $data['genres'],
            $data['cover'],
            $data['remove_cover']
        );

        try {
            if ($request->hasFile('cover')) {
                $newCover = $this->uploadCover($request);
                $data['cover'] = $newCover;

            } elseif ($request->boolean('remove_cover')) {

                $data['cover'] = null;
            }

            DB::transaction(function () use (
                $manga,
                $data,
                $genreIds
            ) {
                $manga->update($data);

                $manga->genres()->sync($genreIds);
            });

        } catch (Throwable $exception) {

            $this->deleteCover($newCover);

            throw $exception;
        }

        if ($oldCover !== $manga->cover) {
            $this->deleteCover($oldCover);
        }

        return redirect()
            ->route('admin.manga.index')
            ->with('success', 'Изменения успешно сохранены.');
    }

    public function confirmDelete(Manga $manga): View
    {
        $manga->loadCount([
            'chapters',
            'libraries',
            'favorites',
            'readingProgress',
            'reviews',
        ]);

        return view('admin.manga.delete', [
            'manga' => $manga,
        ]);
    }

    public function destroy(
        Request $request,
        Manga $manga
    ): RedirectResponse {
        $request->validate([
            'confirmation' => ['required', 'accepted'],
        ], [
            'confirmation.required' =>
                'Подтвердите удаление произведения.',
            'confirmation.accepted' =>
                'Подтвердите удаление произведения.',
        ]);

        $cover = $manga->cover;

        $pagePaths = DB::transaction(function () use ($manga) {
            $paths = ChapterPage::query()
                ->whereIn(
                    'chapter_id',
                    $manga->chapters()
                        ->reorder()
                        ->select('chapters.id')
                )
                ->pluck('image_path')
                ->unique()
                ->values()
                ->all();

            $manga->delete();

            return $paths;
        });

        $this->deleteCover($cover);

        foreach ($pagePaths as $path) {

            if (
                !is_string($path) ||
                !preg_match(
                    '#\A(?:demo|chapters|pages)/[a-zA-Z0-9_./-]+\z#',
                    $path
                ) ||
                str_contains($path, '..')
            ) {
                continue;
            }

            if (
                !ChapterPage::where('image_path', $path)->exists()
            ) {
                $this->deleteStoredFile($path);
            }
        }

        return redirect()
            ->route('admin.manga.index')
            ->with('success', 'Произведение удалено.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],
            'description' => [
                'nullable',
                'string',
                'max:10000',
            ],
            'author' => [
                'nullable',
                'string',
                'max:255',
            ],
            'artist' => [
                'nullable',
                'string',
                'max:255',
            ],
            'type' => [
                'required',
                Rule::in(array_keys(self::TYPES)),
            ],
            'status' => [
                'required',
                Rule::in(array_keys(self::STATUSES)),
            ],
            'release_year' => [
                'nullable',
                'integer',
                'min:1800',
                'max:' . (date('Y') + 1),
            ],
            'genres' => [
                'nullable',
                'array',
            ],
            'genres.*' => [
                'required',
                'integer',
                'distinct',
                'exists:genres,id',
            ],
            'cover' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
                'dimensions:max_width=6000,max_height=6000',
            ],
            'remove_cover' => [
                'nullable',
                'boolean',
            ],
        ], [
            'title.required' =>
                'Введите название произведения.',
            'title.max' =>
                'Название не должно превышать 255 символов.',
            'description.max' =>
                'Описание не должно превышать 10000 символов.',
            'type.in' =>
                'Выберите допустимый тип произведения.',
            'status.in' =>
                'Выберите допустимый статус.',
            'release_year.integer' =>
                'Год выпуска должен быть целым числом.',
            'release_year.min' =>
                'Укажите корректный год выпуска.',
            'release_year.max' =>
                'Укажите корректный год выпуска.',
            'genres.*.exists' =>
                'Один из выбранных жанров не существует.',
            'cover.image' =>
                'Обложка должна быть изображением.',
            'cover.mimes' =>
                'Разрешены JPG, PNG и WebP.',
            'cover.max' =>
                'Размер обложки не должен превышать 5 МБ.',
            'cover.dimensions' =>
                'Размер изображения не должен превышать 6000×6000.',
        ]);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::limit(
            Str::slug($title),
            220,
            ''
        );

        if ($base === '') {
            $base = 'manga';
        }

        $slug = $base;
        $number = 2;

        while (Manga::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $number;
            $number++;
        }

        return $slug;
    }

    private function uploadCover(Request $request): string
    {
        $path = $request->file('cover')->store(
            'covers',
            'public'
        );

        if (!$path) {
            throw ValidationException::withMessages([
                'cover' => 'Не удалось сохранить обложку.',
            ]);
        }

        return $path;
    }

    private function deleteCover(?string $path): void
    {
        if (
            !$path ||
            !preg_match(
                '#\Acovers/[a-zA-Z0-9_-]+\.(?:jpg|jpeg|png|webp)\z#i',
                $path
            )
        ) {
            return;
        }

        if (Manga::where('cover', $path)->exists()) {
            return;
        }

        $this->deleteStoredFile($path);
    }

    private function deleteStoredFile(string $path): void
    {
        try {
            if (!Storage::disk('public')->delete($path)) {
                report(new \RuntimeException(
                    'Не удалось удалить файл: ' . $path
                ));
            }
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
