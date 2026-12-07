
@extends('layouts.app')

@section('title', 'Главная')

@section('description', 'NekoMang — информационная система для чтения манги онлайн.')

@section('body-class', 'home-body')

@push('styles')
    <link
        rel="stylesheet"
        href="{{ asset('nekomang/css/custom/home.css') }}"
    >
@endpush

@section('content')

    <div class="home-page">

        {{-- Main banner --}}

        <section class="home-hero">

            <div class="layout-container home-hero-content">

                <span class="home-hero-eyebrow">
                    NekoMang · манга, манхва и маньхуа онлайн
                </span>

                <h1 class="home-hero-title">
                    Читайте мангу онлайн
                </h1>

                <p class="home-hero-description">
                    Манга, манхва и маньхуа — бесплатно и без регистрации.
                    Найдите историю на вечер, сохраните её в библиотеку
                    и читайте с любого устройства.
                </p>

                <div class="home-hero-actions">

                    <a
                        class="home-hero-button home-hero-button-primary"
                        href="{{ route('catalog.index') }}"
                    >
                        Открыть каталог
                    </a>

                    @if (Route::has('about'))

                        <a
                            class="home-hero-button home-hero-button-secondary"
                            href="{{ route('about') }}"
                        >
                            О проекте
                        </a>

                    @endif

                </div>

            </div>

        </section>

        {{-- Manga categories --}}

        <section
            class="layout-container home-section"
            aria-labelledby="categories-title"
        >

            <div class="home-section-heading">

                <h2
                    class="home-section-title"
                    id="categories-title"
                >
                    Категории
                </h2>

                <p class="home-section-note">
                    Найдите жанр под настроение — от лёгкой романтики
                    до тёмного хоррора.
                </p>

            </div>

            <div class="home-section-line"></div>

            @if ($categories->isNotEmpty())

                <div class="home-categories">

                    @foreach ($categories as $category)

                        <a
                            href="{{ route('catalog.index', [
                                'genre' => $category['slug']
                            ]) }}"
                            class="home-category-card"
                            aria-label="Открыть жанр: {{ $category['name'] }}"
                        >

                            <img
                                class="home-category-image"
                                src="{{ asset('nekomang/img/' . $category['image']) }}"
                                alt=""
                                width="134"
                                height="96"
                                loading="lazy"
                            >

                            <h3 class="home-category-title">
                                {{ $category['name'] }}
                            </h3>

                        </a>

                    @endforeach

                </div>

            @else

                <div class="home-empty">
                    <strong>Категории пока отсутствуют.</strong>
                    <p>
                        Добавьте категории в панели администратора.
                    </p>
                </div>

            @endif

        </section>

        {{-- Popular and new manga --}}

        @foreach ([
            [
                'id' => 'popular-manga',
                'title' => 'Популярные манги',
                'note' => 'Что чаще всего читают на NekoMang.',
                'items' => $popularManga,
            ],
            [
                'id' => 'new-manga',
                'title' => 'Новые манги',
                'note' => 'Свежие поступления — можно начинать первым.',
                'items' => $newManga,
            ],
        ] as $section)

            <section
                class="layout-container home-section"
                aria-labelledby="{{ $section['id'] }}-title"
            >

                <div class="home-section-heading">

                    <h2
                        class="home-section-title"
                        id="{{ $section['id'] }}-title"
                    >
                        {{ $section['title'] }}
                    </h2>

                    <p class="home-section-note">
                        {{ $section['note'] }}
                    </p>

                </div>

                <div class="home-section-line"></div>

                @if ($section['items']->isNotEmpty())

                    <div class="home-manga-grid">

                        @foreach ($section['items'] as $manga)

                            <x-manga-card
                                :manga="$manga"
                                variant="home"
                            />

                        @endforeach

                    </div>

                @else

                    <div class="home-empty">
                        <strong>Манга пока отсутствует.</strong>
                        <p>
                            Добавьте произведения через панель администратора.
                        </p>
                    </div>

                @endif

            </section>

        @endforeach

    </div>

@endsection
