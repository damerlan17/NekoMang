<?php

namespace Tests\Feature;

use App\Models\Genre;
use App\Models\Manga;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class MangaCardTest extends TestCase
{
    use RefreshDatabase;

    private function createManga(array $attributes = []): Manga
    {
        $manga = Manga::create(array_merge([
            'title' => 'Component Test Manga',
            'slug' => 'component-test-manga',
            'description' => 'Test description',
            'cover' => null,
            'type' => 'manga',
            'status' => 'ongoing',
            'views' => 0,
        ], $attributes));

        return $manga
            ->load('genres')
            ->loadCount('chapters');
    }

    /*
     * 1. Компонент отображается в режиме home.
     */
    public function test_component_renders_home_variant(): void
    {
        $manga = $this->createManga();

        $html = Blade::render(
            '<x-manga-card :manga="$manga" variant="home" />',
            ['manga' => $manga]
        );

        $this->assertStringContainsString(
            'home-manga-card',
            $html
        );

        $this->assertStringContainsString(
            'Component Test Manga',
            $html
        );

        $this->assertStringNotContainsString(
            'catalog-card-status',
            $html
        );
    }

    /*
     * 2. Компонент отображается в режиме catalog.
     */
    public function test_component_renders_catalog_variant(): void
    {
        $manga = $this->createManga([
            'status' => 'completed',
        ]);

        $html = Blade::render(
            '<x-manga-card :manga="$manga" variant="catalog" />',
            ['manga' => $manga]
        );

        $this->assertStringContainsString(
            'catalog-card',
            $html
        );

        $this->assertStringContainsString(
            'catalog-status-completed',
            $html
        );

        $this->assertStringContainsString(
            'Завершено',
            $html
        );
    }

    /*
     * 3. Отображается URL обложки.
     */
    public function test_component_displays_cover_url(): void
    {
        $manga = $this->createManga([
            'cover' => 'covers/component-test.webp',
        ]);

        $html = Blade::render(
            '<x-manga-card :manga="$manga" />',
            ['manga' => $manga]
        );

        $this->assertStringContainsString(
            asset('storage/covers/component-test.webp'),
            $html
        );

        $this->assertStringNotContainsString(
            'home-manga-placeholder',
            $html
        );
    }

    /*
     * 4. При отсутствии обложки выводится заглушка.
     */
    public function test_component_displays_placeholder(): void
    {
        $manga = $this->createManga([
            'cover' => null,
        ]);

        $html = Blade::render(
            '<x-manga-card :manga="$manga" />',
            ['manga' => $manga]
        );

        $this->assertStringContainsString(
            'home-manga-placeholder',
            $html
        );

        $this->assertStringContainsString(
            'Обложка отсутствует',
            $html
        );
    }

    /*
     * 5. Количество глав отображается правильно.
     */
    public function test_component_displays_chapters_count(): void
    {
        $manga = $this->createManga();

        for ($number = 1; $number <= 3; $number++) {

            $manga->chapters()->create([
                'number' => $number,
                'title' => "Chapter {$number}",
            ]);
        }

        $manga->loadCount('chapters');

        $html = Blade::render(
            '<x-manga-card :manga="$manga" />',
            ['manga' => $manga]
        );

        $this->assertMatchesRegularExpression(
            '/3\s+главы/u',
            $html
        );
    }

    /*
     * 6. Жанры отображаются только в каталоге.
     */
    public function test_genres_are_visible_only_in_catalog(): void
    {
        $manga = $this->createManga();

        $genre = Genre::create([
            'name' => 'Тестовый жанр компонента',
            'slug' => 'component-test-genre',
        ]);

        $manga->genres()->attach($genre->id);

        $manga->load('genres');

        $homeHtml = Blade::render(
            '<x-manga-card :manga="$manga" variant="home" />',
            ['manga' => $manga]
        );

        $catalogHtml = Blade::render(
            '<x-manga-card :manga="$manga" variant="catalog" />',
            ['manga' => $manga]
        );

        $this->assertStringNotContainsString(
            'Тестовый жанр компонента',
            $homeHtml
        );

        $this->assertStringContainsString(
            'Тестовый жанр компонента',
            $catalogHtml
        );
    }

    /*
     * 7. Неизвестный статус обрабатывается корректно.
     */
    public function test_component_handles_unknown_status(): void
    {
        $manga = $this->createManga();

        // Проверяем представление без изменения записи в БД.
        $manga->status = 'unknown-status';

        $html = Blade::render(
            '<x-manga-card :manga="$manga" variant="catalog" />',
            ['manga' => $manga]
        );

        $this->assertStringContainsString(
            'catalog-status-unknown',
            $html
        );

        $this->assertStringContainsString(
            'Неизвестно',
            $html
        );
    }

    /*
     * 8. HTML в названии манги экранируется.
     */
    public function test_component_escapes_manga_title(): void
    {
        $manga = $this->createManga([
            'title' => '<script>alert(1)</script>',
        ]);

        $html = Blade::render(
            '<x-manga-card :manga="$manga" />',
            ['manga' => $manga]
        );

        $this->assertStringNotContainsString(
            '<script>alert(1)</script>',
            $html
        );

        $this->assertStringContainsString(
            '&lt;script&gt;alert(1)&lt;/script&gt;',
            $html
        );
    }

    /*
     * 9. Дополнительные HTML-атрибуты сохраняются.
     */
    public function test_component_accepts_custom_attributes(): void
    {
        $manga = $this->createManga();

        $html = Blade::render(
            '<x-manga-card
                :manga="$manga"
                class="custom-card"
                data-testid="manga-card"
            />',
            ['manga' => $manga]
        );

        $this->assertStringContainsString(
            'home-manga-card',
            $html
        );

        $this->assertStringContainsString(
            'custom-card',
            $html
        );

        $this->assertStringContainsString(
            'data-testid="manga-card"',
            $html
        );
    }
}
