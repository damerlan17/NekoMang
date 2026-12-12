
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Регистрация — NekoMang</title>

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

        .validation-error[hidden] {
            display: none;
        }

        .form-group input.field-invalid {
            border-color: #dc4444 !important;
        }

        .form-group input.field-invalid:focus {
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

        <h1>Регистрация</h1>

        <p class="subtitle">
            Создайте свой аккаунт в NekoMang
        </p>

        @if (session('success'))
            <div class="success-message" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="error-summary" role="alert">
                Проверьте правильность введённых данных.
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
                       aria-describedby="username-error username-server-error"
                       required>

                <span class="validation-error"
                      id="username-error"
                      aria-live="polite"
                      hidden></span>

                @error('username')
                <span class="error"
                      id="username-server-error">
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
                       aria-describedby="email-error email-server-error"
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
                       placeholder="От 8 символов, буквы и цифры"
                       autocomplete="new-password"
                       minlength="8"
                       maxlength="72"
                       aria-describedby="password-error password-server-error"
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

            <div class="form-group">

                <label for="password_confirmation">
                    Повторите пароль
                </label>

                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       placeholder="Повторите пароль"
                       autocomplete="new-password"
                       maxlength="72"
                       aria-describedby="password_confirmation-error"
                       required>

                <span class="validation-error"
                      id="password_confirmation-error"
                      aria-live="polite"
                      hidden></span>

            </div>

            <label class="checkbox-group">

                <input type="checkbox"
                       id="terms"
                       name="terms"
                       value="1"
                       aria-describedby="terms-error terms-server-error"
                       @checked(old('terms'))
                       required>

                <span>
                    Я согласен с правилами использования
                    системы и обработкой персональных данных.
                </span>

            </label>

            <span class="validation-error"
                  id="terms-error"
                  aria-live="polite"
                  hidden></span>

            @error('terms')
            <span class="error"
                  id="terms-server-error">
                    {{ $message }}
                </span>
            @enderror

            <button type="submit"
                    id="register-button"
                    class="submit-button">

                Зарегистрироваться

            </button>

        </form>

        <p class="auth-link">
            Уже есть аккаунт?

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
                    Восстановить доступ
                </a>
            </p>
        @endif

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
    const form = document.getElementById('register-form');

    const username = document.getElementById('username');
    const email = document.getElementById('email');
    const password = document.getElementById('password');

    const confirmation = document.getElementById(
        'password_confirmation'
    );

    const terms = document.getElementById('terms');

    const button = document.getElementById(
        'register-button'
    );

    const fields = [
        username,
        email,
        password,
        confirmation,
        terms
    ];

    const touched = new Set();

    function showError(field, message) {

        const error = document.getElementById(
            field.id + '-error'
        );

        const serverError = document.getElementById(
            field.id + '-server-error'
        );

        field.setCustomValidity(message);

        const visibleError = message !== '' &&
            touched.has(field.id);

        const hasServerError =
            serverError && !serverError.hidden;

        field.classList.toggle(
            'field-invalid',
            visibleError || Boolean(hasServerError)
        );

        field.setAttribute(
            'aria-invalid',
            String(visibleError || Boolean(hasServerError))
        );

        if (error) {
            error.textContent = visibleError ? message : '';
            error.hidden = !visibleError;
        }
    }

    function validateForm() {

        let usernameError = '';
        let emailError = '';
        let passwordError = '';
        let confirmationError = '';
        let termsError = '';

        const usernameLength =
            Array.from(username.value.trim()).length;

        if (usernameLength === 0) {

            usernameError = 'Введите имя пользователя.';

        } else if (usernameLength < 3) {

            usernameError = 'Минимум 3 символа.';

        } else if (usernameLength > 50) {

            usernameError = 'Максимум 50 символов.';
        }

        email.setCustomValidity('');

        if (email.value.trim() === '') {

            emailError = 'Введите электронную почту.';

        } else if (
            email.validity.typeMismatch ||
            email.value.length > 255
        ) {

            emailError = 'Введите корректную электронную почту.';
        }

        const passwordLength =
            Array.from(password.value).length;

        const passwordBytes =
            new TextEncoder().encode(password.value).length;

        if (passwordLength === 0) {

            passwordError = 'Введите пароль.';

        } else if (passwordLength < 8) {

            passwordError = 'Пароль должен содержать минимум 8 символов.';

        } else if (!/\p{L}/u.test(password.value)) {

            passwordError = 'Пароль должен содержать хотя бы одну букву.';

        } else if (!/[0-9]/.test(password.value)) {

            passwordError = 'Пароль должен содержать хотя бы одну цифру.';

        } else if (passwordBytes > 72) {

            passwordError = 'Пароль слишком длинный. Максимум 72 байта.';
        }

        if (confirmation.value === '') {

            confirmationError = 'Повторите пароль.';

        } else if (password.value !== confirmation.value) {

            confirmationError = 'Пароли не совпадают.';
        }

        if (!terms.checked) {

            termsError = 'Необходимо принять условия использования.';
        }

        showError(username, usernameError);
        showError(email, emailError);
        showError(password, passwordError);
        showError(confirmation, confirmationError);
        showError(terms, termsError);

        button.disabled = !form.checkValidity();
    }

    fields.forEach(function (field) {

        function handleChange() {

            touched.add(field.id);

            const serverError = document.getElementById(
                field.id + '-server-error'
            );

            if (serverError) {
                serverError.hidden = true;
                serverError.style.display = 'none';
            }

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
