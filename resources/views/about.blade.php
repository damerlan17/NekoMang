@extends('layouts.app')

@section('title', 'О проекте')

@section('description', 'Информация о проекте NekoMang и его возможностях.')

@section('body-class', 'about-body')

@push('styles')
    <link
        rel="stylesheet"
        href="{{ asset('nekomang/css/custom/about.css') }}"
    >
@endpush

@section('content')

    <div class="layout-container about-page">

        <nav class="about-breadcrumbs" aria-label="Хлебные крошки">

            <a href="{{ route('home') }}">Главная</a>

            <span aria-hidden="true">/</span>

            <span aria-current="page">О проекте</span>

        </nav>

        <section class="about-hero" aria-labelledby="about-title">

            <span class="about-eyebrow">О проекте</span>

            <h1 class="about-title" id="about-title">
                О сайте NekoMang
            </h1>

            <p class="about-lead">
                NekoMang — сайт для чтения манги, манхвы и маньхуа.
                Здесь доступны каталог, библиотека пользователя,
                избранное и сохранение прогресса чтения.
            </p>

        </section>

        <section class="about-section" aria-labelledby="about-story-title">

            <h2 id="about-story-title">Зачем всё это</h2>

            <div class="about-text">

                <p>
                    NekoMang создан как учебный проект. На сайте можно искать
                    произведения в каталоге, читать главы и сохранять
                    прогресс, чтобы продолжить позже.
                </p>

                <p>
                    Для поиска доступны фильтры по жанру и статусу,
                    сортировка и поиск по названию. Зарегистрированные
                    пользователи могут вести библиотеку и оставлять отзывы.
                </p>

            </div>

        </section>

        <section class="about-section" aria-labelledby="about-values-title">

            <h2 id="about-values-title">Что для нас важно</h2>

            <div class="about-values">

                <article class="about-value">

                    <span class="about-value-icon" aria-hidden="true">◎</span>

                    <h3>Читать без отвлечений</h3>

                    <p>
                        В читалке доступны постраничный режим и настройки
                        отображения.
                    </p>

                </article>

                <article class="about-value">

                    <span class="about-value-icon" aria-hidden="true">♥</span>

                    <h3>Ваши истории под рукой</h3>

                    <p>
                        Сохраняйте произведения и продолжайте чтение
                        с последней сохранённой страницы.
                    </p>

                </article>

                <article class="about-value">

                    <span class="about-value-icon" aria-hidden="true">★</span>

                    <h3>Мнение читателей</h3>

                    <p>
                        Пользователи могут поставить оценку и оставить отзыв
                        на странице произведения.
                    </p>

                </article>

                <article class="about-value">

                    <span class="about-value-icon" aria-hidden="true">☾</span>

                    <h3>Удобно в любое время</h3>

                    <p>
                        Светлая и тёмная темы, настройка ширины страницы
                        и управление с клавиатуры доступны в читалке.
                    </p>

                </article>

            </div>

        </section>

        <section class="about-section about-team" aria-labelledby="about-team-title">

            <h2 id="about-team-title">Кто стоит за проектом</h2>

            <p>
                NekoMang — учебный проект. Сообщить об ошибке или предложить
                изменение можно администратору проекта.
            </p>

        </section>

        <section class="about-cta" aria-labelledby="about-cta-title">

            <div>

                <h2 id="about-cta-title">Перейти к каталогу?</h2>

                <p>
                    В каталоге можно найти мангу, манхву и маньхуа.
                </p>

            </div>

            <a class="about-button" href="{{ route('catalog.index') }}">
                Открыть каталог
            </a>

        </section>

    </div>

@endsection
