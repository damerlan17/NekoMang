
document.addEventListener('DOMContentLoaded', function () {

    const avatar = document.getElementById('avatar');

    if (!avatar) {
        return;
    }

    const form = avatar.closest('form');
    const button = form.querySelector('button[type="submit"]');
    const error = document.getElementById('avatar-client-error');

    let checking = false;
    let version = 0;

    function showError(message) {

        avatar.setCustomValidity(message);

        avatar.setAttribute(
            'aria-invalid',
            message ? 'true' : 'false'
        );

        if (error) {
            error.textContent = message;
            error.hidden = !message;
        }

        button.disabled = checking || !form.checkValidity();
    }

    avatar.addEventListener('change', function () {

        const currentVersion = ++version;

        const file = avatar.files[0];

        checking = false;

        showError('');

        if (!file) {
            return;
        }

        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {

            showError('Допустимые форматы: JPG, PNG и WEBP.');

            return;
        }

        if (file.size > 2097152) {

            const size = (file.size / 1048576).toFixed(2);

            showError(
                'Размер файла — ' + size +
                ' МБ. Максимально допустимый размер — 2 МБ.'
            );

            return;
        }

        checking = true;

        button.disabled = true;

        const image = new Image();

        const url = URL.createObjectURL(file);

        image.onload = function () {

            URL.revokeObjectURL(url);

            if (currentVersion !== version) {
                return;
            }

            checking = false;

            const width = image.naturalWidth;
            const height = image.naturalHeight;

            if (width > 2048 || height > 2048) {

                showError(
                    'Разрешение изображения — ' +
                    width + ' × ' + height +
                    '. Максимум — 2048 × 2048.'
                );

                return;
            }

            showError('');
        };

        image.onerror = function () {

            URL.revokeObjectURL(url);

            if (currentVersion !== version) {
                return;
            }

            checking = false;

            showError('Не удалось прочитать изображение.');
        };

        image.src = url;
    });

    form.addEventListener('submit', function (event) {

        if (checking || !avatar.checkValidity()) {

            event.preventDefault();

            avatar.reportValidity();
        }
    });
});
