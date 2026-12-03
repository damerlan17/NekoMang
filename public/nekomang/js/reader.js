
'use strict';

document.addEventListener('DOMContentLoaded', function () {

    const reader = document.getElementById('reader');

    if (!reader) {
        return;
    }

    const storageKey = 'nekomang.reader.settings.v1';

    const themeSelect = document.getElementById('reader-theme');
    const widthSelect = document.getElementById('reader-width');
    const resetButton = document.getElementById('reader-reset-settings');
    const settingsPanel = document.getElementById('reader-settings');
    const keyboardHint = document.getElementById('reader-keyboard-hint');

    const image = document.getElementById('reader-image');
    const imageError = document.getElementById('reader-image-error');

    const allowedThemes = ['light', 'dark'];
    const allowedWidths = ['narrow', 'normal', 'wide'];

    const defaultSettings = {
        theme: 'light',
        width: 'normal'
    };

    let settings = { ...defaultSettings };
    let navigating = false;

    // Проверка сохранённых настроек.

    function normalizeSettings(value) {

        const result = { ...defaultSettings };

        if (!value || typeof value !== 'object') {
            return result;
        }

        if (allowedThemes.includes(value.theme)) {
            result.theme = value.theme;
        }

        if (allowedWidths.includes(value.width)) {
            result.width = value.width;
        }

        return result;

    }

    // Загрузка настроек.

    function loadSettings() {

        try {

            const saved = localStorage.getItem(storageKey);

            settings = saved
                ? normalizeSettings(JSON.parse(saved))
                : { ...defaultSettings };

        } catch (error) {

            // Сохраняем текущее состояние,
            // если хранилище недоступно.

        }

    }

    // Сохранение настроек.

    function saveSettings() {

        try {

            localStorage.setItem(
                storageKey,
                JSON.stringify(settings)
            );

        } catch (error) {

            // Чтение работает без localStorage.

        }

    }

    // Применение настроек.

    function applySettings() {

        reader.dataset.theme = settings.theme;
        reader.dataset.width = settings.width;

        if (themeSelect) {
            themeSelect.value = settings.theme;
        }

        if (widthSelect) {
            widthSelect.value = settings.width;
        }

    }

    // Начальная настройка.

    loadSettings();
    applySettings();

    if (settingsPanel) {
        settingsPanel.hidden = false;
    }

    if (keyboardHint) {
        keyboardHint.hidden = false;
    }

    // Изменение темы.

    if (themeSelect) {

        themeSelect.addEventListener('change', function () {

            if (!allowedThemes.includes(this.value)) {
                return;
            }

            settings.theme = this.value;

            applySettings();
            saveSettings();

        });

    }

    // Изменение ширины.

    if (widthSelect) {

        widthSelect.addEventListener('change', function () {

            if (!allowedWidths.includes(this.value)) {
                return;
            }

            settings.width = this.value;

            applySettings();
            saveSettings();

        });

    }

    // Сброс настроек.

    if (resetButton) {

        resetButton.addEventListener('click', function () {

            settings = { ...defaultSettings };

            applySettings();
            saveSettings();

        });

    }

    // Синхронизация настроек между вкладками.

    window.addEventListener('storage', function (event) {

        if (
            event.key !== storageKey &&
            event.key !== null
        ) {
            return;
        }

        loadSettings();
        applySettings();

    });

    // Обработка отсутствующего изображения.

    function showImageError() {

        if (image) {
            image.hidden = true;
        }

        if (imageError) {
            imageError.hidden = false;
        }

    }

    function showImage() {

        if (image) {
            image.hidden = false;
        }

        if (imageError) {
            imageError.hidden = true;
        }

    }

    if (image) {

        image.addEventListener('error', showImageError);
        image.addEventListener('load', showImage);

        if (image.complete) {

            if (image.naturalWidth === 0) {
                showImageError();
            } else {
                showImage();
            }

        }

    }

    // Проверка активного элемента.

    function isInteractiveElement(target) {

        if (!(target instanceof Element)) {
            return false;
        }

        return Boolean(
            target.closest(
                'input, textarea, select, button, summary, a, [contenteditable]'
            ) ||
            target.isContentEditable
        );

    }

    // Управление стрелками клавиатуры.

    document.addEventListener('keydown', function (event) {

        if (
            event.defaultPrevented ||
            event.repeat ||
            event.isComposing ||
            event.ctrlKey ||
            event.altKey ||
            event.metaKey ||
            event.shiftKey ||
            navigating
        ) {
            return;
        }

        if (isInteractiveElement(event.target)) {
            return;
        }

        let destination = '';

        switch (event.key) {

            case 'ArrowLeft':
                destination = reader.dataset.previousUrl || '';
                break;

            case 'ArrowRight':
                destination = reader.dataset.nextUrl || '';
                break;

            default:
                return;

        }

        if (!destination) {
            return;
        }

        event.preventDefault();

        navigating = true;

        window.location.assign(destination);

    });

    // Восстановление при навигации браузера.

    window.addEventListener('pageshow', function () {

        navigating = false;

        loadSettings();
        applySettings();

        if (image && image.complete) {

            if (image.naturalWidth === 0) {
                showImageError();
            } else {
                showImage();
            }

        }

    });

});
