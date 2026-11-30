<?php

namespace Tests\Feature;

use App\Models\Manga;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MangaSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createManga('Наруто', 'naruto');
        $this->createManga('Атака титанов', 'attack-on-titan');
        $this->createManga('Ван-Пис', 'one-piece');
    }

    private function createManga(
        string $title,
        string $slug
    ): Manga {
        return Manga::create([
            'title' => $title,
            'slug' => $slug,
            'description' => 'Тестовое произведение',
            'cover' => null,
            'type' => 'manga',
            'status' => 'ongoing',
            'views' => 0,
        ]);
    }

    private function assertSearchResult(
        string $search,
        string $expectedTitle
    ): void {
        $response = $this->get(route('catalog.index', [
            'search' => $search,
        ]));

        $response->assertOk();

        $response->assertViewHas(
            'manga',
            fn ($items) =>
                $items->count() === 1
                && $items->first()->title === $expectedTitle
        );
    }

    // 1. Full Russian title.

    public function test_search_by_full_title(): void
    {
        $this->assertSearchResult('Наруто', 'Наруто');
    }

    // 2. Partial title.

    public function test_search_by_partial_title(): void
    {
        $this->assertSearchResult('титан', 'Атака титанов');
    }

    // 3. Case insensitive search.

    public function test_search_is_case_insensitive(): void
    {
        $this->assertSearchResult('НАРУТО', 'Наруто');
    }

    // 4. Whitespace trimming.

    public function test_search_trims_whitespace(): void
    {
        $this->assertSearchResult('   Наруто   ', 'Наруто');
    }

    // 5. Empty search.

    public function test_empty_search_returns_all_manga(): void
    {
        foreach (['', '   '] as $search) {
            $response = $this->get(route('catalog.index', [
                'search' => $search,
            ]));

            $response->assertOk();

            $response->assertViewHas('search', '');

            $response->assertViewHas(
                'manga',
                fn ($items) => $items->count() === 3
            );
        }
    }

    // 6. No results.

    public function test_search_handles_no_results(): void
    {
        $response = $this->get(route('catalog.index', [
            'search' => 'zzznomanga999',
        ]));

        $response->assertOk();

        $response->assertSee('Манга не найдена');

        $response->assertSee(
            'Попробуйте изменить поисковый запрос.'
        );

        $response->assertSee(
            'Показать все произведения'
        );

        $response->assertViewHas(
            'manga',
            fn ($items) => $items->isEmpty()
        );
    }

    // 7. Preserve search query.

    public function test_search_query_is_preserved(): void
    {
        $response = $this->get(route('catalog.index', [
            'search' => 'Наруто',
        ]));

        $response->assertOk();

        $response->assertViewHas('search', 'Наруто');

        $response->assertSee(
            'value="Наруто"',
            false
        );

        $response->assertSee('Сбросить поиск');
    }

    // 8. Results count.

    public function test_search_displays_results_count(): void
    {
        $this->createManga(
            'Наруто: продолжение',
            'naruto-sequel'
        );

        $response = $this->get(route('catalog.index', [
            'search' => 'Наруто',
        ]));

        $response->assertOk();

        $response->assertSee('Результаты поиска');

        $response->assertSee(
            'Найдено произведений: 2'
        );

        $response->assertViewHas(
            'manga',
            fn ($items) => $items->count() === 2
        );
    }

    // 9. Guest access.

    public function test_guest_can_search_manga(): void
    {
        $this->assertGuest();

        $this->assertSearchResult('Наруто', 'Наруто');
    }

    // 10. Reader access.

    public function test_reader_can_search_manga(): void
    {
        $role = Role::where('slug', 'reader')
            ->firstOrFail();

        $user = User::factory()->create([
            'role_id' => $role->id,
        ]);

        $this->actingAs($user);

        $this->assertSearchResult('Наруто', 'Наруто');
    }

    // 11. Admin access.

    public function test_admin_can_search_manga(): void
    {
        $role = Role::where('slug', 'admin')
            ->firstOrFail();

        $user = User::factory()->create([
            'role_id' => $role->id,
        ]);

        $this->actingAs($user);

        $this->assertSearchResult('Наруто', 'Наруто');
    }

    // 12. Search length validation.

    public function test_search_rejects_long_query(): void
    {
        $response = $this->get(route('catalog.index', [
            'search' => str_repeat('а', 101),
        ]));

        $response->assertOk();

        $response->assertSee(
            'Поисковый запрос не должен превышать 100 символов.'
        );

        $response->assertViewHas(
            'manga',
            fn ($items) => $items->isEmpty()
        );

        $response->assertViewHas('search', '');
    }

    // 13. Invalid array parameter.

    public function test_search_rejects_array_query(): void
    {
        $response = $this->get(route('catalog.index', [
            'search' => ['Наруто'],
        ]));

        $response->assertOk();

        $response->assertSee(
            'Некорректный поисковый запрос.'
        );

        $response->assertViewHas(
            'manga',
            fn ($items) => $items->isEmpty()
        );
    }

    // 14. SQL injection protection.

    public function test_search_treats_sql_as_plain_text(): void
    {
        $response = $this->get(route('catalog.index', [
            'search' => "' OR 1=1 --",
        ]));

        $response->assertOk();

        $response->assertViewHas(
            'manga',
            fn ($items) => $items->isEmpty()
        );

        $this->assertDatabaseCount('manga', 3);
    }

    // 15. SQL LIKE wildcard escaping.

    public function test_search_escapes_like_wildcards(): void
    {
        $this->createManga(
            '100% Hero',
            'percent-hero'
        );

        $this->createManga(
            'Hero_Name',
            'underscore-hero'
        );

        $this->createManga(
            'Hero!',
            'exclamation-hero'
        );

        $this->assertSearchResult('%', '100% Hero');
        $this->assertSearchResult('_', 'Hero_Name');
        $this->assertSearchResult('!', 'Hero!');
    }

    // 16. English slug.

    public function test_search_by_english_slug(): void
    {
        $this->assertSearchResult('Naruto', 'Наруто');
    }

    // 17. English title with spaces.

    public function test_search_by_english_title_with_spaces(): void
    {
        $this->assertSearchResult('One Piece', 'Ван-Пис');
    }

    // 18. Hyphenated slug.

    public function test_search_by_hyphenated_slug(): void
    {
        $this->assertSearchResult(
            'attack-on-titan',
            'Атака титанов'
        );
    }

    // 19. Uppercase English title.

    public function test_search_by_uppercase_english_title(): void
    {
        $this->assertSearchResult(
            'ATTACK ON TITAN',
            'Атака титанов'
        );
    }

    // 20. Multiple spaces.

    public function test_search_normalizes_multiple_spaces(): void
    {
        $this->assertSearchResult(
            'One    Piece',
            'Ван-Пис'
        );
    }
}
