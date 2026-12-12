
document.addEventListener('DOMContentLoaded', () => {

    const password = document.getElementById('password');

    const confirmation = document.getElementById(
        'password_confirmation'
    );

    if (!password || !confirmation) {
        return;
    }

    const form = password.closest('form');
    const button = form.querySelector('button[type="submit"]');

    const touched = new Set();

    function createError(field) {
        const error = document.createElement('span');

        error.className = 'error';
        error.hidden = true;
        error.setAttribute('aria-live', 'polite');

        field.insertAdjacentElement('afterend', error);

        return error;
    }

    const passwordError = createError(password);
    const confirmationError = createError(confirmation);

    function showError(field, element, message) {

        field.setCustomValidity(message);

        const visible = Boolean(message) &&
            touched.has(field);

        element.textContent = visible ? message : '';
        element.hidden = !visible;

        field.setAttribute(
            'aria-invalid',
            String(visible)
        );

        field.style.borderColor = visible ? '#dc4444' : '';
    }

    function validate() {

        const value = password.value;

        let message = '';
        let confirmationMessage = '';

        if (Array.from(value).length < 8) {
            message = 'Минимум 8 символов.';
        } else if (!/\p{L}/u.test(value)) {
            message = 'Добавьте хотя бы одну букву.';
        } else if (!/[0-9]/.test(value)) {
            message = 'Добавьте хотя бы одну цифру.';
        } else if (new TextEncoder().encode(value).length > 72) {
            message = 'Максимум 72 байта.';
        }

        if (!confirmation.value) {
            confirmationMessage = 'Повторите пароль.';
        } else if (confirmation.value !== value) {
            confirmationMessage = 'Пароли не совпадают.';
        }

        showError(password, passwordError, message);

        showError(
            confirmation,
            confirmationError,
            confirmationMessage
        );

        button.disabled = !form.checkValidity();
    }

    [password, confirmation].forEach(field => {

        ['input', 'change', 'blur'].forEach(event => {

            field.addEventListener(event, () => {
                touched.add(field);
                validate();
            });
        });
    });

    form.addEventListener('input', validate);

    form.addEventListener('submit', event => {

        touched.add(password);
        touched.add(confirmation);

        validate();

        if (!form.checkValidity()) {
            event.preventDefault();
            form.reportValidity();
        }
    });

    window.addEventListener('pageshow', validate);

    validate();
});

