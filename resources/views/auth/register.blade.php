
<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="stylesheet" href="{{ asset('nekomang/css/custom/layout.css') }}">
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Регистрация — NekoMang</title>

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

        <h1>Давайте знакомиться</h1>

        <p class="subtitle">
            Создайте аккаунт — и все ваши истории,
            закладки и оценки будут под рукой.
        </p>

        @if (session('success'))
            <div class="success-message" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error-summary" role="alert">
                Почти получилось! Проверьте поля,
                отмеченные ниже.
            </div>
        @endif

        <form action="{{ route('register.store') }}"
              method="POST"
              id="register-form">

            @csrf

            <div class="form-group">

                <label for="username">
                    Имя пользователя
                </label>

                <input type="text"
                       id="username"
                       name="username"
                       value="{{ old('username') }}"
                       placeholder="Введите никнейм"
                       autocomplete="username"
                       minlength="3"
                       maxlength="50"
                       required>

                @error('username')
                <span class="error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <div class="form-group">

                <label for="email">
                    Электронная почта
                </label>

                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="example@mail.ru"
                       autocomplete="email"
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
                           placeholder="Повторите пароль"
                           autocomplete="new-password"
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

            <label class="checkbox-group">

                <input type="checkbox"
                       id="terms"
                       name="terms"
                       value="1"
                       @checked(old('terms'))
                       required>

                <span>
                    Я принимаю правила использования
                    и соглашаюсь на обработку персональных данных.
                </span>

            </label>

            @error('terms')
            <span class="error">
                    {{ $message }}
                </span>
            @enderror

            <button type="submit"
                    id="register-button"
                    class="submit-button">

                Создать аккаунт

            </button>

        </form>

        <p class="auth-link">
            Уже с нами?

            @if (Route::has('login'))
                <a href="{{ route('login') }}">
                    Войти
                </a>
            @else
                <span>Вход будет доступен после настройки</span>
            @endif
        </p>

        @if (Route::has('password.request'))
            <p class="auth-link">
                <a href="{{ route('password.request') }}">
                    Забыли пароль?
                </a>
            </p>
        @endif

        <a href="{{ route('home') }}"
           class="back-link">

            ← На главную

        </a>

    </section>

</main>

@include('partials.footer')

<script src="{{ asset('js/auth.js') }}" defer></script>

<script>
    const password = document.getElementById('password');

    const confirmation = document.getElementById(
        'password_confirmation'
    );

    function checkPasswords() {

        const passwordsMatch =
            password.value === confirmation.value;

        confirmation.setCustomValidity(
            passwordsMatch ? '' : 'Пароли не совпадают'
        );
    }

    password.addEventListener('input', checkPasswords);

    confirmation.addEventListener('input', checkPasswords);
</script>

</body>
</html>
