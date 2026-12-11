@extends('admin.layouts.app')

@section('title', 'Панель управления')

@section('content')

    <h1 class="admin-page-title">Обзор сайта</h1>

    <section class="admin-panel admin-section">
        <h2>Статистика</h2>

        <table class="admin-table">
            <tbody>
            @foreach ($statistics as $item)
                <tr>
                    <td>{{ $item['label'] }}</td>
                    <td>{{ $item['value'] }}</td>
                    <td>
                        @if ($item['route'] && Route::has($item['route']))
                            <a class="admin-text-link"
                               href="{{ route($item['route']) }}">
                                Открыть
                            </a>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </section>

    <div class="admin-quick-actions admin-section">

        <a href="{{ route('admin.manga.create') }}"
           class="admin-button admin-button-primary">
            Добавить мангу
        </a>

        <a href="{{ route('admin.genres.create') }}"
           class="admin-button admin-button-secondary">
            Добавить жанр
        </a>

        <a href="{{ route('admin.chapters.index') }}"
           class="admin-button admin-button-secondary">
            Управление главами
        </a>

    </div>

    <section class="admin-panel admin-section">

        <h2>Последние произведения</h2>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                <tr>
                    <th>Название</th>
                    <th>Главы</th>
                    <th>Дата добавления</th>
                </tr>
                </thead>

                <tbody>
                @forelse ($latestManga as $manga)
                    <tr>
                        <td>
                            <a href="{{ route('admin.manga.edit', $manga) }}">
                                {{ $manga->title }}
                            </a>
                        </td>

                        <td>{{ $manga->chapters_count }}</td>

                        <td>
                            {{ $manga->created_at?->format('d.m.Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3">Нет произведений</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </section>

    <section class="admin-panel admin-section">

        <h2>Последние пользователи</h2>

        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                <tr>
                    <th>Имя</th>
                    <th>Почта</th>
                    <th>Роль</th>
                    <th>Регистрация</th>
                </tr>
                </thead>

                <tbody>
                @forelse ($latestUsers as $user)
                    <tr>
                        <td>{{ $user->username }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role?->name ?? '—' }}</td>
                        <td>
                            {{ $user->created_at?->format('d.m.Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Нет пользователей</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

    </section>

    <section class="admin-panel">

        <h2>Активность пользователей</h2>

        <table class="admin-table">
            <tbody>
            @foreach ($activity as $label => $value)
                <tr>
                    <td>{{ $label }}</td>
                    <td>{{ $value }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>

    </section>

@endsection
