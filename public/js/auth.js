/*
 * Показ и скрытие пароля на страницах входа, регистрации
 * и восстановления доступа.
 */

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const field = button.closest('.password-field');
    const input = field ? field.querySelector('input') : null;

    if (!input) {
        return;
    }

    const label = button.querySelector('span');

    button.addEventListener('click', () => {
        const isHidden = input.type === 'password';

        input.type = isHidden ? 'text' : 'password';

        button.setAttribute('aria-pressed', String(isHidden));
        button.setAttribute(
            'aria-label',
            isHidden ? 'Скрыть пароль' : 'Показать пароль'
        );

        if (label) {
            label.textContent = isHidden ? 'Скрыть' : 'Показать';
        }

        input.focus({ preventScroll: true });
    });
});
