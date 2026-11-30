<?php

namespace Tests\Feature;

use App\Models\Genre;
use App\Models\Manga;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class CatalogFilterTest extends TestCase
{
    use RefreshDatabase;

    private Genre $action;

    private Genre $fantasy;

    private Genre $romance;

    private Genre $horror;

    private Manga $naruto;

    private Manga $onePiece;

    private Manga $deathNote;

    private Manga $soloLeveling;

    private Manga $testRomance;

    protected function setUp(): void
    {
        parent::setUp();

        // Create test genres.

        $this->action = Genre::create([
            'name' => 'Экшен',
            'slug' => 'action',
        ]);

        $this->fantasy = Genre::create([
            'name' => 'Фэнтези',
            'slug' => 'fantasy',
        ]);

        $this->romance = Genre::create([
            'name' => 'Романтика',
            'slug' => 'romance',
        ]);

        $this->horror = Genre::create([
            'name' => 'Ужасы',
            'slug' => 'horror',
        ]);

        // Create test manga.

        $this->naruto = $this->createManga(
            'Наруто',
            'naruto',
            'completed',
            [$this->action, $this->fantasy]
        );

        $this->onePiece = $this->createManga(
            'Ван-Пис',
            'one-piece',
            'ongoing',
            [$this->action]
        );

        $this->deathNote = $this->createManga(
            'Тетрадь смерти',
            'death-note',
            'completed',
            [$this->fantasy]
        );

        $this->soloLeveling = $this->createManga(
            'Поднятие уровня в одиночку',
            'solo-leveling',
            'hiatus',
            [$this->action, $this->fantasy]
        );

        $this->testRomance = $this->createManga(
            'Тестовая романтика',
            'test-romance',
            'cancelled',
            [$this->romance]
        );
    }

    /**
     * Create manga with related genres.
     */
    private function createManga(
        string $title,
        string $slug,
        string $status,
        array $genres = []
    ): Manga {
        $manga = Manga::create([
            'title' => $title,
            'slug' => $slug,
            'description' => 'Тестовое произведение',
            'cover' => null,
            'type' => 'manga',
            'status' => $status,
            'views' => 0,
        ]);

        $manga->genres()->attach(
            array_map(
                fn (Genre $genre) => $genre->id,
                $genres
            )
        );

        return $manga;
    }

    /**
     * Check exact manga returned by catalog.
     */
    private function assertCatalogResults(
        array $parameters,
        array $expectedManga
    ): TestResponse {
        $expectedIds = collect($expectedManga)
            ->map(fn (Manga $manga) => $manga->id)
            ->sort()
            ->values()
            ->all();

        $response = $this->get(
            route('catalog.index', $parameters)
        );

        $response->assertOk();

        $response->assertViewIs('catalog.index');

        $response->assertViewHas(
            'manga',
            function ($items) use ($expectedIds) {
                $actualIds = $items
                    ->pluck('id')
                    ->sort()
                    ->values()
                    ->all();

                return $actualIds === $expectedIds;
            }
        );

        return $response;
    }

    /**
     * 1. Filter manga by action genre.
     */
    public function test_catalog_filters_by_action_genre(): void
    {
        $response = $this->assertCatalogResults(
            ['genre' => 'action'],
            [
                $this->naruto,
                $this->onePiece,
                $this->soloLeveling,
            ]
        );

        $response->assertViewHas('genre', 'action');
    }

    /**
     * 2. Filter manga by fantasy genre.
     */
    public function test_catalog_filters_by_fantasy_genre(): void
    {
        $this->assertCatalogResults(
            ['genre' => 'fantasy'],
            [
                $this->naruto,
                $this->deathNote,
                $this->soloLeveling,
            ]
        );
    }

    /**
     * 3. Filter by genre without manga.
     */
    public function test_catalog_handles_empty_genre(): void
    {
        $response = $this->assertCatalogResults(
            ['genre' => 'horror'],
            []
        );

        $response->assertSee('Манга не найдена');

        $response->assertSee(
            'Найдено произведений: 0'
        );

        $response->assertSee(
            'Попробуйте изменить параметры фильтрации.'
        );
    }

    /**
     * 4. Filter completed manga.
     */
    public function test_catalog_filters_completed_manga(): void
    {
        $response = $this->assertCatalogResults(
            ['status' => 'completed'],
            [
                $this->naruto,
                $this->deathNote,
            ]
        );

        $response->assertViewHas(
            'status',
            'completed'
        );
    }

    /**
     * 5. Filter ongoing manga.
     */
    public function test_catalog_filters_ongoing_manga(): void
    {
        $this->assertCatalogResults(
            ['status' => 'ongoing'],
            [$this->onePiece]
        );
    }

    /**
     * 6. Filter manga on hiatus.
     */
    public function test_catalog_filters_hiatus_manga(): void
    {
        $this->assertCatalogResults(
            ['status' => 'hiatus'],
            [$this->soloLeveling]
        );
    }

    /**
     * 7. Filter cancelled manga.
     */
    public function test_catalog_filters_cancelled_manga(): void
    {
        $this->assertCatalogResults(
            ['status' => 'cancelled'],
            [$this->testRomance]
        );
    }

    /**
     * 8. Combine genre and status filters.
     */
    public function test_catalog_combines_genre_and_status(): void
    {
        $this->assertCatalogResults(
            [
                'genre' => 'action',
                'status' => 'completed',
            ],
            [$this->naruto]
        );
    }

    /**
     * 9. Combined filters without matching manga.
     */
    public function test_combined_filters_handle_no_results(): void
    {
        $response = $this->assertCatalogResults(
            [
                'genre' => 'romance',
                'status' => 'ongoing',
            ],
            []
        );

        $response->assertSee('Манга не найдена');

        $response->assertSee(
            'Показать все произведения'
        );
    }

    /**
     * 10. Empty filters return all manga.
     */
    public function test_empty_filters_return_all_manga(): void
    {
        $response = $this->assertCatalogResults(
            [
                'genre' => '',
                'status' => '',
            ],
            [
                $this->naruto,
                $this->onePiece,
                $this->deathNote,
                $this->soloLeveling,
                $this->testRomance,
            ]
        );

        $response->assertViewHas('genre', '');

        $response->assertViewHas('status', '');

        $response->assertViewHas('filterError', null);
    }

    /**
     * 11. Russian search with genre filter.
     */
    public function test_search_combines_with_genre_filter(): void
    {
        $this->assertCatalogResults(
            [
                'search' => 'Наруто',
                'genre' => 'action',
            ],
            [$this->naruto]
        );
    }

    /**
     * 12. English search with status filter.
     */
    public function test_search_combines_with_status_filter(): void
    {
        $this->assertCatalogResults(
            [
                'search' => 'One Piece',
                'status' => 'ongoing',
            ],
            [$this->onePiece]
        );
    }

    /**
     * 13. Search with both filters.
     */
    public function test_search_combines_with_all_filters(): void
    {
        $this->assertCatalogResults(
            [
                'search' => 'Naruto',
                'genre' => 'action',
                'status' => 'completed',
            ],
            [$this->naruto]
        );

        $this->assertCatalogResults(
            [
                'search' => 'Naruto',
                'genre' => 'action',
                'status' => 'ongoing',
            ],
            []
        );
    }

    /**
     * 14. Reject unknown genre.
     */
    public function test_catalog_rejects_unknown_genre(): void
    {
        $response = $this->assertCatalogResults(
            ['genre' => 'invalid-genre'],
            []
        );

        $response->assertViewHas(
            'filterError',
            'Выбран некорректный жанр.'
        );

        $response->assertSee(
            'Выбран некорректный жанр.'
        );
    }

    /**
     * 15. Reject unknown status.
     */
    public function test_catalog_rejects_unknown_status(): void
    {
        $response = $this->assertCatalogResults(
            ['status' => 'invalid-status'],
            []
        );

        $response->assertViewHas(
            'filterError',
            'Выбран некорректный статус.'
        );

        $response->assertSee(
            'Выбран некорректный статус.'
        );
    }

    /**
     * 16. Reject array instead of genre.
     */
    public function test_catalog_rejects_genre_array(): void
    {
        $response = $this->assertCatalogResults(
            ['genre' => ['action', 'fantasy']],
            []
        );

        $response->assertSee(
            'Выбран некорректный жанр.'
        );
    }

    /**
     * 17. Reject array instead of status.
     */
    public function test_catalog_rejects_status_array(): void
    {
        $response = $this->assertCatalogResults(
            ['status' => ['completed', 'ongoing']],
            []
        );

        $response->assertSee(
            'Выбран некорректный статус.'
        );
    }

    /**
     * 18. Reject SQL injection strings in filters.
     */
    public function test_filters_reject_sql_injection_strings(): void
    {
        $this->assertCatalogResults(
            ['genre' => "' OR 1=1 --"],
            []
        );

        $this->assertCatalogResults(
            ['status' => "' OR 1=1 --"],
            []
        );

        $this->assertDatabaseCount('manga', 5);

        $this->assertDatabaseCount('genres', 4);
    }

    /**
     * 19. Preserve selected filters.
     */
    public function test_catalog_preserves_selected_filters(): void
    {
        $response = $this->assertCatalogResults(
            [
                'genre' => 'action',
                'status' => 'completed',
            ],
            [$this->naruto]
        );

        $response->assertViewHas('genre', 'action');

        $response->assertViewHas('status', 'completed');

        $response->assertSee('Активные фильтры:');

        $response->assertSee('Жанр: Экшен');

        $response->assertSee('Статус: Завершено');

        $response->assertSee('Результаты фильтрации');

        $response->assertSee(
            'Найдено произведений: 1'
        );

        $this->assertMatchesRegularExpression(
            '/<option\b[^>]*value="action"[^>]*\bselected\b[^>]*>/u',
            $response->getContent()
        );

        $this->assertMatchesRegularExpression(
            '/<option\b[^>]*value="completed"[^>]*\bselected\b[^>]*>/u',
            $response->getContent()
        );
    }

    /**
     * 20. Display filter controls.
     */
    public function test_catalog_displays_filter_controls(): void
    {
        $response = $this->get(
            route('catalog.index')
        );

        $response->assertOk();

        $response->assertSee(
            'id="catalog-genre"',
            false
        );

        $response->assertSee(
            'id="catalog-status"',
            false
        );

        $response->assertSee(
            'Применить фильтры'
        );

        $response->assertSee(
            'Сбросить фильтры'
        );

        $response->assertSee(
            'catalog-filter-submit'
        );

        $response->assertSee(
            'catalog-filter-reset'
        );

        $this->assertDoesNotMatchRegularExpression(
            '/<select\b[^>]*id="catalog-genre"[^>]*\bdisabled\b[^>]*>/u',
            $response->getContent()
        );

        $this->assertDoesNotMatchRegularExpression(
            '/<select\b[^>]*id="catalog-status"[^>]*\bdisabled\b[^>]*>/u',
            $response->getContent()
        );
    }

    /**
     * 21. Preserve search and filter parameters in forms.
     */
    public function test_catalog_preserves_search_and_filter_parameters(): void
    {
        $response = $this->assertCatalogResults(
            [
                'search' => 'Naruto',
                'genre' => 'action',
                'status' => 'completed',
            ],
            [$this->naruto]
        );

        $response->assertViewHas('search', 'Naruto');

        $response->assertViewHas('genre', 'action');

        $response->assertViewHas('status', 'completed');

        $response->assertSee('Поисковый запрос:');

        $response->assertSee('Сбросить поиск');

        $response->assertSee('Сбросить фильтры');

        $response->assertSee('Сбросить всё');

        $html = $response->getContent();

        $this->assertMatchesRegularExpression(
            '/<input\b[^>]*type="hidden"[^>]*name="search"[^>]*value="Naruto"[^>]*>/u',
            $html
        );

        $this->assertMatchesRegularExpression(
            '/<input\b[^>]*type="hidden"[^>]*name="genre"[^>]*value="action"[^>]*>/u',
            $html
        );

        $this->assertMatchesRegularExpression(
            '/<input\b[^>]*type="hidden"[^>]*name="status"[^>]*value="completed"[^>]*>/u',
            $html
        );

        $response->assertSee(
            route('catalog.index', [
                'search' => 'Naruto',
            ])
        );

        $response->assertSee(
            route('catalog.index', [
                'genre' => 'action',
                'status' => 'completed',
            ])
        );
    }

    /**
     * 22. Guest can use catalog filters.
     */
    public function test_guest_can_filter_catalog(): void
    {
        $this->assertGuest();

        $this->assertCatalogResults(
            ['genre' => 'action'],
            [
                $this->naruto,
                $this->onePiece,
                $this->soloLeveling,
            ]
        );
    }

    /**
     * 23. Reader can use catalog filters.
     */
    public function test_reader_can_filter_catalog(): void
    {
        $role = Role::where('slug', 'reader')
            ->firstOrFail();

        $user = User::factory()->create([
            'role_id' => $role->id,
        ]);

        $this->actingAs($user);

        $this->assertCatalogResults(
            ['status' => 'completed'],
            [
                $this->naruto,
                $this->deathNote,
            ]
        );
    }

    /**
     * 24. Administrator can use catalog filters.
     */
    public function test_admin_can_filter_catalog(): void
    {
        $role = Role::where('slug', 'admin')
            ->firstOrFail();

        $user = User::factory()->create([
            'role_id' => $role->id,
        ]);

        $this->actingAs($user);

        $this->assertCatalogResults(
            [
                'genre' => 'action',
                'status' => 'completed',
            ],
            [$this->naruto]
        );
    }

    /**
     * 25. Home categories link to filtered catalog.
     */
    public function test_home_categories_link_to_filtered_catalog(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();

        $response->assertSee(
            route('catalog.index', [
                'genre' => 'action',
            ])
        );

        $response->assertSee(
            route('catalog.index', [
                'genre' => 'romance',
            ])
        );

        $response->assertSee(
            route('catalog.index', [
                'genre' => 'horror',
            ])
        );

        $response->assertSee(
            'Открыть жанр: Экшен'
        );

        $this->assertCatalogResults(
            ['genre' => 'action'],
            [
                $this->naruto,
                $this->onePiece,
                $this->soloLeveling,
            ]
        );
    }
}
