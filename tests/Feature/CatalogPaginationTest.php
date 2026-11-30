<?php

namespace Tests\Feature;

use App\Models\Genre;
use App\Models\Manga;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class CatalogPaginationTest extends TestCase
{
    use RefreshDatabase;

    private const PER_PAGE = 12;

    /**
     * Create manga records for pagination tests.
     */
    private function createManga(
        int $count = 30
    ): void {
        for ($i = 1; $i <= $count; $i++) {
            Manga::create([
                'title' => sprintf('Манга %02d', $i),
                'slug' => sprintf('test-manga-%02d', $i),
                'description' => 'Тестовое произведение',
                'type' => 'manga',
                'status' => 'ongoing',
                'release_year' => 2025,
                'views' => $i * 100,
            ]);
        }
    }

    /**
     * Create manga with different genres and statuses.
     */
    private function createFilteredManga(): void
    {
        $action = Genre::create([
            'name' => 'Экшен',
            'slug' => 'action',
        ]);

        $fantasy = Genre::create([
            'name' => 'Фэнтези',
            'slug' => 'fantasy',
        ]);

        for ($i = 1; $i <= 40; $i++) {
            $manga = Manga::create([
                'title' => sprintf('Манга %02d', $i),
                'slug' => sprintf('test-manga-%02d', $i),
                'description' => 'Тестовое произведение',
                'type' => 'manga',
                'status' => $i <= 30
                    ? 'ongoing'
                    : 'completed',
                'release_year' => 2025,
                'views' => $i * 100,
            ]);

            $manga->genres()->attach(
                $i <= 25
                    ? $action->id
                    : $fantasy->id
            );
        }
    }

    /**
     * Get paginator from the catalog response.
     */
    private function paginator(
        array $parameters = []
    ): LengthAwarePaginator {
        $response = $this->get(
            route('catalog.index', $parameters)
        );

        $response
            ->assertOk()
            ->assertViewIs('catalog.index')
            ->assertViewHas('manga');

        $paginator = $response->viewData('manga');

        $this->assertInstanceOf(
            LengthAwarePaginator::class,
            $paginator
        );

        return $paginator;
    }

    /**
     * 01. Catalog uses Laravel paginator.
     */
    public function test_catalog_uses_paginator(): void
    {
        $this->createManga();

        $paginator = $this->paginator();

        $this->assertInstanceOf(
            LengthAwarePaginator::class,
            $paginator
        );
    }

    /**
     * 02. Default page contains 12 manga.
     */
    public function test_default_page_size(): void
    {
        $this->createManga();

        $paginator = $this->paginator();

        $this->assertSame(
            self::PER_PAGE,
            $paginator->perPage()
        );

        $this->assertCount(
            self::PER_PAGE,
            $paginator->items()
        );
    }

    /**
     * 03. Total includes all matching manga.
     */
    public function test_total_manga_count(): void
    {
        $this->createManga(30);

        $paginator = $this->paginator();

        $this->assertSame(30, $paginator->total());
    }

    /**
     * 04. Default page is the first page.
     */
    public function test_default_current_page(): void
    {
        $this->createManga();

        $paginator = $this->paginator();

        $this->assertSame(1, $paginator->currentPage());
    }

    /**
     * 05. Second page is available.
     */
    public function test_second_page(): void
    {
        $this->createManga();

        $paginator = $this->paginator([
            'page' => 2,
        ]);

        $this->assertSame(2, $paginator->currentPage());

        $this->assertCount(
            12,
            $paginator->items()
        );
    }

    /**
     * 06. Last page contains remaining manga.
     */
    public function test_last_page_contains_remaining_items(): void
    {
        $this->createManga(30);

        $paginator = $this->paginator([
            'page' => 3,
        ]);

        $this->assertSame(3, $paginator->currentPage());

        $this->assertCount(
            6,
            $paginator->items()
        );
    }

    /**
     * 07. Last page number is calculated correctly.
     */
    public function test_last_page_number(): void
    {
        $this->createManga(30);

        $paginator = $this->paginator();

        $this->assertSame(3, $paginator->lastPage());
    }

    /**
     * 08. Pages do not contain duplicate manga.
     */
    public function test_pages_do_not_contain_duplicates(): void
    {
        $this->createManga();

        $firstPage = $this->paginator([
            'page' => 1,
        ]);

        $secondPage = $this->paginator([
            'page' => 2,
        ]);

        $firstIds = $firstPage
            ->getCollection()
            ->pluck('id')
            ->all();

        $secondIds = $secondPage
            ->getCollection()
            ->pluck('id')
            ->all();

        $this->assertEmpty(
            array_intersect($firstIds, $secondIds)
        );
    }

    /**
     * 09. All manga are accessible across pages.
     */
    public function test_all_manga_are_accessible(): void
    {
        $this->createManga(30);

        $ids = [];

        for ($page = 1; $page <= 3; $page++) {
            $paginator = $this->paginator([
                'page' => $page,
            ]);

            $ids = array_merge(
                $ids,
                $paginator
                    ->getCollection()
                    ->pluck('id')
                    ->all()
            );
        }

        $this->assertCount(30, $ids);

        $this->assertCount(
            30,
            array_unique($ids)
        );

        $this->assertEqualsCanonicalizing(
            Manga::query()->pluck('id')->all(),
            $ids
        );
    }

    /**
     * 10. Empty catalog has one logical page.
     */
    public function test_empty_catalog(): void
    {
        $paginator = $this->paginator();

        $this->assertSame(0, $paginator->total());
        $this->assertSame(1, $paginator->currentPage());
        $this->assertSame(1, $paginator->lastPage());
        $this->assertCount(0, $paginator->items());
    }

    /**
     * 11. Small catalog does not need multiple pages.
     */
    public function test_small_catalog(): void
    {
        $this->createManga(6);

        $paginator = $this->paginator();

        $this->assertSame(6, $paginator->total());
        $this->assertSame(1, $paginator->lastPage());
        $this->assertFalse($paginator->hasPages());
    }

    /**
     * 12. Exactly 12 manga fit on one page.
     */
    public function test_exact_page_size(): void
    {
        $this->createManga(12);

        $paginator = $this->paginator();

        $this->assertSame(12, $paginator->total());
        $this->assertSame(1, $paginator->lastPage());
        $this->assertFalse($paginator->hasPages());
    }

    /**
     * 13. Thirteenth manga creates a second page.
     */
    public function test_page_size_plus_one(): void
    {
        $this->createManga(13);

        $paginator = $this->paginator([
            'page' => 2,
        ]);

        $this->assertSame(2, $paginator->lastPage());
        $this->assertCount(1, $paginator->items());
    }

    /**
     * 14. Zero page falls back to page one.
     */
    public function test_zero_page(): void
    {
        $this->createManga();

        $paginator = $this->paginator([
            'page' => 0,
        ]);

        $this->assertSame(1, $paginator->currentPage());
    }

    /**
     * 15. Negative page falls back to page one.
     */
    public function test_negative_page(): void
    {
        $this->createManga();

        $paginator = $this->paginator([
            'page' => -5,
        ]);

        $this->assertSame(1, $paginator->currentPage());
    }

    /**
     * 16. Text page is rejected.
     */
    public function test_text_page(): void
    {
        $this->createManga();

        $response = $this->get(
            route('catalog.index', [
                'page' => 'abc',
            ])
        );

        $response
            ->assertOk()
            ->assertViewHas(
                'pageError',
                'Указан некорректный номер страницы.'
            );

        $this->assertSame(
            1,
            $response
                ->viewData('manga')
                ->currentPage()
        );
    }

    /**
     * 17. Decimal page is rejected.
     */
    public function test_decimal_page(): void
    {
        $this->createManga();

        $paginator = $this->paginator([
            'page' => '2.5',
        ]);

        $this->assertSame(1, $paginator->currentPage());
    }

    /**
     * 18. Array page is rejected.
     */
    public function test_array_page(): void
    {
        $this->createManga();

        $paginator = $this->paginator([
            'page' => [1, 2],
        ]);

        $this->assertSame(1, $paginator->currentPage());
    }

    /**
     * 19. Page outside range uses the last page.
     */
    public function test_page_outside_available_range(): void
    {
        $this->createManga(30);

        $response = $this->get(
            route('catalog.index', [
                'page' => 999,
            ])
        );

        $response
            ->assertOk()
            ->assertViewHas(
                'pageError',
                'Запрошенная страница не существует. '
                . 'Показана последняя доступная страница.'
            );

        $paginator = $response->viewData('manga');

        $this->assertSame(3, $paginator->currentPage());
        $this->assertCount(6, $paginator->items());
    }

    /**
     * 20. Empty page parameter uses page one.
     */
    public function test_empty_page_parameter(): void
    {
        $this->createManga();

        $paginator = $this->paginator([
            'page' => '',
        ]);

        $this->assertSame(1, $paginator->currentPage());
    }

    /**
     * 21. Search results are paginated.
     */
    public function test_search_results_are_paginated(): void
    {
        $this->createManga(30);

        Manga::create([
            'title' => 'Другое произведение',
            'slug' => 'other-manga',
            'type' => 'manga',
            'status' => 'ongoing',
        ]);

        $paginator = $this->paginator([
            'search' => 'Манга',
            'page' => 2,
        ]);

        $this->assertSame(30, $paginator->total());
        $this->assertSame(2, $paginator->currentPage());
        $this->assertCount(12, $paginator->items());

        foreach ($paginator->items() as $manga) {
            $this->assertStringContainsString(
                'Манга',
                $manga->title
            );
        }
    }

    /**
     * 22. Genre filter works with pagination.
     */
    public function test_genre_filter_with_pagination(): void
    {
        $this->createFilteredManga();

        $paginator = $this->paginator([
            'genre' => 'action',
            'page' => 3,
        ]);

        $this->assertSame(25, $paginator->total());
        $this->assertSame(3, $paginator->lastPage());
        $this->assertCount(1, $paginator->items());

        foreach ($paginator->items() as $manga) {
            $this->assertTrue(
                $manga->genres->contains(
                    'slug',
                    'action'
                )
            );
        }
    }

    /**
     * 23. Status filter works with pagination.
     */
    public function test_status_filter_with_pagination(): void
    {
        $this->createFilteredManga();

        $paginator = $this->paginator([
            'status' => 'ongoing',
            'page' => 2,
        ]);

        $this->assertSame(30, $paginator->total());

        $this->assertCount(12, $paginator->items());

        foreach ($paginator->items() as $manga) {
            $this->assertSame(
                'ongoing',
                $manga->status
            );
        }
    }

    /**
     * 24. Sorting works across page boundaries.
     */
    public function test_sorting_with_pagination(): void
    {
        $this->createManga(30);

        $firstPage = $this->paginator([
            'sort' => 'popular',
            'page' => 1,
        ]);

        $secondPage = $this->paginator([
            'sort' => 'popular',
            'page' => 2,
        ]);

        $this->assertEquals(
            3000,
            $firstPage->getCollection()->first()->views
        );

        $this->assertEquals(
            1900,
            $firstPage->getCollection()->last()->views
        );

        $this->assertEquals(
            1800,
            $secondPage->getCollection()->first()->views
        );

        $this->assertEquals(
            700,
            $secondPage->getCollection()->last()->views
        );
    }

    /**
     * 25. Search, filters and sorting work together.
     */
    public function test_combined_catalog_parameters(): void
    {
        $this->createFilteredManga();

        $paginator = $this->paginator([
            'search' => 'Манга',
            'genre' => 'action',
            'status' => 'ongoing',
            'sort' => 'popular',
            'page' => 2,
        ]);

        $this->assertSame(25, $paginator->total());
        $this->assertSame(2, $paginator->currentPage());
        $this->assertCount(12, $paginator->items());

        $this->assertEquals(
            1300,
            $paginator->getCollection()->first()->views
        );

        foreach ($paginator->items() as $manga) {
            $this->assertSame(
                'ongoing',
                $manga->status
            );

            $this->assertTrue(
                $manga->genres->contains(
                    'slug',
                    'action'
                )
            );

            $this->assertStringContainsString(
                'Манга',
                $manga->title
            );
        }
    }

    /**
     * 26. Pagination links preserve catalog parameters.
     */
    public function test_pagination_preserves_parameters(): void
    {
        $this->createFilteredManga();

        $paginator = $this->paginator([
            'search' => 'Манга',
            'genre' => 'action',
            'status' => 'ongoing',
            'sort' => 'popular',
            'page' => 1,
        ]);

        $url = $paginator->url(2);

        parse_str(
            parse_url($url, PHP_URL_QUERY) ?? '',
            $parameters
        );

        $this->assertSame(
            'Манга',
            $parameters['search']
        );

        $this->assertSame(
            'action',
            $parameters['genre']
        );

        $this->assertSame(
            'ongoing',
            $parameters['status']
        );

        $this->assertSame(
            'popular',
            $parameters['sort']
        );

        $this->assertSame(
            '2',
            $parameters['page']
        );
    }

    /**
     * 27. Unknown parameters are not preserved.
     */
    public function test_unknown_parameters_are_not_preserved(): void
    {
        $this->createManga();

        $paginator = $this->paginator([
            'unknown' => 'test',
            'sort' => 'newest',
        ]);

        parse_str(
            parse_url(
                $paginator->url(2),
                PHP_URL_QUERY
            ) ?? '',
            $parameters
        );

        $this->assertArrayNotHasKey(
            'unknown',
            $parameters
        );

        $this->assertArrayNotHasKey(
            'sort',
            $parameters
        );

        $this->assertSame(
            '2',
            $parameters['page']
        );
    }

    /**
     * 28. Guest can access paginated catalog.
     */
    public function test_guest_can_access_pagination(): void
    {
        $this->createManga();

        $this->assertGuest();

        $paginator = $this->paginator([
            'page' => 2,
        ]);

        $this->assertSame(2, $paginator->currentPage());
    }

    /**
     * 29. Reader can access paginated catalog.
     */
    public function test_reader_can_access_pagination(): void
    {
        $this->createManga();

        $role = Role::query()
            ->where('slug', 'reader')
            ->firstOrFail();

        $user = User::factory()->create([
            'role_id' => $role->id,
        ]);

        $this->actingAs($user);

        $paginator = $this->paginator([
            'page' => 2,
        ]);

        $this->assertSame(2, $paginator->currentPage());

        $this->assertAuthenticatedAs($user);
    }

    /**
     * 30. Administrator can access paginated catalog.
     */
    public function test_admin_can_access_pagination(): void
    {
        $this->createManga();

        $role = Role::query()
            ->where('slug', 'admin')
            ->firstOrFail();

        $user = User::factory()->create([
            'role_id' => $role->id,
        ]);

        $this->actingAs($user);

        $paginator = $this->paginator([
            'page' => 3,
        ]);

        $this->assertSame(3, $paginator->currentPage());

        $this->assertAuthenticatedAs($user);
    }
}
