
@extends('layouts.app')

@section('title', 'Каталог манги')

@section('description', 'Каталог манги, манхвы и маньхуа информационной системы NekoMang.')

@section('body-class', 'catalog-body')

@push('styles')
    <link
        rel="stylesheet"
        href="{{ asset('nekomang/css/custom/catalog.css') }}"
    >

    <link
        rel="stylesheet"
        href="{{ asset('nekomang/css/custom/pagination.css') }}"
    >
@endpush

@section('content')

    @php
        $searchParameters = $search !== ''
            ? ['search' => $search]
            : [];

        $filterParameters = array_filter([
            'genre' => $genre,
            'status' => $status,
        ], fn ($value) => $value !== '');

        $sortParameters = $sort !== 'newest'
            ? ['sort' => $sort]
            : [];

        $hasFilters =
            $genre !== ''
            || $status !== '';

        $hasSorting =
            $sort !== 'newest';

        $hasParameters =
            $search !== ''
            || $hasFilters
            || $hasSorting;

        $selectedGenre =
            $genres->firstWhere('slug', $genre);
    @endphp

    <div class="layout-container catalog-page">

        {{-- Catalog introduction --}}

        <section
            class="catalog-intro"
            aria-labelledby="catalog-title"
        >
            <h1
                class="catalog-title"
                id="catalog-title"
            >
                Каталог манги
            </h1>

            <p class="catalog-description">
                Откройте для себя мир манги,
                манхвы и маньхуа.
                Найдите свою следующую любимую историю.
            </p>
        </section>

        <section class="catalog-search-panel">

            <form action="{{ route('catalog.index') }}"
                  method="GET"
                  class="catalog-search-form"
                  role="search">

                @if ($genre !== '')
                    <input type="hidden" name="genre" value="{{ $genre }}">
                @endif

                @if ($status !== '')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif

                <input type="hidden" name="sort" value="{{ $sort }}">

                <input type="search"
                       id="catalog-search"
                       name="search"
                       value="{{ $search }}"
                       maxlength="100"
                       aria-label="Поиск манги"
                       placeholder="Введите название манги..."
                       autocomplete="off">

                <button type="submit">
                    Найти
                </button>

            </form>

        </section>


        {{-- Catalog filters --}}

        <section
            class="catalog-filter-panel"
            aria-label="Фильтрация каталога"
        >
            <form
                class="catalog-filter-form"
                action="{{ route('catalog.index') }}"
                method="GET"
            >

                {{-- Preserve search query --}}

                @if ($search !== '')
                    <input
                        type="hidden"
                        name="search"
                        value="{{ $search }}"
                    >
                @endif

                {{-- Genre filter --}}

                <div class="catalog-filter-field">
                    <label
                        for="catalog-genre"
                        class="catalog-filter-label"
                    >
                        Жанр
                    </label>

                    <select
                        name="genre"
                        id="catalog-genre"
                        class="catalog-filter-select"
                    >
                        <option value="">
                            Все жанры
                        </option>

                        @foreach ($genres as $genreItem)
                            <option
                                value="{{ $genreItem->slug }}"
                                @selected($genre === $genreItem->slug)
                            >
                                {{ $genreItem->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status filter --}}

                <div class="catalog-filter-field">
                    <label
                        for="catalog-status"
                        class="catalog-filter-label"
                    >
                        Статус
                    </label>

                    <select
                        name="status"
                        id="catalog-status"
                        class="catalog-filter-select"
                    >
                        <option value="">
                            Все статусы
                        </option>

                        @foreach ($statuses as $statusValue => $statusLabel)
                            <option
                                value="{{ $statusValue }}"
                                @selected($status === $statusValue)
                            >
                                {{ $statusLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Sorting --}}

                <div class="catalog-filter-field">
                    <label
                        for="catalog-sort"
                        class="catalog-filter-label"
                    >
                        Сортировка
                    </label>

                    <select
                        name="sort"
                        id="catalog-sort"
                        class="catalog-filter-select"
                    >
                        @foreach ($sortOptions as $sortValue => $sortLabel)
                            <option
                                value="{{ $sortValue }}"
                                @selected($sort === $sortValue)
                            >
                                {{ $sortLabel }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter actions --}}

                <div class="catalog-filter-actions">
                    <button
                        type="submit"
                        class="catalog-filter-submit"
                    >
                        Применить фильтры
                    </button>

                    <a
                        href="{{ route('catalog.index', $searchParameters) }}"
                        class="catalog-filter-reset"
                    >
                        Сбросить фильтры
                    </a>
                </div>

            </form>
        </section>

        {{-- Search validation error --}}

        @if ($searchError !== null)
            <div
                class="catalog-search-error"
                role="alert"
            >
                <p>
                    {{ $searchError }}
                </p>

                <a
                    href="{{ route('catalog.index', array_merge(
                        $filterParameters,
                        $sortParameters
                    )) }}"
                    class="catalog-reset-search"
                >
                    Сбросить поиск
                </a>
            </div>
        @endif

        {{-- Filter validation error --}}

        @if ($filterError !== null)
            <div
                class="catalog-search-error catalog-filter-error"
                role="alert"
            >
                <p>
                    {{ $filterError }}
                </p>

                <a
                    href="{{ route('catalog.index', array_merge(
                        $searchParameters,
                        $sortParameters
                    )) }}"
                    class="catalog-reset-search"
                >
                    Сбросить фильтры
                </a>
            </div>
        @endif

        {{-- Sorting validation error --}}

        @if ($sortError !== null)
            <div
                class="catalog-search-error catalog-sort-error"
                role="alert"
            >
                <p>
                    {{ $sortError }}
                    Используется стандартная сортировка.
                </p>

                <a
                    href="{{ route('catalog.index', array_merge(
                        $searchParameters,
                        $filterParameters
                    )) }}"
                    class="catalog-reset-search"
                >
                    Сбросить сортировку
                </a>
            </div>
        @endif

        {{-- Pagination validation warning --}}

        @if ($pageError !== null)
            <div
                class="catalog-page-warning"
                role="alert"
            >
                <div class="catalog-page-warning-content">

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="22"
                        height="22"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 8v4"/>
                        <path d="M12 16h.01"/>
                    </svg>

                    <p>
                        {{ $pageError }}
                    </p>

                </div>

                <a
                    href="{{ $manga->url($manga->currentPage()) }}"
                    class="catalog-page-warning-link"
                >
                    Перейти на доступную страницу
                </a>
            </div>
        @endif

        {{-- Active search --}}

        @if ($search !== '')
            <div class="catalog-search-summary">
                <div>
                    <span class="catalog-search-label">
                        Поисковый запрос:
                    </span>

                    <strong class="catalog-search-value">
                        {{ $search }}
                    </strong>
                </div>

                <a
                    href="{{ route('catalog.index', array_merge(
                        $filterParameters,
                        $sortParameters
                    )) }}"
                    class="catalog-reset-search"
                >
                    Сбросить поиск
                </a>
            </div>
        @endif

        {{-- Active filters --}}

        @if ($hasFilters)
            <div class="catalog-search-summary catalog-filter-summary">
                <div>
                    <span class="catalog-search-label">
                        Активные фильтры:
                    </span>

                    @if ($selectedGenre !== null)
                        <strong class="catalog-search-value catalog-filter-tag">
                            Жанр: {{ $selectedGenre->name }}
                        </strong>
                    @endif

                    @if ($status !== '')
                        <strong class="catalog-search-value catalog-filter-tag">
                            Статус: {{ $statuses[$status] }}
                        </strong>
                    @endif
                </div>

                <a
                    href="{{ route('catalog.index', array_merge(
                        $searchParameters,
                        $sortParameters
                    )) }}"
                    class="catalog-reset-search"
                >
                    Сбросить только фильтры
                </a>
            </div>
        @endif

        {{-- Active sorting --}}

        @if ($hasSorting)
            <div class="catalog-search-summary catalog-sort-summary">
                <div>
                    <span class="catalog-search-label">
                        Сортировка:
                    </span>

                    <strong class="catalog-search-value">
                        {{ $sortOptions[$sort] }}
                    </strong>
                </div>

                <a
                    href="{{ route('catalog.index', array_merge(
                        $searchParameters,
                        $filterParameters
                    )) }}"
                    class="catalog-reset-search"
                >
                    Сбросить сортировку
                </a>
            </div>
        @endif

        {{-- Reset all parameters --}}

        @if (
            $hasParameters
            || $searchError !== null
            || $filterError !== null
            || $sortError !== null
            || $pageError !== null
            || $manga->currentPage() > 1
        )
            <div class="catalog-reset-all">
                <a
                    href="{{ route('catalog.index') }}"
                    class="catalog-reset-search"
                >
                    Сбросить всё
                </a>
            </div>
        @endif

        {{-- Catalog results --}}

        <section
            class="catalog-results"
            aria-labelledby="catalog-results-title"
        >
            <div class="catalog-results-header">

                <h2
                    class="catalog-results-title"
                    id="catalog-results-title"
                >
                    @if ($search !== '')
                        Результаты поиска
                    @elseif ($hasFilters)
                        Результаты фильтрации
                    @else
                        Все произведения
                    @endif
                </h2>

                <div class="catalog-results-meta">

                    <p class="catalog-results-count">
                        Найдено произведений: {{ $manga->total() }}
                    </p>

                    @if ($manga->hasPages())
                        <p class="catalog-results-page">
                            Страница {{ $manga->currentPage() }}
                            из {{ $manga->lastPage() }}
                        </p>
                    @endif

                </div>

            </div>

            {{-- Manga cards --}}

            @if ($manga->isNotEmpty())

                <div class="catalog-grid">
                    @foreach ($manga as $item)

                        <x-manga-card
                            :manga="$item"
                            variant="catalog"
                            :statuses="$statuses"
                        />

                    @endforeach
                </div>

                {{-- Catalog pagination --}}

                {{ $manga->onEachSide(1)->links('pagination.nekomang') }}

            @else

                {{-- Empty catalog results --}}

                <div class="catalog-empty">

                    <h3 class="catalog-empty-title">
                        Манга не найдена
                    </h3>

                    <p class="catalog-empty-description">

                        @if ($searchError !== null)

                            Исправьте поисковый запрос
                            и попробуйте снова.

                        @elseif ($filterError !== null)

                            Исправьте параметры фильтрации
                            и попробуйте снова.

                        @elseif ($search !== '' && $hasFilters)

                            По вашему запросу и выбранным
                            фильтрам ничего не найдено.
                            Попробуйте изменить параметры фильтрации.

                        @elseif ($search !== '')

                            По вашему запросу ничего не найдено.
                            Попробуйте изменить поисковый запрос.

                        @elseif ($hasFilters)

                            По выбранным фильтрам ничего не найдено.
                            Попробуйте изменить параметры фильтрации.

                        @else

                            В каталоге пока нет произведений.

                        @endif

                    </p>

                    @if (
                        $hasParameters
                        || $searchError !== null
                        || $filterError !== null
                        || $sortError !== null
                        || $pageError !== null
                    )
                        <a
                            href="{{ route('catalog.index') }}"
                            class="catalog-show-all"
                        >
                            Показать все произведения
                        </a>
                    @endif

                </div>

            @endif

        </section>

    </div>

@endsection
