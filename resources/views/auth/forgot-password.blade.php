<!DOCTYPE html>
<html lang="ru">
<head>
    <link rel="stylesheet" href="{{ asset('nekomang/css/custom/layout.css') }}">
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Восстановление пароля — NekoMang</title>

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

        <h1>Забыли пароль?</h1>

        <p class="subtitle">
            Это бывает. Укажите почту, указанную при регистрации,
            и мы пришлём ссылку для восстановления.
        </p>

        @if (session('success'))

            <div class="success-message" role="status">
                {{ session('success') }}
            </div>

        @endif

        <form action="{{ route('password.email') }}"
              method="POST">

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
                       autocomplete="email"
                       maxlength="255"
                       required>

                @error('email')
                <span class="error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <button type="submit"
                    class="submit-button">

                Отправить ссылку

            </button>

        </form>

        <p class="auth-note">
            Письмо иногда попадает в спам — загляните и туда.
        </p>

        <p class="auth-link">

            <a href="{{ route('login') }}">
                Вспомнили пароль? Войти
            </a>

        </p>

        <a href="{{ route('home') }}"
           class="back-link">

            ← На главную

        </a>

    </section>

</main>

@include('partials.footer')

</body>
</html>
