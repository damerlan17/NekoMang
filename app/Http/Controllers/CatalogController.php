<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Manga;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    private const PER_PAGE = 12;

    public function index(Request $request): View
    {
        /*
        |--------------------------------------------------------------------------
        | Search validation
        |--------------------------------------------------------------------------
        */

        $rawSearch = $request->query('search', '');

        $search = '';
        $searchError = null;

        if ($rawSearch !== null) {
            if (!is_string($rawSearch)) {
                $searchError = 'Некорректный поисковый запрос.';
            } else {
                $search = trim($rawSearch);

                if (mb_strlen($search) > 100) {
                    $searchError =
                        'Поисковый запрос не должен превышать 100 символов.';

                    $search = '';
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Available genres
        |--------------------------------------------------------------------------
        */

        $genres = Genre::query()
            ->orderBy('name')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Available statuses
        |--------------------------------------------------------------------------
        */

        $statuses = [
            'ongoing' => 'Выходит',
            'completed' => 'Завершено',
            'hiatus' => 'На паузе',
            'cancelled' => 'Отменено',
        ];

        /*
        |--------------------------------------------------------------------------
        | Filter validation
        |--------------------------------------------------------------------------
        */

        $rawGenre = $request->query('genre');

        $rawStatus = $request->query('status');

        $genre = '';
        $status = '';
        $filterError = null;

        if ($rawGenre !== null && $rawGenre !== '') {
            if (
                !is_string($rawGenre)
                || mb_strlen($rawGenre) > 100
                || !$genres->contains('slug', $rawGenre)
            ) {
                $filterError = 'Выбран некорректный жанр.';
            } else {
                $genre = $rawGenre;
            }
        }

        if ($rawStatus !== null && $rawStatus !== '') {
            if (
                !is_string($rawStatus)
                || !array_key_exists($rawStatus, $statuses)
            ) {
                $filterError = 'Выбран некорректный статус.';
            } else {
                $status = $rawStatus;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Available sorting options
        |--------------------------------------------------------------------------
        */

        $sortOptions = [
            'newest' => 'Сначала новые',
            'oldest' => 'Сначала старые',
            'title_asc' => 'Название (А → Я)',
            'title_desc' => 'Название (Я → А)',
            'rating' => 'По рейтингу',
            'popular' => 'По популярности',
            'updated' => 'Недавно обновлённые',
        ];

        /*
        |--------------------------------------------------------------------------
        | Sorting validation
        |--------------------------------------------------------------------------
        */

        $rawSort = $request->query('sort', 'newest');

        $sort = 'newest';
        $sortError = null;

        if ($rawSort !== null && $rawSort !== '') {
            if (
                !is_string($rawSort)
                || !array_key_exists($rawSort, $sortOptions)
            ) {
                $sortError =
                    'Выбран некорректный вариант сортировки.';
            } else {
                $sort = $rawSort;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Page validation
        |--------------------------------------------------------------------------
        */

        $rawPage = $request->query('page', '1');

        $page = 1;
        $pageError = null;

        if ($rawPage !== null && $rawPage !== '') {
            $validatedPage = is_string($rawPage)
                ? filter_var(
                    $rawPage,
                    FILTER_VALIDATE_INT,
                    [
                        'options' => [
                            'min_range' => 1,
                        ],
                    ]
                )
                : false;

            if ($validatedPage === false) {
                $pageError =
                    'Указан некорректный номер страницы.';
            } else {
                $page = $validatedPage;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Base manga query
        |--------------------------------------------------------------------------
        */

        $query = Manga::query()
            ->with('genres')
            ->withCount('chapters')
            ->withAvg('reviews', 'rating');

        /*
        |--------------------------------------------------------------------------
        | Search by title and slug
        |--------------------------------------------------------------------------
        */

        if ($searchError !== null) {
            $query->whereRaw('1 = 0');
        } elseif ($search !== '') {
            $titleSearch = $this->escapeLike($search);

            $normalizedSlug = preg_replace(
                '/\s+/u',
                '-',
                mb_strtolower($search)
            );

            $slugSearch = $this->escapeLike(
                $normalizedSlug
            );

            $query->where(
                function ($searchQuery) use (
                    $titleSearch,
                    $slugSearch
                ) {
                    $searchQuery
                        ->whereRaw(
                            "title LIKE ? ESCAPE '!'",
                            ['%' . $titleSearch . '%']
                        )
                        ->orWhereRaw(
                            "slug LIKE ? ESCAPE '!'",
                            ['%' . $slugSearch . '%']
                        );
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Filter by genre
        |--------------------------------------------------------------------------
        */

        if ($genre !== '') {
            $query->whereHas(
                'genres',
                function ($genreQuery) use ($genre) {
                    $genreQuery->where(
                        'genres.slug',
                        $genre
                    );
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Filter by status
        |--------------------------------------------------------------------------
        */

        if ($status !== '') {
            $query->where(
                'manga.status',
                $status
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Handle invalid filters
        |--------------------------------------------------------------------------
        */

        if ($filterError !== null) {
            $query->whereRaw('1 = 0');
        }

        /*
        |--------------------------------------------------------------------------
        | Apply sorting
        |--------------------------------------------------------------------------
        */

        switch ($sort) {
            case 'oldest':

                $query
                    ->orderBy('manga.created_at')
                    ->orderBy('manga.id');

                break;

            case 'title_asc':

                $query
                    ->orderBy('manga.title')
                    ->orderBy('manga.id');

                break;

            case 'title_desc':

                $query
                    ->orderByDesc('manga.title')
                    ->orderByDesc('manga.id');

                break;

            case 'rating':

                $query
                    ->orderByDesc('reviews_avg_rating')
                    ->orderByDesc('manga.id');

                break;

            case 'popular':

                $query
                    ->orderByDesc('manga.views')
                    ->orderByDesc('manga.id');

                break;

            case 'updated':

                $query
                    ->orderByDesc('manga.updated_at')
                    ->orderByDesc('manga.id');

                break;

            case 'newest':
            default:

                $query
                    ->orderByDesc('manga.created_at')
                    ->orderByDesc('manga.id');

                break;
        }

        /*
        |--------------------------------------------------------------------------
        | Count matching manga
        |--------------------------------------------------------------------------
        */

        $total = (clone $query)
            ->toBase()
            ->getCountForPagination();

        $lastPage = max(
            1,
            (int) ceil($total / self::PER_PAGE)
        );

        /*
        |--------------------------------------------------------------------------
        | Handle pages outside the available range
        |--------------------------------------------------------------------------
        */

        if ($page > $lastPage) {
            $page = $lastPage;

            $pageError =
                'Запрошенная страница не существует. '
                . 'Показана последняя доступная страница.';
        }

        /*
        |--------------------------------------------------------------------------
        | Preserve validated catalog parameters
        |--------------------------------------------------------------------------
        */

        $paginationParameters = array_filter([
            'search' => $search,
            'genre' => $genre,
            'status' => $status,
            'sort' => $sort === 'newest' ? '' : $sort,
        ], fn ($value) => $value !== '');

        /*
        |--------------------------------------------------------------------------
        | Execute paginated query
        |--------------------------------------------------------------------------
        */

        $manga = $query
            ->paginate(
                self::PER_PAGE,
                ['*'],
                'page',
                $page,
                $total
            )
            ->appends($paginationParameters);

        /*
        |--------------------------------------------------------------------------
        | Return catalog view
        |--------------------------------------------------------------------------
        */

        return view('catalog.index', [
            'manga' => $manga,
            'genres' => $genres,
            'statuses' => $statuses,
            'sortOptions' => $sortOptions,
            'search' => $search,
            'searchError' => $searchError,
            'genre' => $genre,
            'status' => $status,
            'filterError' => $filterError,
            'sort' => $sort,
            'sortError' => $sortError,
            'pageError' => $pageError,
            'paginationParameters' => $paginationParameters,
        ]);
    }

    /**
     * Escape special characters for SQL LIKE.
     */
    private function escapeLike(string $value): string
    {
        return str_replace(
            ['!', '%', '_'],
            ['!!', '!%', '!_'],
            $value
        );
    }
}
