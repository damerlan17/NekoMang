<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Manga;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        /*
         * Изображения категорий
         * из оригинального HTML-прототипа.
         */
        $categoryImages = [
            'romance' => 'category_img.png',
            'slice-of-life' => 'book.png',
            'action' => 'sword.png',
            'adventure' => 'clan.png',
            'detective' => 'loop.png',
            'horror' => 'horror.png',
        ];

        /*
         * Получение жанров из базы данных.
         */
        $genres = Genre::query()
            ->whereIn('slug', array_keys($categoryImages))
            ->get()
            ->keyBy('slug');

        /*
         * Формирование категорий
         * в порядке оригинального интерфейса.
         */
        $categories = collect($categoryImages)
            ->map(function ($image, $slug) use ($genres) {
                $genre = $genres->get($slug);

                if (!$genre) {
                    return null;
                }

                return [
                    'name' => $genre->name,
                    'slug' => $genre->slug,
                    'image' => $image,
                ];
            })
            ->filter()
            ->values();

        /*
         * Популярные произведения.
         * Сортировка по просмотрам.
         */
        $popularManga = Manga::query()
            ->withCount('chapters')
            ->orderByDesc('views')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        /*
         * Новые произведения.
         * Сортировка по дате добавления.
         */
        $newManga = Manga::query()
            ->withCount('chapters')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        /*
         * Передача данных в Blade.
         */
        return view('home', [
            'categories' => $categories,
            'popularManga' => $popularManga,
            'newManga' => $newManga,
        ]);
    }
}
