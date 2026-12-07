@extends('admin.layouts.app')
@section('title', 'Обзор системы')
@section('content')
    @php
        $types = [
            'manga' => 'Манга',
            'manhwa' => 'Манхва',
            'manhua' => 'Маньхуа',
        ];
    @endphp
    <section class="admin-welcome">
        <div>
            <span class="admin-eyebrow">
                Панель управления
            </span>
            <h1>
                Добро пожаловать, {{ auth()->user()->username }}!
            </h1>
            <p>
                Управляйте содержимым сайта и отслеживайте
                состояние информационной системы NekoMang.
            </p>
        </div>
        <span class="admin-badge admin-badge-success">
            Доступ разрешён
        </span>
    </section>
    <section class="admin-section">
        <div class="admin-section-heading">
            <h2>Статистика системы</h2>
            <span class="admin-muted">
                Данные из MySQL
            </span>
        </div>
        <div class="admin-stats-grid">
            @foreach ($statistics as $statistic)
                <article class="admin-stat-card">
                    <span class="admin-stat-label">

                        {{ $statistic['label'] }}

                    </span>
                    <strong class="admin-stat-value">

                        {{ number_format($statistic['value'], 0, ',', ' ') }}

                    </strong>
                    <div class="admin-stat-top">
                        @if ($statistic['route'] && Route::has($statistic['route']))
                            <a href="{{ route($statistic['route']) }}"
                               class="admin-stat-link"
                               aria-label="Открыть раздел {{ $statistic['label'] }}">
                                ->
                            </a>

                        @endif

                    </div>
                </article>

            @endforeach

        </div>

    </section>

    <section class="admin-section">

        <div class="admin-section-heading">

            <h2>Активность пользователей</h2>

        </div>

        <div class="admin-activity-grid">

            @foreach ($activity as $label => $value)

                <article class="admin-activity-card">

                    <span>{{ $label }}</span>

                    <strong>

                        {{ number_format($value, 0, ',', ' ') }}

                    </strong>

                </article>

            @endforeach

        </div>

    </section>

    <section class="admin-section">

        <div class="admin-section-heading">

            <h2>Быстрые действия</h2>

        </div>

        <div class="admin-panel admin-quick-actions">
            @if (Route::has('admin.manga.create'))
                <a href="{{ route('admin.manga.create') }}"
                   class="admin-button admin-button-primary">
                    + Добавить мангу
                </a>
            @else
                <button class="admin-button admin-button-primary"
                        type="button"
                        disabled>
                    + Добавить мангу
                </button>
            @endif
            @if (Route::has('admin.genres.create'))
                <a href="{{ route('admin.genres.create') }}"
                   class="admin-button admin-button-secondary">
                    + Добавить жанр
                </a>
            @else
                <button class="admin-button admin-button-secondary"
                        type="button"
                        disabled>
                    + Добавить жанр
                </button>

            @endif

            @if (Route::has('admin.chapters.index'))

                <a href="{{ route('admin.chapters.index') }}"
                   class="admin-button admin-button-secondary">

                    Управление главами

                </a>

            @else

                <button class="admin-button admin-button-secondary"
                        type="button"
                        disabled>

                    Управление главами

                </button>

            @endif

            <a href="{{ route('catalog.index') }}"
               class="admin-button admin-button-secondary">

                Открыть каталог

            </a>

        </div>

    </section>

    <div class="admin-dashboard-grid">

        <section class="admin-panel">

            <div class="admin-panel-heading">

                <h2>Последние произведения</h2>

                @if (Route::has('admin.manga.index'))

                    <a href="{{ route('admin.manga.index') }}"
                       class="admin-text-link">

                        Все произведения →

                    </a>

                @endif

            </div>

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>

                    <tr>
                        <th scope="col">Название</th>
                        <th scope="col">Тип</th>
                        <th scope="col">Главы</th>
                    </tr>

                    </thead>

                    <tbody>

                    @forelse ($latestManga as $manga)

                        <tr>

                            <td>

                                <a href="{{ route('manga.show', ['manga' => $manga->slug]) }}"
                                   class="admin-table-title">

                                    {{ $manga->title }}

                                </a>

                                <small class="admin-table-caption">

                                    {{ $manga->created_at?->format('d.m.Y') }}

                                </small>

                            </td>

                            <td>

                                {{ $types[$manga->type] ?? $manga->type }}

                            </td>

                            <td>

                                {{ $manga->chapters_count }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="3"
                                class="admin-empty">

                                Произведений пока нет.

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </section>

        <section class="admin-panel">

            <div class="admin-panel-heading">

                <h2>Последние пользователи</h2>

                @if (Route::has('admin.users.index'))

                    <a href="{{ route('admin.users.index') }}"
                       class="admin-text-link">

                        Все пользователи →

                    </a>

                @endif

            </div>

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>

                    <tr>
                        <th scope="col">Пользователь</th>
                        <th scope="col">Роль</th>
                        <th scope="col">Регистрация</th>
                    </tr>

                    </thead>

                    <tbody>

                    @forelse ($latestUsers as $user)

                        <tr>

                            <td>

                                <strong class="admin-table-title">

                                    {{ $user->username }}

                                </strong>

                                <small class="admin-table-caption">

                                    {{ $user->email }}

                                </small>

                            </td>

                            <td>

                                <span @class([
                                    'admin-badge',
                                    'admin-badge-admin' => $user->isAdmin(),
                                    'admin-badge-neutral' => !$user->isAdmin(),
                                ])>

                                    {{ $user->role?->name ?? 'Не указана' }}

                                </span>

                            </td>

                            <td>

                                {{ $user->created_at?->format('d.m.Y') ?? '—' }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="3"
                                class="admin-empty">

                                Пользователей пока нет.

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </div>

@endsection
