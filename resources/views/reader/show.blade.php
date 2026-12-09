@extends('layouts.app')

@php
    $chapterNumber = rtrim(
        rtrim((string) $chapter->number, '0'),
        '.'
    );
@endphp

@section('title', $manga->title . ' — Глава ' . $chapterNumber)

@section('body-class', 'reader-page')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/reader.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('nekomang/js/reader.js') }}" defer></script>
    <script src="{{ asset('nekomang/js/reading-progress.js') }}" defer></script>
@endpush

@section('content')

    <div
        class="reader-container"
        id="reader"
        
        data-width="normal"
        data-previous-url="{{ $previousPageUrl ?? '' }}"
        data-next-url="{{ $nextPageUrl ?? '' }}"
    >

        {{-- Навигационная цепочка --}}

        <nav class="reader-breadcrumbs"
             aria-label="Навигационная цепочка">

            <a href="{{ route('home') }}">
                Главная
            </a>

            <span aria-hidden="true">/</span>

            <a href="{{ route('catalog.index') }}">
                Каталог
            </a>

            <span aria-hidden="true">/</span>

            <a href="{{ route('manga.show', [
                'manga' => $manga->slug,
            ]) }}">
                {{ $manga->title }}
            </a>

            <span aria-hidden="true">/</span>

            <span aria-current="page">
                Глава {{ $chapterNumber }}
            </span>

        </nav>

        {{-- Заголовок произведения --}}

        <div class="reader-heading">

            <div>

                <h1>{{ $manga->title }}</h1>

                <p>
                    Глава {{ $chapterNumber }}

                    @if ($chapter->title)
                        — {{ $chapter->title }}
                    @endif
                </p>

            </div>

            <a class="reader-button reader-button-secondary"
               href="{{ route('manga.show', [
                   'manga' => $manga->slug,
               ]) }}">

                ← К произведению

            </a>

        </div>

        <div class="reader-layout">

            {{-- Боковая панель --}}

            <aside class="reader-sidebar">

                <details class="reader-panel" open>

                    <summary class="reader-panel-title">
                        Список глав
                    </summary>

                    <nav class="reader-chapter-list"
                         aria-label="Список глав">

                        @foreach ($chapters as $item)

                            @php
                                $itemNumber = rtrim(
                                    rtrim((string) $item->number, '0'),
                                    '.'
                                );
                            @endphp

                            @if ($item->pages_count > 0)

                                <a
                                    @class([
                                        'reader-chapter-item',
                                        'is-active' => $item->id === $chapter->id,
                                    ])
                                    href="{{ route('reader.show', [
                                        'manga' => $manga->slug,
                                        'chapter' => $item->id,
                                        'page' => 1,
                                    ]) }}"
                                    @if ($item->id === $chapter->id)
                                        aria-current="page"
                                    @endif
                                >

                                    <strong>
                                        Глава {{ $itemNumber }}
                                    </strong>

                                    @if ($item->title)

                                        <span>
                                            {{ $item->title }}
                                        </span>

                                    @endif

                                    <small>
                                        Страниц: {{ $item->pages_count }}
                                    </small>

                                </a>

                            @else

                                <div class="reader-chapter-item is-disabled">

                                    <strong>
                                        Глава {{ $itemNumber }}
                                    </strong>

                                    <small>
                                        Страниц пока нет
                                    </small>

                                </div>

                            @endif

                        @endforeach

                    </nav>

                </details>

                {{-- Настройки --}}

                <details class="reader-panel reader-settings"
                         id="reader-settings"
                         hidden
                         open>

                    <summary class="reader-panel-title">
                        Настройки чтения
                    </summary>

                    <div class="reader-settings-content">

                        <div class="reader-field">

                            <label for="reader-theme">
                                Тема оформления
                            </label>

                            <select id="reader-theme" data-theme-choice>

                                <option value="light">
                                    Светлая
                                </option>

                                <option value="dark">
                                    Тёмная
                                </option>

                            </select>

                        </div>

                        <div class="reader-field">

                            <label for="reader-width">
                                Ширина страницы
                            </label>

                            <select id="reader-width">

                                <option value="narrow">
                                    Узкая
                                </option>

                                <option value="normal">
                                    Стандартная
                                </option>

                                <option value="wide">
                                    Широкая
                                </option>

                            </select>

                        </div>

                        <button
                            type="button"
                            class="reader-button reader-button-secondary"
                            id="reader-reset-settings"
                        >

                            Сбросить настройки

                        </button>

                        <p class="reader-settings-hint">
                            Мы запомним ваш выбор на этом устройстве.
                        </p>

                    </div>

                </details>

            </aside>

            {{-- Основная область чтения --}}

            <section class="reader-content"
                     aria-label="Область чтения">

                {{-- Верхняя панель --}}

                <div class="reader-toolbar">

                    <div class="reader-page-counter">

                        Страница

                        <strong>{{ $pageNumber }}</strong>

                        из

                        <strong>{{ $totalPages }}</strong>

                    </div>

                    <form
                        class="reader-page-form"
                        method="GET"
                        action="{{ route('reader.show', [
                            'manga' => $manga->slug,
                            'chapter' => $chapter->id,
                        ]) }}"
                    >

                        <label for="reader-page-select">
                            Перейти:
                        </label>

                        <select
                            name="page"
                            id="reader-page-select"
                        >

                            @for ($number = 1; $number <= $totalPages; $number++)

                                <option
                                    value="{{ $number }}"
                                    @selected($number === $pageNumber)
                                >

                                    {{ $number }}

                                </option>

                            @endfor

                        </select>

                        <button
                            type="submit"
                            class="reader-button reader-button-primary"
                        >

                            Открыть

                        </button>

                    </form>

                </div>

                {{-- Индикатор текущей страницы --}}

                <div
                    class="reader-progress"
                    role="progressbar"
                    aria-label="Позиция в главе"
                    aria-valuemin="0"
                    aria-valuemax="{{ $totalPages }}"
                    aria-valuenow="{{ $pageNumber }}"
                >

                    <div
                        class="reader-progress-fill"
                        style="width: {{ $pageNumber / $totalPages * 100 }}%;"
                    ></div>

                </div>

                {{-- Изображение страницы --}}

                <div class="reader-image-area">

                    @if ($imageUrl)

                        <img
                            class="reader-image"
                            id="reader-image"
                            data-book="{{ $manga->id }}"
                            data-owner="{{ auth()->id() ?? 'guest' }}"
                            data-page="{{ $pageNumber }}"
                            data-chapter="{{ $chapter->id }}"
                            data-server-time="{{ now()->getTimestampMs() }}"
                            @auth
                                data-progress-url="{{ route('reader.progress', ['manga' => $manga->slug, 'chapter' => $chapter->id]) }}"
                                data-page-id="{{ $currentPage->id }}"
                                data-csrf="{{ csrf_token() }}"
                            @endauth
                            src="{{ $imageUrl }}"
                            alt="{{ $manga->title }}, глава {{ $chapterNumber }}, страница {{ $pageNumber }}"
                            decoding="async"
                        >

                        <div
                            class="reader-image-error"
                            id="reader-image-error"
                            role="alert"
                            hidden
                        >

                            <h2>Картинка не загрузилась</h2>

                            <p>
                                Попробуйте обновить страницу —
                                иногда это помогает.
                            </p>

                            <a class="reader-button reader-button-primary"
                               href="{{ request()->fullUrl() }}">

                                Обновить

                            </a>

                        </div>

                    @else

                        <div class="reader-image-error">

                            <h2>Страница потерялась</h2>

                            <p>
                                Файл этой страницы не найден.
                                Попробуйте открыть другую страницу.
                            </p>

                        </div>

                    @endif

                </div>

                {{-- Переключение страниц --}}

                <nav class="reader-page-navigation"
                     aria-label="Переключение страниц">

                    @if ($previousPageUrl)

                        <a
                            class="reader-button reader-button-secondary"
                            href="{{ $previousPageUrl }}"
                            rel="prev"
                        >

                            ← Назад

                        </a>

                    @else

                        <span class="reader-button reader-button-disabled">
                            ← Назад
                        </span>

                    @endif

                    <span class="reader-navigation-counter">

                        {{ $pageNumber }} / {{ $totalPages }}

                    </span>

                    @if ($nextPageUrl)

                        <a
                            class="reader-button reader-button-primary"
                            href="{{ $nextPageUrl }}"
                            rel="next"
                        >

                            Далее →

                        </a>

                    @else

                        <span class="reader-button reader-button-disabled">
                            Далее →
                        </span>

                    @endif

                </nav>

                {{-- Переключение глав --}}

                <nav class="reader-chapter-navigation"
                     aria-label="Переключение глав">

                    @if ($previousChapter)

                        <a class="reader-button reader-button-secondary"
                           href="{{ route('reader.show', [
                               'manga' => $manga->slug,
                               'chapter' => $previousChapter->id,
                               'page' => 1,
                           ]) }}">

                            ← Предыдущая глава

                        </a>

                    @else

                        <span class="reader-button reader-button-disabled">

                            ← Предыдущая глава

                        </span>

                    @endif

                    @if ($nextChapter)

                        <a class="reader-button reader-button-secondary"
                           href="{{ route('reader.show', [
                               'manga' => $manga->slug,
                               'chapter' => $nextChapter->id,
                               'page' => 1,
                           ]) }}">

                            Следующая глава →

                        </a>

                    @else

                        <span class="reader-button reader-button-disabled">

                            Следующая глава →

                        </span>

                    @endif

                </nav>

                @if (!$nextPageUrl)

                    <div class="reader-finish">

                        <h2>Глава закончилась — спасибо, что читали!</h2>

                        <a href="{{ route('manga.show', [
                            'manga' => $manga->slug,
                        ]) }}">

                            Вернуться к произведению

                        </a>

                    </div>

                @endif

                <p class="reader-keyboard-hint"
                   id="reader-keyboard-hint"
                   hidden>

                    Используйте клавиши ← и → для перелистывания.

                </p>

            </section>

        </div>

    </div>

@endsection
