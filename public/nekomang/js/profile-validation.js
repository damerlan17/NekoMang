
document.addEventListener('DOMContentLoaded', function () {

    const forms = document.querySelectorAll(
        '.profile-edit-page .profile-form'
    );

    forms.forEach(function (form) {

        const fields = Array.from(
            form.querySelectorAll(
                'input:not([type="hidden"]):not([name="avatar"])'
            )
        );

        const button = form.querySelector(
            'button[type="submit"]'
        );

        const touched = new Set();

        let avatarError = '';
        let avatarLoading = false;
        let avatarVersion = 0;

        function getField(name) {
            return form.elements.namedItem(name);
        }

        function getError(field) {

            const value = field.value;
            const length = Array.from(value).length;

            switch (field.name) {

                case 'username':

                    const usernameLength =
                        Array.from(value.trim()).length;

                    if (!usernameLength) {
                        return 'Введите имя пользователя.';
                    }

                    if (usernameLength < 3) {
                        return 'Имя должно содержать минимум 3 символа.';
                    }

                    if (usernameLength > 50) {
                        return 'Максимум 50 символов.';
                    }

                    break;

                case 'email':

                    if (!value.trim()) {
                        return 'Введите электронную почту.';
                    }

                    if (field.validity.typeMismatch) {
                        return 'Введите корректную электронную почту.';
                    }

                    if (length > 255) {
                        return 'Максимум 255 символов.';
                    }

                    break;

                case 'avatar':

                    return avatarError;

                case 'avatar_alt':

                    if (length > 255) {
                        return 'Описание не должно превышать 255 символов.';
                    }

                    break;

                case 'current_password':

                    if (!value) {
                        return 'Введите текущий пароль.';
                    }

                    break;

                case 'password':

                    if (!value) {
                        return 'Введите новый пароль.';
                    }

                    if (length < 8) {
                        return 'Пароль должен содержать минимум 8 символов.';
                    }

                    if (!/\p{L}/u.test(value)) {
                        return 'Пароль должен содержать хотя бы одну букву.';
                    }

                    if (!/[0-9]/.test(value)) {
                        return 'Пароль должен содержать хотя бы одну цифру.';
                    }

                    if (new TextEncoder().encode(value).length > 72) {
                        return 'Пароль слишком длинный.';
                    }

                    if (value === getField('current_password')?.value) {
                        return 'Новый пароль должен отличаться от текущего.';
                    }

                    break;

                case 'password_confirmation':

                    if (!value) {
                        return 'Повторите новый пароль.';
                    }

                    if (value !== getField('password')?.value) {
                        return 'Пароли не совпадают.';
                    }

                    break;

                case 'delete_password':

                    if (!value) {
                        return 'Введите текущий пароль.';
                    }

                    break;

                case 'confirm_delete':

                    if (!field.checked) {
                        return 'Подтвердите удаление аккаунта.';
                    }

                    break;
            }

            return '';
        }

        function showError(field, message) {

            const error = document.getElementById(
                field.name + '-client-error'
            );

            const serverError = document.getElementById(
                field.name + '-server-error'
            );

            field.setCustomValidity(message);

            const visible = Boolean(message) &&
                touched.has(field.name);

            const hasServerError =
                serverError && !serverError.hidden;

            field.setAttribute(
                'aria-invalid',
                String(visible || Boolean(hasServerError))
            );

            if (error) {
                error.textContent = visible ? message : '';
                error.hidden = !visible;
            }
        }

        function validateForm() {

            fields.forEach(function (field) {

                field.setCustomValidity('');

                showError(field, getError(field));
            });

            if (button) {
                button.disabled =
                    avatarLoading || !form.checkValidity();
            }
        }

        function clearServerError(field) {

            const error = document.getElementById(
                field.name + '-server-error'
            );

            if (error) {
                error.hidden = true;
            }
        }

        function validateAvatar(field) {

            const version = ++avatarVersion;

            avatarError = '';
            avatarLoading = false;

            const file = field.files[0];

            if (!file) {
                validateForm();
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {

                avatarError =
                    'Допустимые форматы: JPG, PNG и WEBP.';

                validateForm();
                return;
            }

            if (file.size > 2 * 1024 * 1024) {

                avatarError =
                    'Размер аватара не должен превышать 2 МБ.';

                validateForm();
                return;
            }

            avatarLoading = true;

            validateForm();

            const image = new Image();
            const url = URL.createObjectURL(file);

            image.onload = function () {

                URL.revokeObjectURL(url);

                if (version !== avatarVersion) {
                    return;
                }

                avatarLoading = false;

                if (
                    image.naturalWidth > 2048 ||
                    image.naturalHeight > 2048
                ) {

                    avatarError =
                        'Максимальное разрешение — 2048 × 2048.';
                }

                validateForm();
            };

            image.onerror = function () {

                URL.revokeObjectURL(url);

                if (version !== avatarVersion) {
                    return;
                }

                avatarLoading = false;

                avatarError =
                    'Не удалось прочитать изображение.';

                validateForm();
            };

            image.src = url;
        }

        fields.forEach(function (field) {

            function handleChange() {

                touched.add(field.name);

                clearServerError(field);

                if (field.type === 'file') {
                    validateAvatar(field);
                } else {
                    validateForm();
                }
            }

            field.addEventListener(
                'input',
                handleChange
            );

            field.addEventListener(
                'change',
                handleChange
            );

            field.addEventListener('blur', function () {

                touched.add(field.name);

                validateForm();
            });
        });

        form.addEventListener('submit', function (event) {

            fields.forEach(function (field) {
                touched.add(field.name);
            });

            validateForm();

            if (avatarLoading || !form.checkValidity()) {

                event.preventDefault();

                form.reportValidity();

                return;
            }

            if (getField('confirm_delete')) {

                const confirmed = window.confirm(
                    'Вы действительно хотите удалить аккаунт? ' +
                    'Это действие невозможно отменить.'
                );

                if (!confirmed) {
                    event.preventDefault();
                }
            }
        });

        window.addEventListener('pageshow', validateForm);

        validateForm();
    });
});
