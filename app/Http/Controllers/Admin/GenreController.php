<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GenreController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $search = is_string($search)
            ? mb_substr(trim($search), 0, 100)
            : '';

        $query = Genre::query()
            ->withCount('manga');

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
                        "name LIKE ? ESCAPE '!'",
                        [$pattern]
                    )
                    ->orWhereRaw(
                        "slug LIKE ? ESCAPE '!'",
                        [$pattern]
                    );
            });
        }

        $genres = $query
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(15)
            ->appends(['search' => $search]);

        return view('admin.genres.index', [
            'genres' => $genres,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.genres.form', [
            'genre' => new Genre(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        Genre::create([
            'name' => $data['name'],
            'slug' => $this->uniqueSlug($data['name']),
        ]);

        return redirect()
            ->route('admin.genres.index')
            ->with(
                'success',
                'Жанр успешно добавлен.'
            );
    }

    public function edit(Genre $genre): View
    {
        return view('admin.genres.form', [
            'genre' => $genre,
        ]);
    }

    public function update(
        Request $request,
        Genre $genre
    ): RedirectResponse {
        $data = $this->validatedData(
            $request,
            $genre
        );

        $genre->update([
            'name' => $data['name'],
        ]);

        return redirect()
            ->route('admin.genres.index')
            ->with(
                'success',
                'Жанр успешно обновлён.'
            );
    }

    public function confirmDelete(Genre $genre): View
    {
        $genre->loadCount('manga');

        return view('admin.genres.delete', [
            'genre' => $genre,
        ]);
    }

    public function destroy(
        Request $request,
        Genre $genre
    ): RedirectResponse {
        $request->validate([
            'confirmation' => [
                'required',
                'accepted',
            ],
        ], [
            'confirmation.required' =>
                'Подтвердите удаление жанра.',
            'confirmation.accepted' =>
                'Подтвердите удаление жанра.',
        ]);

        $genre->delete();

        return redirect()
            ->route('admin.genres.index')
            ->with(
                'success',
                'Жанр успешно удалён. Произведения сохранены.'
            );
    }

    private function validatedData(
        Request $request,
        ?Genre $genre = null
    ): array {
        $nameRule = Rule::unique(
            'genres',
            'name'
        );

        if ($genre !== null) {
            $nameRule->ignore($genre->id);
        }

        return $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                $nameRule,
            ],
        ], [
            'name.required' =>
                'Введите название жанра.',
            'name.string' =>
                'Название должно быть строкой.',
            'name.max' =>
                'Название не должно превышать 100 символов.',
            'name.unique' =>
                'Жанр с таким названием уже существует.',
        ]);
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::limit(
            Str::slug($name),
            80,
            ''
        );

        if ($base === '') {
            $base = 'genre';
        }

        $slug = $base;
        $number = 2;

        while (Genre::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $number;
            $number++;
        }

        return $slug;
    }
}
