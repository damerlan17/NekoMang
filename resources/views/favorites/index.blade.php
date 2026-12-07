@extends('layouts.app')

@section('title', 'Избранное')

@section('body-class', 'favorites-body')

@push('styles')

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/favorites.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/pagination.css') }}">

@endpush

@section('content')

    <div class="layout-container favorites-page">

        <nav class="favorites-breadcrumbs"
             aria-label="Хлебные крошки">

            <a href="{{ route('home') }}">
                Главная
            </a>

            <span aria-hidden="true">/</span>

            <span aria-current="page">
                Избранное
            </span>

        </nav>

        <section class="favorites-hero">

            <div class="favorites-hero-content">

                <h1>Любимые истории</h1>

                <p>
                    То, к чему хочется вернуться.
                    Всё сохранённое — в одном месте.
                </p>

                <div class="favorites-counter">

                    <span aria-hidden="true">♥</span>

                    В избранном:
                    {{ $favorites->total() }}

                </div>

            </div>

            <a href="{{ route('catalog.index') }}"
               class="favorite-button favorite-button-primary">

                + Найти историю

            </a>

        </section>

        <nav class="favorites-navigation"
             aria-label="Личные разделы">

            <a href="{{ route('profile.index') }}">
                Личный кабинет
            </a>

            <a href="{{ route('library.index') }}">
                Моя библиотека
            </a>

            <a href="{{ route('favorites.index') }}"
               class="favorites-nav-active"
               aria-current="page">

                Избранное

            </a>

        </nav>

        @if ($favorites->count())

            <section class="favorites-grid"
                     aria-label="Избранные произведения">

                @foreach ($favorites as $favorite)

                    @php
                        $manga = $favorite->manga;
                    @endphp

                    <article class="favorite-card">

                        <a href="{{ route('manga.show', [
                            'manga' => $manga->slug,
                        ]) }}"
                           class="favorite-cover-link">

                            @if ($manga->cover)

                                <img
                                    class="favorite-cover"
                                    src="{{ asset('storage/' . $manga->cover) }}"
                                    alt="Обложка: {{ $manga->title }}"
                                    width="220"
                                    height="280"
                                    loading="lazy"
                                >

                            @else

                                <div class="favorite-cover favorite-placeholder"
                                     role="img"
                                     aria-label="Обложка отсутствует">

                                    <strong>NekoMang</strong>

                                    <small>Нет обложки</small>

                                </div>

                            @endif

                            <span class="favorite-heart"
                                  aria-hidden="true">

                                ♥

                            </span>

                        </a>

                        <div class="favorite-card-content">

                            <h2>

                                <a href="{{ route('manga.show', [
                                    'manga' => $manga->slug,
                                ]) }}">

                                    {{ $manga->title }}

                                </a>

                            </h2>

                            <span class="favorite-status">

                                {{ $manga->statusLabel() }}

                            </span>

                            <p class="favorite-chapters">

                                {{ $manga->chapters_count }}

                                {{ trans_choice(
                                    'глава|главы|глав',
                                    $manga->chapters_count,
                                    [],
                                    'ru'
                                ) }}

                            </p>

                            <p class="favorite-date">

                                В избранном с
                                {{ $favorite->created_at?->format('d.m.Y') }}

                            </p>

                            <div class="favorite-card-actions">

                                <a href="{{ route('manga.show', [
                                    'manga' => $manga->slug,
                                ]) }}"
                                   class="favorite-button favorite-button-primary">

                                    Открыть

                                </a>

                                <form action="{{ route('favorites.destroy', [
                                            'manga' => $manga->slug,
                                        ]) }}"
                                      method="POST"
                                      onsubmit="return confirm('Убрать это произведение из избранного?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="favorite-button favorite-button-remove">

                                        Убрать

                                    </button>

                                </form>

                            </div>

                        </div>

                    </article>

                @endforeach

            </section>

        @else

            <section class="favorites-empty">

                <div class="favorites-empty-icon"
                     aria-hidden="true">

                    ♡

                </div>

                @if ($favorites->total() === 0)

                    <h2>В избранном пока ничего нет</h2>

                    <p>
                        Если история запала в душу — добавьте её сюда,
                        чтобы не потерять.
                    </p>

                    <a href="{{ route('catalog.index') }}"
                       class="favorite-button favorite-button-primary">

                        Найти историю

                    </a>

                @else

                    <h2>На этой странице нет произведений</h2>

                    <a href="{{ route('favorites.index') }}"
                       class="favorite-button favorite-button-primary">

                        Вернуться к избранному

                    </a>

                @endif

            </section>

        @endif

        @if ($favorites->hasPages())

            <div class="favorites-pagination">

                {{ $favorites->onEachSide(1)->links('pagination.nekomang') }}

            </div>

        @endif

    </div>

@endsection
