
document.addEventListener('DOMContentLoaded', function () {

    // Проверка формы отзыва.
    const reviewForms = document.querySelectorAll(
        '.reviews-form-panel form'
    );

    reviewForms.forEach(function (form) {

        const ratings = form.querySelectorAll(
            'input[name="rating"]'
        );

        const comment = form.querySelector(
            'textarea[name="comment"]'
        );

        const button = form.querySelector(
            'button[type="submit"]'
        );

        if (!ratings.length || !comment || !button) {
            return;
        }

        const fieldset = form.querySelector(
            '.reviews-rating-field'
        );

        const ratingError = document.createElement('p');

        ratingError.className = 'form-error';
        ratingError.setAttribute('aria-live', 'polite');
        ratingError.hidden = true;

        fieldset.after(ratingError);

        const counter = document.createElement('small');

        counter.className = 'content-counter';
        counter.setAttribute('aria-live', 'polite');

        comment.after(counter);

        const commentError = document.createElement('p');

        commentError.className = 'form-error';
        commentError.hidden = true;

        counter.after(commentError);

        let ratingTouched = false;

        function validateReview() {

            const selected = form.querySelector(
                'input[name="rating"]:checked'
            );

            const rating = selected
                ? Number(selected.value)
                : 0;

            const ratingValid =
                Number.isInteger(rating) &&
                rating >= 1 &&
                rating <= 5;

            const length = Array.from(comment.value).length;
            const commentValid = length <= 2000;

            counter.textContent = length + ' / 2000 символов';

            counter.classList.toggle(
                'content-counter-limit',
                length >= 2000
            );

            ratingError.textContent =
                'Выберите оценку от 1 до 5.';

            ratingError.hidden =
                ratingValid || !ratingTouched;

            fieldset.classList.toggle(
                'content-rating-invalid',
                !ratingValid && ratingTouched
            );

            commentError.textContent =
                'Отзыв не должен превышать 2000 символов.';

            commentError.hidden = commentValid;

            comment.setCustomValidity(
                commentValid ? '' : commentError.textContent
            );

            comment.setAttribute(
                'aria-invalid',
                commentValid ? 'false' : 'true'
            );

            button.disabled =
                !ratingValid || !commentValid;

            return ratingValid && commentValid;
        }

        ratings.forEach(function (input) {

            input.addEventListener('change', function () {

                ratingTouched = true;
                validateReview();

            });

        });

        comment.addEventListener('input', function () {

            ratingTouched = true;
            validateReview();

        });

        form.addEventListener('submit', function (event) {

            ratingTouched = true;

            if (!validateReview()) {
                event.preventDefault();
            }

        });

        window.addEventListener(
            'pageshow',
            validateReview
        );

        validateReview();

    });


    // Проверка статуса библиотеки.
    const libraryStatus = document.getElementById(
        'library-status'
    );

    if (libraryStatus) {

        const form = libraryStatus.closest('form');

        const button = form.querySelector(
            'button[type="submit"]'
        );

        const allowedStatuses = Array.from(
            libraryStatus.options
        ).map(function (option) {
            return option.value;
        });

        const error = document.createElement('p');

        error.className = 'form-error';
        error.setAttribute('aria-live', 'polite');
        error.hidden = true;

        libraryStatus.after(error);

        function validateStatus() {

            const valid =
                libraryStatus.value !== '' &&
                allowedStatuses.includes(libraryStatus.value);

            error.textContent =
                'Выберите допустимый статус чтения.';

            error.hidden = valid;

            libraryStatus.setCustomValidity(
                valid ? '' : error.textContent
            );

            libraryStatus.setAttribute(
                'aria-invalid',
                valid ? 'false' : 'true'
            );

            if (button) {
                button.disabled = !valid;
            }

            return valid;
        }

        libraryStatus.addEventListener(
            'change',
            validateStatus
        );

        form.addEventListener('submit', function (event) {

            if (!validateStatus()) {
                event.preventDefault();
            }

        });

        validateStatus();

    }

});
