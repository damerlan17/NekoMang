
@extends('admin.layouts.app')

@section('title', 'Управление пользователями')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-crud.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-users.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/pagination.css') }}">
@endpush

@section('content')

    <div class="crud-heading">

        <div>
            <h1>Управление пользователями</h1>
            <p>Аккаунты и права доступа пользователей.</p>
        </div>

    </div>

    <div class="management-stats">

        <article class="management-stat">
            <span>Всего пользователей</span>
            <strong>{{ $totalUsers }}</strong>
        </article>

        <article class="management-stat">
            <span>Читатели</span>
            <strong>{{ $readersCount }}</strong>
        </article>

        <article class="management-stat">
            <span>Модераторы</span>
            <strong>{{ $moderatorsCount }}</strong>
        </article>

        <article class="management-stat">
            <span>Администраторы</span>
            <strong>{{ $adminsCount }}</strong>
        </article>

    </div>

    <section class="admin-panel management-panel">

        <form action="{{ route('admin.users.index') }}"
              method="GET"
              class="management-filter">

            <div class="management-field">

                <label for="search">Поиск пользователя</label>

                <input type="search"
                       id="search"
                       name="search"
                       value="{{ $search }}"
                       maxlength="100"
                       placeholder="Имя или email">

            </div>

            <div class="management-field">

                <label for="role">Роль</label>

                <select id="role" name="role">

                    <option value="">Все роли</option>

                    @foreach ($roles as $item)

                        <option value="{{ $item->slug }}"
                            @selected($role === $item->slug)>

                            {{ $item->name }}

                        </option>

                    @endforeach

                </select>

            </div>

            <button type="submit"
                    class="admin-button admin-button-primary">
                Найти
            </button>

            <a href="{{ route('admin.users.index') }}"
               class="admin-button admin-button-secondary">
                Сбросить
            </a>

        </form>

    </section>

    <section class="admin-panel">

        <div class="management-result">
            Найдено пользователей: {{ $users->total() }}
        </div>

        <div class="admin-table-wrapper">

            <table class="admin-table management-table">

                <thead>
                <tr>
                    <th>ID</th>
                    <th>Пользователь</th>
                    <th>Email</th>
                    <th>Роль</th>
                    <th>Статус</th>
                    <th>Регистрация</th>
                    <th>Действия</th>
                </tr>
                </thead>

                <tbody>

                @forelse ($users as $user)

                    <tr>

                        <td>{{ $user->id }}</td>

                        <td>

                            <div class="management-user">

                                @if ($user->avatar_url)

                                    <img class="management-avatar"
                                         src="{{ asset('storage/' . $user->avatar_url) }}"
                                         alt="{{ $user->avatar_alt ?: 'Аватар' }}">

                                @else

                                    <span class="management-avatar management-avatar-placeholder">

                                        {{ mb_strtoupper(mb_substr($user->username, 0, 1)) }}

                                    </span>

                                @endif

                                <strong>{{ $user->username }}</strong>

                            </div>

                        </td>

                        <td>{{ $user->email }}</td>

                        <td>

                            <span class="management-role
                                {{ $user->isAdmin()
                                    ? 'management-role-admin'
                                    : ($user->isModerator()
                                        ? 'management-role-moderator'
                                        : 'management-role-reader') }}">

                                {{ $user->role?->name ?? 'Не назначена' }}

                            </span>

                        </td>

                        <td>

                            @if ($user->isBlocked())

                                <span class="management-status-blocked">
                                    Заблокирован
                                </span>

                            @else

                                <span class="management-status-active">
                                    Активен
                                </span>

                            @endif

                        </td>

                        <td>
                            {{ $user->created_at?->format('d.m.Y') }}
                        </td>

                        <td>

                            @if ((int) auth()->id() === (int) $user->id)

                                <span class="management-muted">
                                    Ваш аккаунт
                                </span>

                            @elseif ($user->isAdmin())

                                <span class="management-protected">
                                    Аккаунт защищён
                                </span>

                            @else

                                <div class="management-actions">

                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="admin-button admin-button-secondary">
                                        Изменить
                                    </a>

                                    <a href="{{ route('admin.users.delete', $user) }}"
                                       class="admin-button admin-button-danger">
                                        Удалить
                                    </a>

                                </div>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7"
                            class="management-empty">
                            Пользователи не найдены.
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        @if ($users->hasPages())

            <div class="management-pagination">

                {{ $users->onEachSide(1)->links('pagination.nekomang') }}

            </div>

        @endif

    </section>

@endsection
