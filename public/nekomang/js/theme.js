(function () {
    'use strict';

    const storageKey = 'nekomang.site.theme.v1';
    const root = document.documentElement;

    function getSavedTheme() {
        try {
            return localStorage.getItem(storageKey) === 'warm'
                ? 'warm'
                : 'light';
        } catch {
            return 'light';
        }
    }

    function applyTheme(theme) {
        const currentTheme = theme === 'warm'
            ? 'warm'
            : 'light';

        root.dataset.siteTheme = currentTheme;

        document.querySelectorAll('.theme-toggle')
            .forEach(function (button) {

                const label = currentTheme === 'warm'
                    ? 'Включить светлую тему'
                    : 'Включить тёплую тёмную тему';

                button.title = label;

                button.setAttribute(
                    'aria-label',
                    label
                );

                button.setAttribute(
                    'aria-pressed',
                    String(currentTheme === 'warm')
                );
            });

        const meta = document.querySelector(
            'meta[name="theme-color"]'
        );

        if (meta) {
            meta.content = currentTheme === 'warm'
                ? '#2C241E'
                : '#1A1A2E';
        }
    }

    applyTheme(getSavedTheme());

    document.addEventListener('DOMContentLoaded', function () {

        applyTheme(root.dataset.siteTheme);

        document.querySelectorAll('.theme-toggle')
            .forEach(function (button) {

                button.addEventListener('click', function () {

                    const nextTheme =
                        root.dataset.siteTheme === 'warm'
                            ? 'light'
                            : 'warm';

                    applyTheme(nextTheme);

                    try {
                        localStorage.setItem(
                            storageKey,
                            nextTheme
                        );
                    } catch {
                        // Тема работает без сохранения.
                    }
                });
            });
    });

    window.addEventListener('storage', function (event) {
        if (event.key === storageKey || event.key === null) {
            applyTheme(getSavedTheme());
        }
    });

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            applyTheme(getSavedTheme());
        }
    });

})();
