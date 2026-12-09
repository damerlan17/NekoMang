<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="stylesheet" href="{{ asset('nekomang/css/custom/layout.css') }}">
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Новый пароль — NekoMang</title>

    <link rel="stylesheet"
          href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('nekomang/css/custom/header.css') }}">
    <link rel="stylesheet" href="{{ asset('nekomang/css/custom/footer.css') }}">
    @include('partials.theme-head')
</head>
<body>

@include('partials.header')

<main class="auth-container">

    <section class="auth-card">

        <h1>Придумаем новый пароль</h1>

        <p class="subtitle">
            Минимум 8 символов — и можно снова
            вернуться к любимым историям.
        </p>

        @if ($errors->any())

            <div class="error-summary" role="alert">
                Пароль пока не сохранился.
                Проверьте поля ниже.
            </div>

        @endif

        <form action="{{ route('password.update') }}"
              method="POST">

            @csrf

            <input type="hidden"
                   name="token"
                   value="{{ $token }}">

            <div class="form-group">

                <label for="email">
                    Электронная почта
                </label>

                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email', $email) }}"
                       autocomplete="email"
                       required>

                @error('email')
                <span class="error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <div class="form-group">

                <label for="password">
                    Новый пароль
                </label>

                <div class="password-field">

                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Минимум 8 символов"
                           autocomplete="new-password"
                           minlength="8"
                           maxlength="72"
                           required>

                    <button type="button"
                            class="password-toggle"
                            data-password-toggle
                            aria-label="Показать пароль"
                            aria-pressed="false">

                        <span aria-hidden="true">Показать</span>

                    </button>

                </div>

                @error('password')
                <span class="error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <div class="form-group">

                <label for="password_confirmation">
                    Повторите пароль
                </label>

                <div class="password-field">

                    <input type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           placeholder="Повторите новый пароль"
                           autocomplete="new-password"
                           minlength="8"
                           maxlength="72"
                           required>

                    <button type="button"
                            class="password-toggle"
                            data-password-toggle
                            aria-label="Показать пароль"
                            aria-pressed="false">

                        <span aria-hidden="true">Показать</span>

                    </button>

                </div>

            </div>

            <button type="submit"
                    class="submit-button">

                Сохранить пароль

            </button>

        </form>

        <p class="auth-link">

            <a href="{{ route('login') }}">
                Вернуться ко входу
            </a>

        </p>

    </section>

</main>

@include('partials.footer')

<script src="{{ asset('js/auth.js') }}" defer></script>

</body>
</html>
