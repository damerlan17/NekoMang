@extends('moderation.layouts.app')

@section('title', $blockedOnly ? 'Блокировки' : 'Пользователи')

@section('content')

    <div class="crud-heading">

        <div>

            <h1>
                {{ $blockedOnly
                    ? 'Заблокированные пользователи'
                    : 'Пользователи' }}
            </h1>

            <p>
                Управление доступом пользователей NekoMang.
            </p>

        </div>

    </div>

    <section class="admin-panel management-panel">

        <form action="{{ route(
                    $blockedOnly
                        ? 'moderation.blocks.index'
                        : 'moderation.users.index'
                ) }}"
              method="GET"
              class="management-filter">

            <div class="management-field">

                <label for="search">Имя пользователя</label>

                <input type="search"
                       id="search"
                       name="search"
                       value="{{ $search }}"
                       maxlength="100"
                       placeholder="Введите имя">

            </div>

            <button type="submit"
                    class="admin-button admin-button-primary">

                Найти

            </button>

            <a href="{{ route(
                $blockedOnly
                    ? 'moderation.blocks.index'
                    : 'moderation.users.index'
            ) }}"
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
                    <th>Роль</th>
                    <th>Регистрация</th>
                    <th>Статус</th>
                    <th>Причина блокировки</th>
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

                        <td>

                            <span class="management-role
                                {{ $user->isModerator()
                                    ? 'management-role-moderator'
                                    : 'management-role-reader' }}">

                                {{ $user->role?->name }}

                            </span>

                        </td>

                        <td>

                            {{ $user->created_at?->format('d.m.Y') }}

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

                        <td class="moderation-reason">

                            @if ($user->isBlocked())

                                <p>

                                    {{ $user->block_reason ?: 'Не указана' }}

                                </p>

                                <small class="management-muted">

                                    {{ $user->blocked_at?->format('d.m.Y H:i') }}

                                </small>

                                @if ($user->blockedBy)

                                    <small class="moderation-blocked-by">

                                        Заблокировал:
                                        {{ $user->blockedBy->username }}

                                    </small>

                                @endif

                            @else

                                —

                            @endif

                        </td>

                        <td class="moderation-actions-cell">

                            @include('moderation.partials.block-actions', [
                                'user' => $user
                            ])

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="7"
                            class="management-empty">

                            {{ $blockedOnly
                                ? 'Заблокированные пользователи не найдены.'
                                : 'Пользователи не найдены.' }}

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
