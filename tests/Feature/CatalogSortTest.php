<?php

namespace Tests\Feature;

use App\Models\Genre;
use App\Models\Manga;
use App\Models\Review;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class CatalogSortTest extends TestCase
{
    use RefreshDatabase;

    private Manga $alpha;
    private Manga $beta;
    private Manga $gamma;
    private Manga $delta;
    private Manga $omega;

    private Genre $action;
    private Genre $fantasy;

    /*
    |--------------------------------------------------------------------------
    | Prepare test data
    |--------------------------------------------------------------------------
    */

    protected function setUp(): void
    {
        parent::setUp();

        $this->action = Genre::create([
            'name' => 'Экшен',
            'slug' => 'action',
        ]);

        $this->fantasy = Genre::create([
            'name' => 'Фэнтези',
            'slug' => 'fantasy',
        ]);

        $this->alpha = $this->createManga(
            'Альфа',
            'alpha',
            'ongoing',
            100,
            '2026-01-01',
            '2026-02-05'
        );

        $this->beta = $this->createManga(
            'Бета',
            'beta',
            'completed',
            500,
            '2026-01-02',
            '2026-02-01'
        );

        $this->gamma = $this->createManga(
            'Гамма',
            'gamma',
            'ongoing',
            300,
            '2026-01-03',
            '2026-02-04'
        );

        $this->delta = $this->createManga(
            'Дельта',
            'delta',
            'completed',
            200,
            '2026-01-04',
            '2026-02-02'
        );

        $this->omega = $this->createManga(
            'Омега',
            'omega',
            'hiatus',
            400,
            '2026-01-05',
            '2026-02-03'
        );

        /*
        |--------------------------------------------------------------------------
        | Attach genres
        |--------------------------------------------------------------------------
        */

        $this->alpha->genres()->attach(
            $this->action->id
        );

        $this->beta->genres()->attach(
            $this->action->id
        );

        $this->gamma->genres()->attach(
            $this->fantasy->id
        );

        $this->delta->genres()->attach([
            $this->action->id,
            $this->fantasy->id,
        ]);

        $this->omega->genres()->attach(
            $this->fantasy->id
        );

        /*
        |--------------------------------------------------------------------------
        | Create test users
        |--------------------------------------------------------------------------
        */

        $readerRole = Role::query()
            ->where('slug', 'reader')
            ->firstOrFail();

        $firstUser = User::factory()->create([
            'role_id' => $readerRole->id,
        ]);

        $secondUser = User::factory()->create([
            'role_id' => $readerRole->id,
        ]);

        /*
        |--------------------------------------------------------------------------
        | Create manga reviews
        |--------------------------------------------------------------------------
        */

        $this->createReview(
            $firstUser,
            $this->alpha,
            4
        );

        $this->createReview(
            $secondUser,
            $this->alpha,
            2
        );

        $this->createReview(
            $firstUser,
            $this->beta,
            5
        );

        $this->createReview(
            $secondUser,
            $this->beta,
            5
        );

        $this->createReview(
            $firstUser,
            $this->gamma,
            4
        );

        $this->createReview(
            $secondUser,
            $this->gamma,
            5
        );

        $this->createReview(
            $firstUser,
            $this->delta,
            2
        );

        // Omega intentionally has no reviews.
    }

    /*
    |--------------------------------------------------------------------------
    | Helper methods
    |--------------------------------------------------------------------------
    */

    private function createManga(
        string $title,
        string $slug,
        string $status,
        int $views,
        string $createdAt,
        string $updatedAt
    ): Manga {
        $manga = new Manga([
            'title' => $title,
            'slug' => $slug,
            'description' => 'Тестовое произведение',
            'cover' => null,
            'type' => 'manga',
            'status' => $status,
            'views' => $views,
        ]);

        $manga->created_at = $createdAt . ' 12:00:00';

        $manga->updated_at = $updatedAt . ' 12:00:00';

        $manga->save();

        return $manga;
    }

    private function createReview(
        User $user,
        Manga $manga,
        int $rating
    ): Review {
        return Review::create([
            'user_id' => $user->id,
            'manga_id' => $manga->id,
            'rating' => $rating,
            'comment' => 'Тестовая оценка',
        ]);
    }

    private function assertMangaOrder(
        TestResponse $response,
        array $expectedManga
    ): void {
        $response
            ->assertOk()
            ->assertViewIs('catalog.index');

        $expectedIds = array_map(
            fn (Manga $manga) => $manga->id,
            $expectedManga
        );

        $response->assertViewHas(
            'manga',
            function ($manga) use ($expectedIds) {
                return $manga
                        ->pluck('id')
                        ->values()
                        ->all() === $expectedIds;
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Basic sorting tests
    |--------------------------------------------------------------------------
    */

    public function test_default_sorting_is_newest(): void
    {
        $response = $this->get(
            route('catalog.index')
        );

        $response->assertViewHas(
            'sort',
            'newest'
        );

        $this->assertMangaOrder($response, [
            $this->omega,
            $this->delta,
            $this->gamma,
            $this->beta,
            $this->alpha,
        ]);
    }

    public function test_manga_can_be_sorted_by_newest(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'sort' => 'newest',
            ])
        );

        $this->assertMangaOrder($response, [
            $this->omega,
            $this->delta,
            $this->gamma,
            $this->beta,
            $this->alpha,
        ]);
    }

    public function test_manga_can_be_sorted_by_oldest(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'sort' => 'oldest',
            ])
        );

        $this->assertMangaOrder($response, [
            $this->alpha,
            $this->beta,
            $this->gamma,
            $this->delta,
            $this->omega,
        ]);
    }

    public function test_manga_can_be_sorted_by_title_ascending(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'sort' => 'title_asc',
            ])
        );

        $this->assertMangaOrder($response, [
            $this->alpha,
            $this->beta,
            $this->gamma,
            $this->delta,
            $this->omega,
        ]);
    }

    public function test_manga_can_be_sorted_by_title_descending(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'sort' => 'title_desc',
            ])
        );

        $this->assertMangaOrder($response, [
            $this->omega,
            $this->delta,
            $this->gamma,
            $this->beta,
            $this->alpha,
        ]);
    }

    public function test_manga_can_be_sorted_by_rating(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'sort' => 'rating',
            ])
        );

        $this->assertMangaOrder($response, [
            $this->beta,
            $this->gamma,
            $this->alpha,
            $this->delta,
            $this->omega,
        ]);
    }

    public function test_manga_can_be_sorted_by_popularity(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'sort' => 'popular',
            ])
        );

        $this->assertMangaOrder($response, [
            $this->beta,
            $this->omega,
            $this->gamma,
            $this->delta,
            $this->alpha,
        ]);
    }

    public function test_manga_can_be_sorted_by_update_date(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'sort' => 'updated',
            ])
        );

        $this->assertMangaOrder($response, [
            $this->alpha,
            $this->gamma,
            $this->omega,
            $this->delta,
            $this->beta,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Rating and stable sorting tests
    |--------------------------------------------------------------------------
    */

    public function test_average_rating_is_calculated_correctly(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'sort' => 'rating',
            ])
        );

        $response->assertOk();

        $response->assertViewHas(
            'manga',
            function ($manga) {
                $items = $manga->keyBy('id');

                return
                    (float) $items[$this->alpha->id]
                        ->reviews_avg_rating === 3.0
                    &&
                    (float) $items[$this->beta->id]
                        ->reviews_avg_rating === 5.0
                    &&
                    (float) $items[$this->gamma->id]
                        ->reviews_avg_rating === 4.5
                    &&
                    (float) $items[$this->delta->id]
                        ->reviews_avg_rating === 2.0
                    &&
                    $items[$this->omega->id]
                        ->reviews_avg_rating === null;
            }
        );
    }

    public function test_manga_without_reviews_is_sorted_last(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'sort' => 'rating',
            ])
        );

        $response->assertOk();

        $response->assertViewHas(
            'manga',
            fn ($manga) =>
                $manga->last()->id === $this->omega->id
        );
    }

    public function test_equal_views_are_sorted_by_id_descending(): void
    {
        $this->alpha->update([
            'views' => 1000,
        ]);

        $this->beta->update([
            'views' => 1000,
        ]);

        $response = $this->get(
            route('catalog.index', [
                'sort' => 'popular',
            ])
        );

        $this->assertMangaOrder($response, [
            $this->beta,
            $this->alpha,
            $this->omega,
            $this->gamma,
            $this->delta,
        ]);
    }

    public function test_equal_creation_dates_are_sorted_by_id_descending(): void
    {
        Manga::query()->update([
            'created_at' => '2026-01-01 12:00:00',
        ]);

        $response = $this->get(
            route('catalog.index', [
                'sort' => 'newest',
            ])
        );

        $this->assertMangaOrder($response, [
            $this->omega,
            $this->delta,
            $this->gamma,
            $this->beta,
            $this->alpha,
        ]);
    }

    public function test_equal_ratings_are_sorted_by_id_descending(): void
    {
        Review::query()
            ->where('manga_id', $this->gamma->id)
            ->update([
                'rating' => 5,
            ]);

        $response = $this->get(
            route('catalog.index', [
                'sort' => 'rating',
            ])
        );

        $this->assertMangaOrder($response, [
            $this->gamma,
            $this->beta,
            $this->alpha,
            $this->delta,
            $this->omega,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Sorting with search and filters
    |--------------------------------------------------------------------------
    */

    public function test_sorting_works_with_genre_filter(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'genre' => 'action',
                'sort' => 'popular',
            ])
        );

        $this->assertMangaOrder($response, [
            $this->beta,
            $this->delta,
            $this->alpha,
        ]);
    }

    public function test_sorting_works_with_status_filter(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'status' => 'completed',
                'sort' => 'title_desc',
            ])
        );

        $this->assertMangaOrder($response, [
            $this->delta,
            $this->beta,
        ]);
    }

    public function test_sorting_works_with_search(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'search' => 'а',
                'sort' => 'popular',
            ])
        );

        $this->assertMangaOrder($response, [
            $this->beta,
            $this->omega,
            $this->gamma,
            $this->delta,
            $this->alpha,
        ]);
    }

    public function test_sorting_works_with_genre_and_status(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'genre' => 'action',
                'status' => 'completed',
                'sort' => 'rating',
            ])
        );

        $this->assertMangaOrder($response, [
            $this->beta,
            $this->delta,
        ]);
    }

    public function test_sorting_works_with_all_parameters(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'search' => 'а',
                'genre' => 'action',
                'status' => 'completed',
                'sort' => 'title_desc',
            ])
        );

        $this->assertMangaOrder($response, [
            $this->delta,
            $this->beta,
        ]);

        $response
            ->assertViewHas('search', 'а')
            ->assertViewHas('genre', 'action')
            ->assertViewHas('status', 'completed')
            ->assertViewHas('sort', 'title_desc');
    }

    /*
    |--------------------------------------------------------------------------
    | Invalid sorting parameters
    |--------------------------------------------------------------------------
    */

    public function test_invalid_sorting_uses_default_order(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'sort' => 'invalid',
            ])
        );

        $response
            ->assertViewHas('sort', 'newest')
            ->assertViewHas(
                'sortError',
                'Выбран некорректный вариант сортировки.'
            )
            ->assertSee(
                'Выбран некорректный вариант сортировки.'
            );

        $this->assertMangaOrder($response, [
            $this->omega,
            $this->delta,
            $this->gamma,
            $this->beta,
            $this->alpha,
        ]);
    }

    public function test_array_sorting_parameter_is_rejected(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'sort' => ['rating'],
            ])
        );

        $response
            ->assertOk()
            ->assertViewHas('sort', 'newest')
            ->assertViewHas(
                'sortError',
                'Выбран некорректный вариант сортировки.'
            );
    }

    public function test_empty_sorting_uses_default_without_error(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'sort' => '',
            ])
        );

        $response
            ->assertOk()
            ->assertViewHas('sort', 'newest')
            ->assertViewHas(
                'sortError',
                fn ($error) => $error === null
            );

        $this->assertMangaOrder($response, [
            $this->omega,
            $this->delta,
            $this->gamma,
            $this->beta,
            $this->alpha,
        ]);
    }

    public function test_sql_injection_in_sorting_is_rejected(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'sort' => 'title DESC; DROP TABLE manga; --',
            ])
        );

        $response
            ->assertOk()
            ->assertViewHas('sort', 'newest')
            ->assertViewHas(
                'sortError',
                'Выбран некорректный вариант сортировки.'
            );

        $this->assertDatabaseCount(
            'manga',
            5
        );
    }

    public function test_invalid_sorting_preserves_valid_filters(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'genre' => 'action',
                'status' => 'completed',
                'sort' => 'invalid',
            ])
        );

        $response
            ->assertViewHas('genre', 'action')
            ->assertViewHas('status', 'completed')
            ->assertViewHas('sort', 'newest');

        $this->assertMangaOrder($response, [
            $this->delta,
            $this->beta,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Sorting interface tests
    |--------------------------------------------------------------------------
    */

    public function test_all_seven_sorting_options_are_available(): void
    {
        $response = $this->get(
            route('catalog.index')
        );

        $response
            ->assertOk()
            ->assertViewHas(
                'sortOptions',
                function ($options) {
                    return array_keys($options) === [
                            'newest',
                            'oldest',
                            'title_asc',
                            'title_desc',
                            'rating',
                            'popular',
                            'updated',
                        ];
                }
            )
            ->assertSee('Сначала новые')
            ->assertSee('Сначала старые')
            ->assertSee('Название (А → Я)')
            ->assertSee('Название (Я → А)')
            ->assertSee('По рейтингу')
            ->assertSee('По популярности')
            ->assertSee('Недавно обновлённые');
    }

    public function test_selected_sorting_is_preserved_in_select(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'sort' => 'rating',
            ])
        );

        $response
            ->assertOk()
            ->assertViewHas('sort', 'rating')
            ->assertSee('catalog-sort-summary')
            ->assertSee('Сбросить сортировку');

        $this->assertMatchesRegularExpression(
            '/<option\b[^>]*\bvalue="rating"[^>]*\bselected\b[^>]*>/u',
            $response->getContent()
        );
    }

    public function test_header_search_preserves_selected_sorting(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'sort' => 'popular',
            ])
        );

        $response->assertOk();

        $this->assertMatchesRegularExpression(
            '/<input\b[^>]*\btype="hidden"[^>]*\bname="sort"[^>]*\bvalue="popular"[^>]*>/u',
            $response->getContent()
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Access control tests
    |--------------------------------------------------------------------------
    */

    public function test_guest_can_use_sorting(): void
    {
        $response = $this->get(
            route('catalog.index', [
                'sort' => 'rating',
            ])
        );

        $this->assertGuest();

        $this->assertMangaOrder($response, [
            $this->beta,
            $this->gamma,
            $this->alpha,
            $this->delta,
            $this->omega,
        ]);
    }

    public function test_reader_can_use_sorting(): void
    {
        $role = Role::query()
            ->where('slug', 'reader')
            ->firstOrFail();

        $user = User::factory()->create([
            'role_id' => $role->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(
                route('catalog.index', [
                    'sort' => 'popular',
                ])
            );

        $this->assertMangaOrder($response, [
            $this->beta,
            $this->omega,
            $this->gamma,
            $this->delta,
            $this->alpha,
        ]);
    }

    public function test_admin_can_use_sorting(): void
    {
        $role = Role::query()
            ->where('slug', 'admin')
            ->firstOrFail();

        $user = User::factory()->create([
            'role_id' => $role->id,
        ]);

        $response = $this
            ->actingAs($user)
            ->get(
                route('catalog.index', [
                    'sort' => 'oldest',
                ])
            );

        $this->assertMangaOrder($response, [
            $this->alpha,
            $this->beta,
            $this->gamma,
            $this->delta,
            $this->omega,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Empty catalog test
    |--------------------------------------------------------------------------
    */

    public function test_sorting_handles_empty_catalog(): void
    {
        Manga::query()->delete();

        $response = $this->get(
            route('catalog.index', [
                'sort' => 'rating',
            ])
        );

        $response
            ->assertOk()
            ->assertSee('Манга не найдена')
            ->assertSee('Найдено произведений: 0')
            ->assertViewHas(
                'manga',
                fn ($manga) => $manga->isEmpty()
            );

        $this->assertDatabaseCount(
            'manga',
            0
        );
    }
}
