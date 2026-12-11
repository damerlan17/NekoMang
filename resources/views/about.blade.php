@extends('layouts.app')

@section('title', 'О нас')

@section('description', 'Информация о проекте NekoMang.')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/about.css') }}">
@endpush

@section('content')

    <div class="layout-container about-page">

        <nav class="about-breadcrumb"
             aria-label="Хлебные крошки">

            <a href="{{ route('home') }}">Главная</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">О нас</span>

        </nav>

        <section class="about-hero">

            <h1>О проекте <span>NekoMang</span></h1>

            <p>
                Ваш мир манги, манхвы и маньхуа
                в одном месте.
            </p>

            <a href="{{ route('catalog.index') }}"
               class="about-button">
                Перейти в каталог
            </a>

        </section>

        <section class="about-section">

            <h2>Что такое NekoMang?</h2>

            <p>
                NekoMang — информационная система,
                предназначенная для поиска, просмотра
                и чтения манги, манхвы и маньхуа.
            </p>

            <p>
                Цель проекта — создать удобную платформу,
                на которой пользователи смогут находить
                интересные произведения, формировать
                личную библиотеку и отслеживать
                прогресс чтения.
            </p>

        </section>

        <section class="about-section">

            <h2>Возможности сайта</h2>

            <div class="about-grid">

                <article class="about-card">
                    <span class="about-number">01</span>
                    <h3>Каталог манги</h3>
                    <p>
                        Поиск произведений по названию,
                        фильтрация по жанрам и статусам,
                        удобная сортировка.
                    </p>
                </article>

                <article class="about-card">
                    <span class="about-number">02</span>
                    <h3>Чтение манги</h3>
                    <p>
                        Просмотр глав и страниц,
                        настройка темы и ширины
                        области чтения.
                    </p>
                </article>

                <article class="about-card">
                    <span class="about-number">03</span>
                    <h3>Моя библиотека</h3>
                    <p>
                        Добавление произведений
                        в личную библиотеку и управление
                        статусами чтения.
                    </p>
                </article>

                <article class="about-card">
                    <span class="about-number">04</span>
                    <h3>Избранное</h3>
                    <p>
                        Сохранение любимых произведений
                        для быстрого доступа.
                    </p>
                </article>

                <article class="about-card">
                    <span class="about-number">05</span>
                    <h3>История чтения</h3>
                    <p>
                        Сохранение последней открытой
                        страницы произведения.
                    </p>
                </article>

                <article class="about-card">
                    <span class="about-number">06</span>
                    <h3>Оценки и отзывы</h3>
                    <p>
                        Возможность оценивать произведения
                        и делиться своим мнением
                        с другими читателями.
                    </p>
                </article>

            </div>

        </section>

        <section class="about-section about-developer">

            <h2>О разработчике</h2>

            <p>
                Информационная система NekoMang
                разработана в рамках курсового проекта.
            </p>

            <dl class="about-details">

                <div>
                    <dt>Разработчик</dt>
                    <dd>Учунак Дамерлан</dd>
                </div>

                <div>
                    <dt>Учебная группа</dt>
                    <dd>441</dd>
                </div>

                <div>
                    <dt>Год разработки</dt>
                    <dd>2026</dd>
                </div>

                <div>
                    <dt>Тип проекта</dt>
                    <dd>Информационная система</dd>
                </div>

                <div>
                    <dt>Технологии</dt>
                    <dd>
                        PHP, Laravel, MySQL,
                        HTML, CSS, JavaScript
                    </dd>
                </div>

            </dl>

        </section>

        <section class="about-bottom">

            <h2>Найдите свою любимую историю</h2>

            <p>
                Откройте каталог и начните знакомство
                с миром манги.
            </p>

            <a href="{{ route('catalog.index') }}"
               class="about-button">
                Смотреть каталог
            </a>

        </section>

    </div>

@endsection