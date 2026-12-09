@extends('layouts.app')

@section('title', 'О проекте')
@section('description', 'О NekoMang и команде проекта.')
@section('body-class', 'about-body')

@push('styles')
    <link rel="stylesheet" href="{{ asset('nekomang/css/custom/about.css') }}">
@endpush

@section('content')
    <article class="about-page">
        <header class="about-intro">
            <h1>О нас</h1>
            <p>NekoMang — сайт для чтения манги, манхвы и маньхуа на русском языке. Здесь можно найти историю по жанру, посмотреть оценки читателей и открыть первую главу.</p>
            <p>Читать можно без регистрации. А если завести аккаунт, сайт запомнит, на какой странице вы остановились.</p>
        </header>

        <section aria-labelledby="mission-title">
            <h2 id="mission-title">Наша миссия</h2>
            <div class="about-cards">
                <section><h3>Качество</h3><p>Страницы главы идут по порядку. Размер изображения можно подобрать под свой экран.</p></section>
                <section><h3>Скорость</h3><p>Откройте карточку манги и продолжите чтение с сохранённой страницы.</p></section>
                <section><h3>Безопасность</h3><p>Библиотека и закладки привязаны к вашему аккаунту. Главы публикует администратор.</p></section>
            </div>
        </section>

        <div class="about-story">
            <p>NekoMang начинался как учебный проект. Мы собрали в одном месте то, чем сами пользуемся во время чтения: список глав, закладки и полку с историями на потом.</p>
            <p>Если хотите посоветовать мангу другим читателям, оставьте отзыв на странице произведения.</p>
        </div>

        <section aria-labelledby="team-title">
            <h2 id="team-title">Наша команда</h2>
            <ul class="about-team">
                @foreach (['Иван' => 'Основатель, разработчик', 'Павел' => 'Переводчик, редактор', 'Дамерлан' => 'Дизайнер, верстальщик'] as $name => $role)
                    <li><span class="about-portrait" aria-hidden="true"></span><strong>{{ $name }}</strong><span>{{ $role }}</span></li>
                @endforeach
            </ul>
        </section>
        <p class="about-signoff">Спасибо, что читаете с NekoMang!</p>
    </article>
@endsection
