
/**
 * NekoMang — Header
 *
 * Управление мобильной навигацией,
 * меню пользователя и клавиатурным фокусом.
 */

(() => {
    "use strict";

    function initializeHeader() {

        const header = document.querySelector("#site-header");

        if (!header) {
            return;
        }

        const menuToggle = header.querySelector(
            "#header-menu-toggle"
        );

        const navigation = header.querySelector(
            "#header-navigation"
        );

        const userMenu = header.querySelector(
            "#header-user-menu"
        );

        const userTrigger = userMenu
            ? userMenu.querySelector(".header-user-trigger")
            : null;

        if (!menuToggle || !navigation) {
            return;
        }

        // Контрольная ширина совпадает с header.css.

        const mobileMedia = window.matchMedia(
            "(max-width: 1000px)"
        );

        /**
         * Проверяет мобильный режим.
         */

        function isMobile() {
            return mobileMedia.matches;
        }

        /**
         * Проверяет состояние мобильного меню.
         */

        function isNavigationOpen() {
            return navigation.classList.contains("is-open");
        }

        /**
         * Проверяет состояние меню пользователя.
         */

        function isUserMenuOpen() {
            return Boolean(userMenu && userMenu.open);
        }

        /**
         * Закрывает меню пользователя.
         */

        function closeUserMenu(restoreFocus = false) {

            if (!isUserMenuOpen()) {
                return;
            }

            userMenu.open = false;

            if (restoreFocus && userTrigger) {
                userTrigger.focus();
            }
        }

        /**
         * Открывает мобильную навигацию.
         */

        function openNavigation() {

            if (!isMobile()) {
                return;
            }

            navigation.classList.add("is-open");

            menuToggle.setAttribute(
                "aria-expanded",
                "true"
            );

            menuToggle.setAttribute(
                "aria-label",
                "Закрыть меню"
            );
        }

        /**
         * Закрывает мобильную навигацию.
         */

        function closeNavigation(restoreFocus = false) {

            navigation.classList.remove("is-open");

            menuToggle.setAttribute(
                "aria-expanded",
                "false"
            );

            menuToggle.setAttribute(
                "aria-label",
                "Открыть меню"
            );

            closeUserMenu();

            if (restoreFocus && isMobile()) {
                menuToggle.focus();
            }
        }

        /**
         * Переключает мобильное меню.
         */

        function toggleNavigation() {

            if (!isMobile()) {
                return;
            }

            if (isNavigationOpen()) {
                closeNavigation(true);
            } else {
                openNavigation();
            }
        }

        /**
         * Обрабатывает изменение режима экрана.
         */

        function handleViewportChange() {

            const focusedElement = document.activeElement;

            const focusInsideNavigation =
                navigation.contains(focusedElement);

            const focusOnToggle =
                focusedElement === menuToggle;

            const focusInsideUserMenu =
                userMenu &&
                userMenu.contains(focusedElement);

            closeNavigation();

            if (isMobile() && focusInsideNavigation) {

                menuToggle.focus();

            } else if (!isMobile() && focusOnToggle) {

                const logo = header.querySelector(".site-logo");

                if (logo) {
                    logo.focus();
                }

            } else if (
                !isMobile() &&
                focusInsideUserMenu &&
                userTrigger
            ) {
                userTrigger.focus();
            }
        }

        // Кнопка открытия и закрытия мобильного меню.

        menuToggle.addEventListener(
            "click",
            toggleNavigation
        );

        /**
         * Закрытие меню при клике за его пределами.
         */

        document.addEventListener("click", event => {

            const target = event.target;

            if (!(target instanceof Node)) {
                return;
            }

            if (
                isUserMenuOpen() &&
                !userMenu.contains(target)
            ) {
                closeUserMenu(
                    userMenu.contains(document.activeElement)
                );
            }

            if (
                isMobile() &&
                isNavigationOpen() &&
                !header.contains(target)
            ) {

                const focusInsideNavigation =
                    navigation.contains(document.activeElement);

                closeNavigation(focusInsideNavigation);
            }
        });

        /**
         * Клавиатурное управление.
         *
         * Escape сначала закрывает меню профиля,
         * затем мобильную навигацию.
         */

        document.addEventListener("keydown", event => {

            if (event.key !== "Escape") {
                return;
            }

            if (isUserMenuOpen()) {

                event.preventDefault();

                closeUserMenu(true);

                return;
            }

            if (isMobile() && isNavigationOpen()) {

                event.preventDefault();

                closeNavigation(true);
            }
        });

        /**
         * Закрытие при переходе клавиатурного
         * фокуса за пределы шапки.
         */

        header.addEventListener("focusout", event => {

            const nextElement = event.relatedTarget;

            if (!(nextElement instanceof Node)) {
                return;
            }

            if (
                isUserMenuOpen() &&
                !userMenu.contains(nextElement)
            ) {
                closeUserMenu();
            }

            if (
                isMobile() &&
                isNavigationOpen() &&
                !header.contains(nextElement)
            ) {
                closeNavigation();
            }
        });

        /**
         * Отслеживание переключения между
         * компьютерным и мобильным режимами.
         */

        if (
            typeof mobileMedia.addEventListener === "function"
        ) {

            mobileMedia.addEventListener(
                "change",
                handleViewportChange
            );

        } else if (
            typeof mobileMedia.addListener === "function"
        ) {

            // Совместимость со старыми браузерами.

            mobileMedia.addListener(
                handleViewportChange
            );
        }

        /**
         * Сброс состояния при восстановлении
         * страницы из истории браузера.
         */

        window.addEventListener("pageshow", event => {

            if (event.persisted) {
                handleViewportChange();
            }
        });

        /**
         * Начальное состояние.
         *
         * Убираем резервный класс только после
         * подключения всех обработчиков.
         */

        closeNavigation();

        header.classList.remove("header-no-js");

        header.classList.add("header-js");
    }

    /**
     * Безопасная инициализация после загрузки DOM.
     */

    if (document.readyState === "loading") {

        document.addEventListener(
            "DOMContentLoaded",
            initializeHeader,
            { once: true }
        );

    } else {

        initializeHeader();
    }

})();
