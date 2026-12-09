@extends('admin.layouts.app')
@section('title', 'Обзор системы')
@section('content')
    @php
        $types = \App\Models\Manga::TYPES;
    @endphp
    <header class="editor-toolbar">
        <h1>Редакция каталога</h1>
        <div class="admin-quick-actions">
            <a class="admin-button admin-button-primary" href="{{ route('admin.manga.create') }}">Добавить мангу</a>
            <a class="admin-button admin-button-secondary" href="{{ route('admin.chapters.create') }}">Добавить главу</a>
            <a class="admin-button admin-button-secondary" href="{{ route('admin.genres.create') }}">Добавить жанр</a>
        </div>
    </header>
    <nav class="editor-counts" aria-label="Разделы каталога">
        @foreach ($statistics as $statistic)
            <div>
                @if ($statistic['route'])
                    <a href="{{ route($statistic['route']) }}">{{ $statistic['label'] }}</a>
                @else
                    {{ $statistic['label'] }}
                @endif
                <strong>{{ number_format($statistic['value'], 0, ',', ' ') }}</strong>
            </div>
        @endforeach
    </nav>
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

                                <a href="{{ route('admin.manga.edit', $manga) }}"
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
@endsection
