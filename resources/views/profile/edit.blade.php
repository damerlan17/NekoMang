@extends('layouts.app')

@section('title', 'Редактирование профиля')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/profile.css') }}">
@endpush

@section('content')

    <div class="layout-container profile-page profile-edit-page">

        <nav class="profile-breadcrumb" aria-label="Хлебные крошки">

            <a href="{{ route('home') }}">Главная</a>

            <span aria-hidden="true">/</span>

            <a href="{{ route('profile.index') }}">Личный кабинет</a>

            <span aria-hidden="true">/</span>

            <span aria-current="page">Настройки</span>

        </nav>

        <h1 class="profile-page-title">Настройки профиля</h1>

        <section class="profile-card profile-settings-card">

            <h2>Основная информация</h2>

            <form action="{{ route('profile.update') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="profile-form">

                @csrf
                @method('PATCH')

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

                <div class="profile-field">

                    <label for="username">Имя пользователя</label>

                    <input type="text"
                           id="username"
                           name="username"
                           value="{{ old('username', $user->username) }}"
                           minlength="3"
                           maxlength="50"
                           autocomplete="username"
                           required>

                </div>

                <div class="profile-field">

                    <label for="email">Электронная почта</label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           maxlength="255"
                           autocomplete="email"
                           required>

                </div>

                <div class="profile-field">

                    <label for="avatar">Загрузить аватар</label>

                    <input type="file"
                           id="avatar"
                           name="avatar"
                           accept="image/jpeg,image/png,image/webp">

                    <small>
                        JPG, PNG или WEBP. Максимальный размер — 2 МБ.
                    </small>

                </div>

                <div class="profile-field">

                    <label for="avatar_alt">
                        Описание изображения
                    </label>

                    <input type="text"
                           id="avatar_alt"
                           name="avatar_alt"
                           maxlength="255"
                           value="{{ old('avatar_alt', $user->avatar_alt) }}"
                           placeholder="Необязательное описание аватара">

                </div>

                <div class="profile-actions">

                    <button type="submit" class="profile-button">
                        Сохранить изменения
                    </button>

                    <a href="{{ route('profile.index') }}"
                       class="profile-button profile-button-secondary">
                        Отмена
                    </a>

                </div>

            </form>

            @if ($user->avatar_url)

                <form action="{{ route('profile.avatar.destroy') }}"
                      method="POST"
                      class="profile-avatar-delete"
                      onsubmit="return confirm('Удалить аватар? Его можно будет загрузить снова.');">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="profile-button profile-button-secondary">
                        Удалить аватар
                    </button>

                </form>

            @endif

        </section>

        <section class="profile-card profile-settings-card">

            <h2>Изменение пароля</h2>

            <p class="profile-muted">
                Чтобы сменить пароль, сначала подтвердите текущий —
                так безопаснее.
            </p>

            <form action="{{ route('profile.password') }}"
                  method="POST"
                  class="profile-form">

                @csrf
                @method('PATCH')

                <div class="profile-field">

                    <label for="current_password">Текущий пароль</label>

                    <input type="password"
                           id="current_password"
                           name="current_password"
                           autocomplete="current-password"
                           required>

                </div>

                <div class="profile-field">

                    <label for="password">Новый пароль</label>

                    <input type="password"
                           id="password"
                           name="password"
                           minlength="8"
                           maxlength="72"
                           autocomplete="new-password"
                           required>

                </div>

                <div class="profile-field">

                    <label for="password_confirmation">
                        Подтверждение нового пароля
                    </label>

                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           minlength="8"
                           maxlength="72"
                           autocomplete="new-password"
                           required>

                </div>

                <div class="profile-actions">

                    <button type="submit" class="profile-button">
                        Изменить пароль
                    </button>

                </div>

            </form>

        </section>

        @unless ($user->isAdmin())

            <section class="profile-card profile-settings-card profile-danger">

                <h2>Удаление аккаунта</h2>

                <p>
                    После удаления аккаунта ваша библиотека,
                    избранное, прогресс чтения и отзывы будут
                    безвозвратно удалены.
                </p>

                <form action="{{ route('profile.destroy') }}"
                      method="POST"
                      class="profile-form">

                    @csrf
                    @method('DELETE')

                    <div class="profile-field">

                        <label for="delete_password">
                            Подтвердите текущий пароль
                        </label>

                        <input type="password"
                               id="delete_password"
                               name="delete_password"
                               autocomplete="current-password"
                               required>

                    </div>

                    <label class="profile-checkbox">

                        <input type="checkbox"
                               name="confirm_delete"
                               value="1"
                               required>

                        <span>
                        Я понимаю, что восстановить аккаунт будет невозможно.
                    </span>

                    </label>

                    <div class="profile-actions">

                        <button type="submit"
                                class="profile-button profile-button-danger">
                            Удалить аккаунт
                        </button>

                    </div>

                </form>

            </section>

        @endunless

        <a href="{{ route('profile.index') }}"
           class="profile-back-link">
            ← Вернуться в личный кабинет
        </a>

    </div>

@endsection
