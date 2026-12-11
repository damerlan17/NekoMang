
@extends('layouts.app')

@section('title', 'Редактирование профиля')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/profile.css') }}">
@endpush

@push('scripts')

    <script src="{{ asset('nekomang/js/profile-validation.js') }}"
            defer></script>

    <script src="{{ asset('nekomang/js/avatar-validation.js') }}"
            defer></script>

@endpush
@section('content')

    @php
        $validationFields = [
            'username',
            'email',
            'avatar',
            'avatar_alt',
            'current_password',
            'password',
            'password_confirmation',
            'delete_password',
            'confirm_delete'
        ];
    @endphp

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

                        <img src="{{ asset('storage/' . $user->avatar_url) }}"
                             alt="{{ $user->avatar_alt ?? 'Аватар пользователя' }}"
                             width="120"
                             height="120">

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
                           aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}"
                           aria-describedby="username-client-error username-server-error"
                           required>

                    <span class="form-error"
                          id="username-client-error"
                          aria-live="polite"
                          hidden></span>

                    <span class="form-error"
                          id="username-server-error"
                          @if (!$errors->has('username')) hidden @endif>
                        {{ $errors->first('username') }}
                    </span>

                </div>

                <div class="profile-field">

                    <label for="email">Электронная почта</label>

                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           maxlength="255"
                           autocomplete="email"
                           aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                           aria-describedby="email-client-error email-server-error"
                           required>

                    <span class="form-error"
                          id="email-client-error"
                          aria-live="polite"
                          hidden></span>

                    <span class="form-error"
                          id="email-server-error"
                          @if (!$errors->has('email')) hidden @endif>
                        {{ $errors->first('email') }}
                    </span>

                </div>

                <div class="profile-field">

                    <label for="avatar">Загрузить аватар</label>

                    <input type="file"
                           id="avatar"
                           name="avatar"
                           accept="image/jpeg,image/png,image/webp"
                           aria-invalid="{{ $errors->has('avatar') ? 'true' : 'false' }}"
                           aria-describedby="avatar-hint avatar-client-error avatar-server-error">

                    <small id="avatar-hint">
                        JPG, PNG или WEBP. Максимальный размер — 2 МБ.
                        Разрешение — до 2048 × 2048.
                    </small>

                    <span class="form-error"
                          id="avatar-client-error"
                          aria-live="polite"
                          hidden></span>

                    <span class="form-error"
                          id="avatar-server-error"
                          @if (!$errors->has('avatar')) hidden @endif>
                        {{ $errors->first('avatar') }}
                    </span>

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
                           placeholder="Необязательное описание аватара"
                           aria-invalid="{{ $errors->has('avatar_alt') ? 'true' : 'false' }}"
                           aria-describedby="avatar_alt-client-error avatar_alt-server-error">

                    <span class="form-error"
                          id="avatar_alt-client-error"
                          aria-live="polite"
                          hidden></span>

                    <span class="form-error"
                          id="avatar_alt-server-error"
                          @if (!$errors->has('avatar_alt')) hidden @endif>
                        {{ $errors->first('avatar_alt') }}
                    </span>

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
                      class="profile-avatar-delete">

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
                Для изменения пароля необходимо подтвердить текущий пароль.
            </p>

            <form action="{{ route('profile.password') }}"
                  method="POST"
                  class="profile-form">

                @csrf
                @method('PATCH')

                <div class="profile-field">

                    <label for="current_password">
                        Текущий пароль
                    </label>

                    <input type="password"
                           id="current_password"
                           name="current_password"
                           autocomplete="current-password"
                           aria-invalid="{{ $errors->has('current_password') ? 'true' : 'false' }}"
                           aria-describedby="current_password-client-error current_password-server-error"
                           required>

                    <span class="form-error"
                          id="current_password-client-error"
                          aria-live="polite"
                          hidden></span>

                    <span class="form-error"
                          id="current_password-server-error"
                          @if (!$errors->has('current_password')) hidden @endif>
                        {{ $errors->first('current_password') }}
                    </span>

                </div>

                <div class="profile-field">

                    <label for="password">Новый пароль</label>

                    <input type="password"
                           id="password"
                           name="password"
                           minlength="8"
                           maxlength="72"
                           autocomplete="new-password"
                           placeholder="Минимум 8 символов"
                           aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                           aria-describedby="password-client-error password-server-error"
                           required>

                    <span class="form-error"
                          id="password-client-error"
                          aria-live="polite"
                          hidden></span>

                    <span class="form-error"
                          id="password-server-error"
                          @if (!$errors->has('password')) hidden @endif>
                        {{ $errors->first('password') }}
                    </span>

                </div>

                <div class="profile-field">

                    <label for="password_confirmation">
                        Подтверждение нового пароля
                    </label>

                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           maxlength="72"
                           autocomplete="new-password"
                           placeholder="Повторите новый пароль"
                           aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}"
                           aria-describedby="password_confirmation-client-error password_confirmation-server-error"
                           required>

                    <span class="form-error"
                          id="password_confirmation-client-error"
                          aria-live="polite"
                          hidden></span>

                    <span class="form-error"
                          id="password_confirmation-server-error"
                          @if (!$errors->has('password_confirmation')) hidden @endif>
                        {{ $errors->first('password_confirmation') }}
                    </span>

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
                               aria-invalid="{{ $errors->has('delete_password') ? 'true' : 'false' }}"
                               aria-describedby="delete_password-client-error delete_password-server-error"
                               required>

                        <span class="form-error"
                              id="delete_password-client-error"
                              aria-live="polite"
                              hidden></span>

                        <span class="form-error"
                              id="delete_password-server-error"
                              @if (!$errors->has('delete_password')) hidden @endif>
                            {{ $errors->first('delete_password') }}
                        </span>

                    </div>

                    <label class="profile-checkbox">

                        <input type="checkbox"
                               id="confirm_delete"
                               name="confirm_delete"
                               value="1"
                               aria-invalid="{{ $errors->has('confirm_delete') ? 'true' : 'false' }}"
                               aria-describedby="confirm_delete-client-error confirm_delete-server-error"
                               required>

                        <span>
                            Я понимаю, что восстановить аккаунт будет невозможно.
                        </span>

                    </label>

                    <span class="form-error"
                          id="confirm_delete-client-error"
                          aria-live="polite"
                          hidden></span>

                    <span class="form-error"
                          id="confirm_delete-server-error"
                          @if (!$errors->has('confirm_delete')) hidden @endif>
                        {{ $errors->first('confirm_delete') }}
                    </span>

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
