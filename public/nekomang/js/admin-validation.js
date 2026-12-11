
document.addEventListener('DOMContentLoaded', () => {
    let counter = 0;

    document.querySelectorAll('form').forEach(form => {
        if (form.method.toLowerCase() !== 'post') {
            return;
        }

        const fields = [...form.querySelectorAll(
            'input:not([type="hidden"]), select, textarea'
        )].filter(field => !field.disabled && !field.readOnly);

        const pending = new Set();

        function getError(field) {
            const value = field.value.trim();
            const validity = field.validity;

            if (field.required && (
                validity.valueMissing ||
                (field.type === 'text' && !value)
            )) {
                if (field.type === 'checkbox') {
                    return 'Подтвердите действие.';
                }

                if (field.type === 'file') {
                    return 'Выберите изображение.';
                }

                if (field.tagName === 'SELECT') {
                    return 'Выберите значение.';
                }

                return 'Заполните обязательное поле.';
            }

            if (validity.typeMismatch) {
                return 'Введите корректную электронную почту.';
            }

            if (validity.badInput) {
                return 'Введите корректное число.';
            }

            if (field.minLength > 0 && value &&
                [...value].length < field.minLength) {
                return `Минимум ${field.minLength} символов.`;
            }

            if (field.maxLength > 0 &&
                [...value].length > field.maxLength) {
                return `Максимум ${field.maxLength} символов.`;
            }

            if (validity.rangeUnderflow) {
                return `Минимальное значение — ${field.min}.`;
            }

            if (validity.rangeOverflow) {
                return `Максимальное значение — ${field.max}.`;
            }

            if (validity.stepMismatch) {
                return 'Введите число с допустимой точностью.';
            }

            if (validity.patternMismatch) {
                return 'Некорректный формат значения.';
            }

            if (field.type === 'file') {
                const files = [...field.files];
                const isCover = field.name === 'cover';
                const limit = isCover ? 5 : 10;

                if (files.length > 20) {
                    return 'Можно загрузить не более 20 изображений.';
                }

                for (const file of files) {
                    if (![
                        'image/jpeg',
                        'image/png',
                        'image/webp'
                    ].includes(file.type)) {
                        return 'Допустимые форматы: JPG, PNG, WEBP.';
                    }

                    if (file.size > limit * 1024 * 1024) {
                        return `Размер изображения не должен превышать ${limit} МБ.`;
                    }
                }
            }

            return '';
        }

        fields.forEach(field => {
            const error = document.createElement('span');

            error.id = `admin-validation-error-${++counter}`;
            error.className = 'admin-validation-error';
            error.setAttribute('aria-live', 'polite');
            error.hidden = true;

            const label = field.closest('label');

            (label || field).insertAdjacentElement(
                'afterend',
                error
            );

            const describedBy =
                field.getAttribute('aria-describedby') || '';

            field.setAttribute(
                'aria-describedby',
                `${describedBy} ${error.id}`.trim()
            );

            let version = 0;
            let imageError = '';

            function showError(message) {
                field.setCustomValidity(message);

                field.classList.toggle(
                    'admin-field-invalid',
                    Boolean(message)
                );

                field.setAttribute(
                    'aria-invalid',
                    message ? 'true' : 'false'
                );

                error.textContent = message;
                error.hidden = !message;

                return !message;
            }

            function validate() {
                field.setCustomValidity('');

                return showError(
                    getError(field) || imageError
                );
            }

            async function validateImage() {
                const current = ++version;

                pending.delete(field);
                imageError = '';

                if (!validate() || !field.files.length) {
                    return;
                }

                pending.add(field);

                try {
                    for (const file of field.files) {
                        const url = URL.createObjectURL(file);

                        try {
                            const image = new Image();

                            await new Promise((resolve, reject) => {
                                image.onload = resolve;
                                image.onerror = reject;
                                image.src = url;
                            });

                            if (current !== version) {
                                return;
                            }

                            if (field.name === 'cover' && (
                                image.naturalWidth > 6000 ||
                                image.naturalHeight > 6000
                            )) {
                                imageError =
                                    'Разрешение обложки — не более 6000 × 6000.';
                                break;
                            }
                        } finally {
                            URL.revokeObjectURL(url);
                        }
                    }
                } catch {
                    if (current === version) {
                        imageError =
                            'Не удалось прочитать изображение.';
                    }
                } finally {
                    if (current === version) {
                        pending.delete(field);
                        validate();
                    }
                }
            }

            if (field.type === 'file') {
                field.addEventListener('change', validateImage);
            } else {
                field.addEventListener('input', validate);
                field.addEventListener('change', validate);
                field.addEventListener('blur', validate);
            }

            field.addEventListener('invalid', validate);

            field.adminValidate = validate;
        });

        form.addEventListener('submit', event => {
            const results = fields.map(
                field => field.adminValidate()
            );

            if (pending.size > 0) {
                event.preventDefault();
                alert('Дождитесь завершения проверки изображений.');
                return;
            }

            if (results.includes(false) || !form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
            }
        });
    });
});
