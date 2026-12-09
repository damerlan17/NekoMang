@extends('layouts.app')

@section('title', $manga->title)

@section('body-class', 'manga-page')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/manga.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/library.css') }}">

    <link rel="stylesheet" href="{{ asset('nekomang/css/custom/favorites.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/reviews.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/pagination.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('nekomang/js/reading-progress.js') }}" defer></script>
@endpush

@section('content')

    <div class="site-container manga-container">

        {{-- Навигационная цепочка --}}

        <nav class="manga-breadcrumbs"
             aria-label="Навигационная цепочка">

            <a href="{{ route('home') }}">
                Главная
            </a>

            <span aria-hidden="true">/</span>

            <a href="{{ route('catalog.index') }}">
                Каталог
            </a>

            <span aria-hidden="true">/</span>

            <span aria-current="page">
                {{ $manga->title }}
            </span>

        </nav>

        {{-- Основная информация --}}

        <section class="manga-overview"
                 aria-labelledby="manga-title">

            {{-- Обложка и кнопки --}}

            <div class="manga-sidebar">

                @if ($manga->cover)

                    <img
                        class="manga-cover"
                        src="{{ asset('storage/' . $manga->cover) }}"
                        alt="Обложка: {{ $manga->title }}"
                        width="300"
                        height="400"
                    >

                @else

                    <div class="manga-cover manga-cover-placeholder"
                         role="img"
                         aria-label="Обложка отсутствует">

                        <span>NekoMang</span>
                        <small>Нет обложки</small>

                    </div>

                @endif

                                @php
                    $publisherUrl = [
                        'naruto' => 'https://www.viz.com/naruto',
                        'one-piece' => 'https://www.viz.com/one-piece',
                        'death-note' => 'https://www.viz.com/death-note',
                        'demon-slayer' => 'https://www.viz.com/demon-slayer-kimetsu-no-yaiba',
                        'attack-on-titan' => 'https://kodansha.us/series/attack-on-titan/volume-1/',
                        'solo-leveling' => 'https://yenpress.com/titles/9781975319434-solo-leveling-vol-1-comic',
                    ][$manga->slug] ?? null;
                @endphp
                @if ($publisherUrl)
                    <p><a href="{{ $publisherUrl }}">Официальное издание на английском</a></p>
                @endif
                <div class="manga-actions">
                    @guest
                        <a hidden id="guest-resume" class="manga-button manga-button-primary"
                           data-book="{{ $manga->id }}" data-reader-url="{{ route('reader.show', ['manga' => $manga->slug, 'chapter' => 'CHAPTER_ID']) }}">Продолжить чтение</a>

                    @endguest

                    @if ($readingPosition)
                        <a class="manga-button manga-button-primary" href="{{ $readingPosition['url'] }}">
                            Продолжить чтение
                        </a>
                        <p class="manga-reading-note">
                            Вы остановились на главе
                            {{ $readingPosition['chapter'] }},
                            странице {{ $readingPosition['page'] }}
                            из {{ $readingPosition['total'] }}
                        </p>
                    @endif

                    @if ($firstChapter)

                        @if (Route::has('reader.show'))

                            <a class="manga-button manga-button-primary"
                               href="{{ route('reader.show', [
                                   'manga' => $manga->slug,
                                   'chapter' => $firstChapter->id,
                               ]) }}">

                                Начать с первой главы

                            </a>

                        @else

                            <a class="manga-button manga-button-primary"
                               href="#manga-chapters">

                                Выбрать главу

                            </a>

                        @endif

                    @else

                        <span class="manga-button manga-button-disabled">

                            Главы скоро появятся

                        </span>

                    @endif

                    <a class="manga-button manga-button-secondary"
                       href="{{ route('catalog.index') }}">

                        В каталог

                    </a>

                </div>

                @include('library.controls', ['manga' => $manga])
                @include('favorites.controls', ['manga' => $manga])

            </div>

            {{-- Информация о произведении --}}

            <div class="manga-information">

                <div class="manga-title-row">

                    <h1 id="manga-title">
                        {{ $manga->title }}
                    </h1>

                    <span class="manga-status manga-status-{{ $manga->status }}">

                        {{ $manga->statusLabel() }}

                    </span>

                </div>

                {{-- Рейтинг и просмотры --}}

                <div class="manga-statistics">

                    <div class="manga-statistic">

                        <span class="manga-statistic-label">
                            Рейтинг
                        </span>

                        <strong class="manga-rating">

                            @if ($manga->reviews_count > 0)

                                ★ {{ number_format(
                                    (float) $manga->reviews_avg_rating,
                                    1,
                                    '.',
                                    ''
                                ) }} / 5

                            @else

                                Нет оценок

                            @endif

                        </strong>

                    </div>

                    <div class="manga-statistic">

                        <span class="manga-statistic-label">
                            Просмотры
                        </span>

                        <strong>
                            {{ number_format($manga->views, 0, ',', ' ') }}
                        </strong>

                    </div>

                    <div class="manga-statistic">

                        <span class="manga-statistic-label">
                            Главы
                        </span>

                        <strong>
                            {{ $manga->chapters->count() }}
                        </strong>

                    </div>

                </div>

                {{-- Характеристики --}}

                <dl class="manga-details">

                    <div class="manga-detail-row">

                        <dt>Автор</dt>

                        <dd>
                            {{ $manga->author ?: 'Не указан' }}
                        </dd>

                    </div>

                    <div class="manga-detail-row">

                        <dt>Художник</dt>

                        <dd>
                            {{ $manga->artist ?: 'Не указан' }}
                        </dd>

                    </div>

                    <div class="manga-detail-row">

                        <dt>Тип</dt>

                        <dd>
                            {{ $manga->typeLabel() }}
                        </dd>

                    </div>

                    <div class="manga-detail-row">

                        <dt>Год выпуска</dt>

                        <dd>
                            {{ $manga->release_year ?: 'Не указан' }}
                        </dd>

                    </div>

                    <div class="manga-detail-row">

                        <dt>Статус</dt>

                        <dd>
                            {{ $manga->statusLabel() }}
                        </dd>

                    </div>

                    <div class="manga-detail-row">

                        <dt>Количество глав</dt>

                        <dd>
                            {{ $manga->chapters->count() }}
                        </dd>

                    </div>

                    <div class="manga-detail-row">

                        <dt>Количество отзывов</dt>

                        <dd>
                            {{ $manga->reviews_count }}
                        </dd>

                    </div>

                    <div class="manga-detail-row">

                        <dt>Жанры</dt>

                        <dd class="manga-genres">

                            @forelse ($manga->genres as $genre)

                                <a class="manga-genre"
                                   href="{{ route('catalog.index', [
                                       'genre' => $genre->slug,
                                   ]) }}">

                                    {{ $genre->name }}

                                </a>

                            @empty

                                <span>Не указаны</span>

                            @endforelse

                        </dd>

                    </div>

                </dl>

            </div>

        </section>

        {{-- Описание --}}

        <section class="manga-section"
                 aria-labelledby="manga-description-title">

            <h2 class="manga-section-title"
                id="manga-description-title">

                Описание

            </h2>

            <div class="manga-description">

                <p>
                    {{ $manga->description ?: 'Описание скоро появится — автор ещё собирает слова.' }}
                </p>

            </div>

        </section>

        {{-- Список глав --}}

        <section class="manga-section"
                 id="manga-chapters"
                 aria-labelledby="manga-chapters-title">

            <div class="manga-section-heading">

                <h2 class="manga-section-title"
                    id="manga-chapters-title">

                    Список глав

                </h2>

                <span class="manga-chapter-total">

                    Всего: {{ $manga->chapters->count() }}

                </span>

            </div>

            <div class="manga-chapters">

                @forelse ($manga->chapters as $chapter)

                    @php
                        $chapterNumber = rtrim(
                            rtrim((string) $chapter->number, '0'),
                            '.'
                        );
                    @endphp

                    <article class="manga-chapter">

                        <div class="manga-chapter-information">

                            <h3 class="manga-chapter-title">

                                Глава {{ $chapterNumber }}

                            </h3>

                            @if ($chapter->title)

                                <p class="manga-chapter-name">
                                    {{ $chapter->title }}
                                </p>

                            @endif

                            <p class="manga-chapter-meta">

                                {{ $chapter->pages_count }}

                                {{ trans_choice(
                                    'страница|страницы|страниц',
                                    $chapter->pages_count,
                                    [],
                                    'ru'
                                ) }}

                                @if ($chapter->created_at)

                                    <span aria-hidden="true"> · </span>

                                    <time datetime="{{ $chapter->created_at->toDateString() }}">

                                        {{ $chapter->created_at->format('d.m.Y') }}

                                    </time>

                                @endif

                            </p>

                        </div>

                        @if (
                            $chapter->pages_count > 0
                            && Route::has('reader.show')
                        )

                            <a class="manga-chapter-link"
                               href="{{ route('reader.show', [
                                   'manga' => $manga->slug,
                                   'chapter' => $chapter->id,
                               ]) }}"
                               aria-label="Читать главу {{ $chapterNumber }}">

                                Читать →

                            </a>

                        @else

                            <span class="manga-chapter-unavailable">

                                {{ $chapter->pages_count > 0
                                    ? 'Скоро доступно'
                                    : 'Нет страниц' }}

                            </span>

                        @endif

                    </article>

                @empty

                    <div class="manga-empty">

                        <h3>Главы ещё не появились</h3>

                        <p>
                            Мы уже готовим их к публикации.
                            Загляните чуть позже — будет что почитать.
                        </p>

                    </div>

                @endforelse

            </div>

        </section>

        {{-- Оценки и отзывы читателей --}}

        @include('reviews.section', ['manga' => $manga])

    </div>

@endsection
