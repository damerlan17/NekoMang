<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Вход — NekoMang</title>

    <link rel="stylesheet"
          href="{{ asset('css/auth.css') }}">
</head>
<body>

<header class="header">
    <a href="{{ route('home') }}" class="logo">
        NekoMang
    </a>
</header>

<main class="auth-container">

    <section class="auth-card">

        <h1>С возвращением!</h1>

        <p class="subtitle">
            Войдите, чтобы продолжить читать
            и сохранять любимые истории.
        </p>

        @if (session('success'))
            <div class="success-message" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error-summary" role="alert">
                Кажется, войти не удалось.
                Проверьте почту и пароль — и попробуем ещё раз.
            </div>
        @endif

        <form action="{{ route('login.store') }}"
              method="POST"
              id="login-form">

            @csrf

            <div class="form-group">

                <label for="email">
                    Электронная почта
                </label>

                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="example@mail.ru"
                       autocomplete="username"
                       maxlength="255"
                       required>

                @error('email')
                <span class="error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <div class="form-group">

                <label for="password">
                    Пароль
                </label>

                <div class="password-field">

                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Введите пароль"
                           autocomplete="current-password"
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

            <label class="checkbox-group">

                <input type="checkbox"
                       name="remember"
                       value="1"
                    @checked(old('remember'))>

                <span>Запомнить меня</span>

            </label>

            <button type="submit"
                    id="login-button"
                    class="submit-button">

                Войти в аккаунт

            </button>

        </form>

        @if (Route::has('password.request'))
            <p class="auth-link">
                <a href="{{ route('password.request') }}">
                    Забыли пароль?
                </a>
            </p>
        @endif

        <p class="auth-link">
            Ещё нет аккаунта?

            <a href="{{ route('register') }}">
                Создать
            </a>
        </p>

        <a href="{{ route('home') }}"
           class="back-link">

            ← На главную

        </a>

    </section>

</main>

<footer class="footer">
    &copy; {{ date('Y') }} NekoMang
</footer>

<script src="{{ asset('js/auth.js') }}" defer></script>

</body>
</html>
