<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Chapter;
use App\Models\Manga;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ChapterController extends Controller
{
    public function index(Request $request): View
    {
        $mangaId = $request->query('manga_id');

        $mangaId = is_string($mangaId)
        && ctype_digit($mangaId)
            ? (int) $mangaId
            : null;

        $mangaList = Manga::query()
            ->orderBy('title')
            ->get();

        $chapters = Chapter::query()
            ->with('manga')
            ->withCount('pages')
            ->when(
                $mangaId,
                fn ($query) => $query
                    ->where('manga_id', $mangaId)
            )
            ->orderBy('manga_id')
            ->orderBy('number')
            ->paginate(15)
            ->withQueryString();

        return view('admin.chapters.index', [
            'chapters' => $chapters,
            'mangaList' => $mangaList,
            'mangaId' => $mangaId,
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.chapters.form', [
            'chapter' => new Chapter(),
            'mangaList' => Manga::orderBy('title')->get(),
            'selectedManga' => $request->query('manga_id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $chapter = Chapter::create($data);

        return redirect()
            ->route('admin.chapters.pages.index', $chapter)
            ->with(
                'success',
                'Глава создана. Теперь загрузите страницы.'
            );
    }

    public function edit(Chapter $chapter): View
    {
        return view('admin.chapters.form', [
            'chapter' => $chapter,
            'mangaList' => Manga::orderBy('title')->get(),
            'selectedManga' => $chapter->manga_id,
        ]);
    }

    public function update(
        Request $request,
        Chapter $chapter
    ): RedirectResponse {
        $data = $this->validatedData($request, $chapter);

        $chapter->update($data);

        return redirect()
            ->route('admin.chapters.index', [
                'manga_id' => $chapter->manga_id,
            ])
            ->with('success', 'Глава успешно обновлена.');
    }

    public function destroy(
        Request $request,
        Chapter $chapter
    ): RedirectResponse {
        $request->validate([
            'confirmation' => ['required', 'accepted'],
        ]);

        $mangaId = $chapter->manga_id;

        $paths = DB::transaction(function () use ($chapter) {

            $lockedChapter = Chapter::query()
                ->lockForUpdate()
                ->findOrFail($chapter->id);

            $paths = $lockedChapter->pages()
                ->pluck('image_path')
                ->all();

            $lockedChapter->delete();

            return $paths;
        });

        foreach ($paths as $path) {
            $this->deleteUnusedImage($path);
        }

        return redirect()
            ->route('admin.chapters.index', [
                'manga_id' => $mangaId,
            ])
            ->with(
                'success',
                'Глава и её страницы успешно удалены.'
            );
    }

    private function validatedData(
        Request $request,
        ?Chapter $chapter = null
    ): array {
        if ($chapter !== null) {
            $request->merge([
                'manga_id' => $chapter->manga_id,
            ]);
        }

        $uniqueNumber = Rule::unique(
            'chapters',
            'number'
        )->where(
            fn ($query) => $query->where(
                'manga_id',
                $request->input('manga_id')
            )
        );

        if ($chapter !== null) {
            $uniqueNumber->ignore($chapter->id);
        }

        return $request->validate([
            'manga_id' => [
                'required',
                'integer',
                'exists:manga,id',
            ],
            'number' => [
                'required',
                'numeric',
                'decimal:0,2',
                'min:0',
                'max:999999.99',
                $uniqueNumber,
            ],
            'title' => [
                'nullable',
                'string',
                'max:255',
            ],
        ], [
            'manga_id.required' =>
                'Выберите произведение.',
            'manga_id.exists' =>
                'Произведение не найдено.',
            'number.required' =>
                'Введите номер главы.',
            'number.numeric' =>
                'Номер главы должен быть числом.',
            'number.decimal' =>
                'Допускается не более двух знаков после точки.',
            'number.unique' =>
                'Глава с таким номером уже существует.',
            'number.min' =>
                'Номер главы не может быть отрицательным.',
            'number.max' =>
                'Слишком большой номер главы.',
            'title.max' =>
                'Название не должно превышать 255 символов.',
        ]);
    }

    private function deleteUnusedImage(string $path): void
    {
        if (!str_starts_with($path, 'chapters/')) {
            return;
        }

        if (
            !\App\Models\ChapterPage::where(
                'image_path',
                $path
            )->exists()
        ) {
            Storage::disk('public')->delete($path);
        }
    }
}
