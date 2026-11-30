<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Genre;
use App\Models\Manga;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    private function createManga(array $attributes = []): Manga
    {
        return Manga::create(array_merge([
            'title' => 'Catalog Test Manga',
            'slug' => 'catalog-test-manga',
            'description' => 'Test description',
            'cover' => null,
            'type' => 'manga',
            'status' => 'ongoing',
            'views' => 0,
        ], $attributes));
    }

    /*
     * 1. Каталог доступен гостю.
     */
    public function test_guest_can_open_catalog(): void
    {
        $response = $this->get(route('catalog.index'));

        $response->assertOk();

        $response->assertViewIs('catalog.index');

        $response->assertSee('Каталог манги');
    }

    /*
     * 2. Каталог доступен читателю.
     */
    public function test_reader_can_open_catalog(): void
    {
        $role = Role::where('slug', 'reader')
            ->firstOrFail();

        $user = User::factory()->create([
            'role_id' => $role->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('catalog.index'));

        $response->assertOk();
    }

    /*
     * 3. Каталог доступен администратору.
     */
    public function test_admin_can_open_catalog(): void
    {
        $role = Role::where('slug', 'admin')
            ->firstOrFail();

        $user = User::factory()->create([
            'role_id' => $role->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(route('catalog.index'));

        $response->assertOk();
    }

    /*
     * 4. Манга загружается из MySQL.
     */
    public function test_catalog_displays_manga_from_database(): void
    {
        $this->createManga([
            'title' => 'First Catalog Manga',
            'slug' => 'first-catalog-manga',
        ]);

        $this->createManga([
            'title' => 'Second Catalog Manga',
            'slug' => 'second-catalog-manga',
        ]);

        $response = $this->get(route('catalog.index'));

        $response->assertOk();

        $response->assertSee('First Catalog Manga');

        $response->assertSee('Second Catalog Manga');

        $response->assertViewHas(
            'manga',
            fn ($items) => $items->count() === 2
        );
    }

    /*
     * 5. Количество глав подсчитывается.
     */
    public function test_catalog_displays_chapters_count(): void
    {
        $manga = $this->createManga();

        Chapter::create([
            'manga_id' => $manga->id,
            'number' => 1,
            'title' => 'Chapter 1',
        ]);

        Chapter::create([
            'manga_id' => $manga->id,
            'number' => 2,
            'title' => 'Chapter 2',
        ]);

        $response = $this->get(route('catalog.index'));

        $response->assertOk();

        $response->assertViewHas(
            'manga',
            fn ($items) =>
                (int) $items->first()->chapters_count === 2
        );

        $this->assertMatchesRegularExpression(
            '/2\s+главы/u',
            $response->getContent()
        );
    }

    /*
     * 6. Статус произведения отображается.
     */
    public function test_catalog_displays_manga_status(): void
    {
        $this->createManga([
            'status' => 'completed',
        ]);

        $response = $this->get(route('catalog.index'));

        $response->assertOk();

        $response->assertSee('catalog-status-completed');

        $response->assertSee('Завершено');
    }

    /*
     * 7. Жанры произведения отображаются.
     */
    public function test_catalog_displays_manga_genres(): void
    {
        $manga = $this->createManga();

        $genre = Genre::create([
            'name' => 'Тестовый жанр',
            'slug' => 'test-genre',
        ]);

        $manga->genres()->attach($genre->id);

        $response = $this->get(route('catalog.index'));

        $response->assertOk();

        $response->assertSee('Тестовый жанр');

        $response->assertViewHas(
            'manga',
            function ($items) use ($genre) {

                $item = $items->first();

                return $item->relationLoaded('genres')
                    && $item->genres->contains('id', $genre->id);
            }
        );
    }

    /*
     * 8. При отсутствии обложки
     * отображается заглушка.
     */
    public function test_catalog_displays_cover_placeholder(): void
    {
        $this->createManga([
            'cover' => null,
        ]);

        $response = $this->get(route('catalog.index'));

        $response->assertOk();

        $response->assertSee('catalog-card-placeholder');

        $response->assertSee('Обложка отсутствует');
    }

    /*
     * 9. Формируется правильный URL обложки.
     */
    public function test_catalog_displays_cover_url(): void
    {
        $this->createManga([
            'cover' => 'covers/test-catalog.webp',
        ]);

        $response = $this->get(route('catalog.index'));

        $response->assertOk();

        $response->assertSee(
            asset('storage/covers/test-catalog.webp')
        );

        $response->assertDontSee('catalog-card-placeholder');
    }

    /*
     * 10. Пустой каталог обрабатывается корректно.
     */
    public function test_catalog_handles_empty_database(): void
    {
        $response = $this->get(route('catalog.index'));

        $response->assertOk();

        $response->assertSee('Манга не найдена');

        $response->assertSee('Найдено произведений: 0');

        $response->assertViewHas(
            'manga',
            fn ($items) => $items->isEmpty()
        );
    }
}
