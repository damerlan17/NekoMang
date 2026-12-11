
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Вход — NekoMang</title>

    <script src="{{ asset('nekomang/js/theme.js') }}"></script>

    <link rel="stylesheet"
          href="{{ asset('css/auth.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/theme.css') }}">

    <style>
        .validation-error {
            display: block;
            margin-top: 6px;
            font-size: 13px;
            line-height: 1.4;
            color: #b42318;
        }

        .validation-error[hidden],
        .error[hidden],
        .error-summary[hidden] {
            display: none !important;
        }

        .form-group input[aria-invalid="true"] {
            border-color: #dc4444 !important;
        }

        .form-group input[aria-invalid="true"]:focus {
            box-shadow: 0 0 0 2px rgba(220, 68, 68, 0.12);
        }

        .submit-button:disabled {
            background: #d4d4d4 !important;
            color: #555 !important;
            cursor: not-allowed;
            opacity: 1;
        }

        html[data-site-theme="warm"] .validation-error,
        html[data-site-theme="warm"] .error {
            color: #ffaaa0 !important;
        }

        html[data-site-theme="warm"] .error-summary {
            background: #422923 !important;
            color: #ffb5a7 !important;
            border-color: #b66a5b !important;
        }

        html[data-site-theme="warm"] .submit-button:disabled {
            background: #51463c !important;
            color: #c9b9a8 !important;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('nekomang/css/custom/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('nekomang/css/custom/header.css') }}">
</head>

<body>

@include('partials.header')

<main class="auth-container">

    <section class="auth-card">

        <h1>Вход</h1>

        <p class="subtitle">
            Войдите в свой аккаунт NekoMang
        </p>

        @if (session('success'))
            <div class="success-message" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error-summary"
                 id="login-error-summary"
                 role="alert">

                Не удалось выполнить вход.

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
                       aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                       aria-describedby="email-error{{ $errors->has('email') ? ' email-server-error' : '' }}"
                       required>

                <span class="validation-error"
                      id="email-error"
                      aria-live="polite"
                      hidden></span>

                @error('email')
                <span class="error"
                      id="email-server-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <div class="form-group">

                <label for="password">
                    Пароль
                </label>

                <input type="password"
                       id="password"
                       name="password"
                       placeholder="Введите пароль"
                       autocomplete="current-password"
                       aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                       aria-describedby="password-error{{ $errors->has('password') ? ' password-server-error' : '' }}"
                       required>

                <span class="validation-error"
                      id="password-error"
                      aria-live="polite"
                      hidden></span>

                @error('password')
                <span class="error"
                      id="password-server-error">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            <label class="checkbox-group">

                <input type="checkbox"
                       id="remember"
                       name="remember"
                       value="1"
                    @checked(old('remember'))>

                <span>Запомнить меня</span>

            </label>

            @error('remember')
            <span class="error">
                    {{ $message }}
                </span>
            @enderror

            <button type="submit"
                    id="login-button"
                    class="submit-button">

                Войти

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

            Нет аккаунта?

            <a href="{{ route('register') }}">
                Зарегистрироваться
            </a>

        </p>

        <a href="{{ route('home') }}"
           class="back-link">

            Вернуться на главную

        </a>

    </section>

</main>

<footer class="footer">
    &copy; {{ date('Y') }} NekoMang
</footer>

<script>
    const form = document.getElementById('login-form');

    const email = document.getElementById('email');

    const password = document.getElementById('password');

    const button = document.getElementById('login-button');

    const fields = [email, password];

    const touched = new Set();

    function showError(field, message) {

        const error = document.getElementById(
            field.id + '-error'
        );

        const serverError = document.getElementById(
            field.id + '-server-error'
        );

        field.setCustomValidity(message);

        const visibleError =
            message !== '' && touched.has(field.id);

        const hasServerError =
            serverError && !serverError.hidden;

        field.setAttribute(
            'aria-invalid',
            String(visibleError || Boolean(hasServerError))
        );

        if (error) {

            error.textContent =
                visibleError ? message : '';

            error.hidden = !visibleError;
        }
    }

    function validateForm() {

        let emailError = '';

        let passwordError = '';

        email.setCustomValidity('');

        if (email.value.trim() === '') {

            emailError = 'Введите электронную почту.';

        } else if (email.validity.typeMismatch) {

            emailError =
                'Введите корректную электронную почту.';

        } else if (email.value.length > 255) {

            emailError =
                'Электронная почта слишком длинная.';
        }

        if (password.value.length === 0) {

            passwordError = 'Введите пароль.';
        }

        showError(email, emailError);

        showError(password, passwordError);

        button.disabled = !form.checkValidity();
    }

    function clearServerErrors(field) {

        const serverError = document.getElementById(
            field.id + '-server-error'
        );

        if (serverError) {

            serverError.hidden = true;
        }

        const emailServerError = document.getElementById(
            'email-server-error'
        );

        if (
            emailServerError &&
            emailServerError.textContent.trim() ===
            'Неверная электронная почта или пароль.'
        ) {

            emailServerError.hidden = true;
        }

        const summary = document.getElementById(
            'login-error-summary'
        );

        const remainingErrors = form.querySelectorAll(
            '.error:not([hidden])'
        );

        if (summary && remainingErrors.length === 0) {

            summary.hidden = true;
        }
    }

    fields.forEach(function (field) {

        function handleChange() {

            touched.add(field.id);

            clearServerErrors(field);

            validateForm();
        }

        field.addEventListener('input', handleChange);

        field.addEventListener('change', handleChange);

        field.addEventListener('blur', function () {

            touched.add(field.id);

            validateForm();
        });
    });

    form.addEventListener('submit', function (event) {

        fields.forEach(function (field) {

            touched.add(field.id);
        });

        validateForm();

        if (!form.checkValidity()) {

            event.preventDefault();

            form.reportValidity();
        }
    });

    window.addEventListener('pageshow', validateForm);

    validateForm();
</script>

    <script src="{{ asset('nekomang/js/header.js') }}" defer></script>
</body>
</html>
