@extends('layouts.app')

@section('title', 'Личный кабинет')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/progress.css') }}">
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/profile.css') }}">
@endpush

@section('content')

    <div class="layout-container profile-page">

        <nav class="profile-breadcrumb" aria-label="Хлебные крошки">
            <a href="{{ route('home') }}">Главная</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">Личный кабинет</span>
        </nav>

        <h1 class="profile-page-title">Личный кабинет</h1>

        <section class="profile-card profile-identity">

            <div class="profile-avatar">

                @if ($user->avatar_url)

                    <img
                        src="{{ asset('storage/' . $user->avatar_url) }}"
                        alt="{{ $user->avatar_alt ?? 'Аватар пользователя' }}"
                        width="120"
                        height="120"
                    >

                @else

                    <span aria-hidden="true">
                    {{ mb_strtoupper(mb_substr($user->username, 0, 1)) }}
                </span>

                @endif

            </div>

            <div class="profile-user-info">

                <h2>{{ $user->username }}</h2>

                <span class="profile-role">
                {{ $user->role?->name ?? 'Читатель' }}
            </span>

                <p>{{ $user->email }}</p>

                <p class="profile-muted">
                    С нами с {{ $user->created_at?->format('d.m.Y') }}
                </p>

                <a href="{{ route('profile.edit') }}"
                   class="profile-button">
                    Редактировать профиль
                </a>

            </div>

        </section>

        <section class="profile-section">

            <h2 class="profile-section-title">Моя статистика</h2>

            <div class="profile-stats">

                <div class="profile-card profile-stat">
                    <strong>{{ $user->libraries_count }}</strong>
                    <span>В библиотеке</span>
                </div>

                <div class="profile-card profile-stat">
                    <strong>{{ $user->favorites_count }}</strong>
                    <span>В избранном</span>
                </div>

                <div class="profile-card profile-stat">
                    <strong>{{ $user->reading_progress_count }}</strong>
                    <span>История чтения</span>
                </div>

                <div class="profile-card profile-stat">
                    <strong>{{ $user->reviews_count }}</strong>
                    <span>Мои отзывы</span>
                </div>

            </div>

        </section>

        <section class="profile-section">

            <h2 class="profile-section-title">Куда дальше</h2>

            <div class="profile-navigation">

                <article class="profile-card profile-navigation-card">

                    <h3>Моя библиотека</h3>

                    <p>
                        Сохраняйте истории и отмечайте,
                        что уже прочитано.
                    </p>

                    @if (\Illuminate\Support\Facades\Route::has('library.index'))

                        <a href="{{ route('library.index') }}"
                           class="profile-button">
                            Открыть библиотеку
                        </a>

                    @else

                        <span class="profile-button profile-disabled">
                        Скоро будет доступно
                    </span>

                    @endif

                </article>

                <article class="profile-card profile-navigation-card">

                    <h3>Избранное</h3>

                    <p>
                        Все ваши любимые произведения в одном месте.
                    </p>

                    @if (\Illuminate\Support\Facades\Route::has('favorites.index'))

                        <a href="{{ route('favorites.index') }}"
                           class="profile-button">
                            Открыть избранное
                        </a>

                    @else

                        <span class="profile-button profile-disabled">
                        Скоро будет доступно
                    </span>

                    @endif

                </article>

                <article class="profile-card profile-navigation-card">

                    <h3>Каталог произведений</h3>

                    <p>
                        Найдите новую мангу, манхву или маньхуа.
                    </p>

                    <a href="{{ route('catalog.index') }}"
                       class="profile-button">
                        Перейти в каталог
                    </a>

                </article>

                @if ($user->isAdmin())

                    <article class="profile-card profile-navigation-card">

                        <h3>Панель администратора</h3>

                        <p>
                            Управление информационной системой NekoMang.
                        </p>

                        <a href="{{ route('admin.dashboard') }}"
                           class="profile-button">
                            Открыть панель
                        </a>

                    </article>

                @endif

            </div>

        </section>


    </div>
    <div class="layout-container">
        @include('progress.history', ['user' => auth()->user()])
    </div>

@endsection
