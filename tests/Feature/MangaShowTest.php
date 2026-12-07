<?php

namespace Tests\Feature;

use App\Models\Chapter;
use App\Models\Manga;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MangaShowTest extends TestCase
{
    use RefreshDatabase;

    public function test_reviews_are_rendered_once_regardless_of_chapter_count(): void
    {
        $manga = Manga::create([
            'title' => 'История с главами',
            'slug' => 'istoriya-s-glavami',
            'description' => 'Описание',
            'type' => 'manga',
            'status' => 'ongoing',
            'views' => 0,
        ]);

        Chapter::create([
            'manga_id' => $manga->id,
            'number' => 1,
            'title' => 'Начало',
        ]);

        Chapter::create([
            'manga_id' => $manga->id,
            'number' => 2,
            'title' => 'Продолжение',
        ]);

        $reader = User::factory()->create();

        Review::create([
            'user_id' => $reader->id,
            'manga_id' => $manga->id,
            'rating' => 5,
            'comment' => 'Очень понравилось.',
        ]);

        $response = $this->get(
            route('manga.show', ['manga' => $manga->slug])
        );

        $response->assertOk();

        $this->assertSame(
            1,
            substr_count(
                $response->getContent(),
                'Что думают читатели'
            )
        );
    }
}
