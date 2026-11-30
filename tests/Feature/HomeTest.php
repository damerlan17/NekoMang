<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Genre;
use App\Models\Manga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    private function createManga(array $attributes = []): Manga
    {
        return Manga::create(array_merge([
            'title' => 'Test Manga',
            'slug' => 'test-manga',
            'description' => 'Test description',
            'cover' => null,
            'type' => 'manga',
            'status' => 'ongoing',
            'views' => 0,
        ], $attributes));
    }

    /*
     * 1. Главная страница доступна гостю.
     */
    public function test_home_page_is_accessible(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();

        $response->assertViewIs('home');

        $response->assertSee('NekoMang');

        $response->assertSee('Популярные манги');
    }

    /*
     * 2. Манга загружается из базы данных.
     */
    public function test_home_displays_manga_from_database(): void
    {
        $this->createManga([
            'title' => 'Dynamic Test Manga',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();

        $response->assertSee('Dynamic Test Manga');

        $response->assertViewHas('popularManga');

        $response->assertViewHas('newManga');
    }

    /*
     * 3. Популярные манги сортируются по просмотрам.
     */
    public function test_popular_manga_is_sorted_by_views(): void
    {
        $first = $this->createManga([
            'title' => 'First Manga',
            'slug' => 'first-manga',
            'views' => 100,
        ]);

        $second = $this->createManga([
            'title' => 'Second Manga',
            'slug' => 'second-manga',
            'views' => 500,
        ]);

        $third = $this->createManga([
            'title' => 'Third Manga',
            'slug' => 'third-manga',
            'views' => 250,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();

        $response->assertViewHas(
            'popularManga',
            function ($manga) use ($first, $second, $third) {
                return $manga->pluck('id')->all() === [
                        $second->id,
                        $third->id,
                        $first->id,
                    ];
            }
        );
    }

    /*
     * 4. Новые манги сортируются по дате создания.
     */
    public function test_new_manga_is_sorted_by_creation_date(): void
    {
        $old = $this->createManga([
            'title' => 'Old Manga',
            'slug' => 'old-manga',
        ]);

        $old->forceFill([
            'created_at' => now()->subDays(10),
        ])->save();

        $new = $this->createManga([
            'title' => 'New Manga',
            'slug' => 'new-manga',
        ]);

        $new->forceFill([
            'created_at' => now()->subDay(),
        ])->save();

        $latest = $this->createManga([
            'title' => 'Latest Manga',
            'slug' => 'latest-manga',
        ]);

        $latest->forceFill([
            'created_at' => now(),
        ])->save();

        $response = $this->get(route('home'));

        $response->assertOk();

        $response->assertViewHas(
            'newManga',
            function ($manga) use ($old, $new, $latest) {
                return $manga->pluck('id')->all() === [
                        $latest->id,
                        $new->id,
                        $old->id,
                    ];
            }
        );
    }

    /*
     * 5. Количество глав подсчитывается автоматически.
     */
    public function test_home_displays_chapters_count(): void
    {
        $manga = $this->createManga();

        for ($number = 1; $number <= 3; $number++) {

            Chapter::create([
                'manga_id' => $manga->id,
                'number' => $number,
                'title' => "Chapter {$number}",
            ]);
        }

        $response = $this->get(route('home'));

        $response->assertOk();

        $response->assertViewHas(
            'popularManga',
            function ($items) use ($manga) {
                return (int) $items
                        ->firstWhere('id', $manga->id)
                        ->chapters_count === 3;
            }
        );

        $this->assertMatchesRegularExpression(
            '/3\s+главы/u',
            $response->getContent()
        );
    }

    /*
     * 6. Каждый раздел содержит не более шести манг.
     */
    public function test_home_limits_manga_to_six_per_section(): void
    {
        for ($i = 1; $i <= 8; $i++) {

            $this->createManga([
                'title' => "Manga {$i}",
                'slug' => "manga-{$i}",
                'views' => $i * 100,
            ]);
        }

        $response = $this->get(route('home'));

        $response->assertOk();

        $response->assertViewHas(
            'popularManga',
            fn ($items) => $items->count() === 6
        );

        $response->assertViewHas(
            'newManga',
            fn ($items) => $items->count() === 6
        );
    }

    /*
     * 7. Жанры загружаются из базы данных.
     */
    public function test_home_displays_categories_from_database(): void
    {
        Genre::create([
            'name' => 'Тестовая романтика',
            'slug' => 'romance',
        ]);

        Genre::create([
            'name' => 'Тестовый экшен',
            'slug' => 'action',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();

        $response->assertSee('Тестовая романтика');

        $response->assertSee('Тестовый экшен');

        $response->assertViewHas(
            'categories',
            fn ($categories) => $categories->count() === 2
        );
    }

    /*
     * 8. При отсутствии обложки выводится заглушка.
     */
    public function test_manga_without_cover_displays_placeholder(): void
    {
        $this->createManga([
            'cover' => null,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();

        $response->assertSee('home-manga-placeholder');

        $response->assertSee('Обложка отсутствует');
    }

    /*
     * 9. Существующая обложка отображается.
     */
    public function test_manga_with_cover_displays_image(): void
    {
        $this->createManga([
            'cover' => 'covers/test-manga.webp',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();

        $response->assertSee(
            asset('storage/covers/test-manga.webp')
        );

        $response->assertDontSee('home-manga-placeholder');
    }

    /*
     * 10. Пустая база не вызывает ошибку страницы.
     */
    public function test_home_handles_empty_database(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();

        $response->assertSee('Манга пока отсутствует.');

        $response->assertSee('Категории пока отсутствуют.');

        $response->assertViewHas(
            'popularManga',
            fn ($items) => $items->isEmpty()
        );

        $response->assertViewHas(
            'newManga',
            fn ($items) => $items->isEmpty()
        );
    }
}
