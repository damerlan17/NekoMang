'use strict';

document.addEventListener('DOMContentLoaded', function () {

    const body = document.body;

    const sidebar = document.getElementById('admin-sidebar');

    const menuToggle = document.getElementById(
        'admin-menu-toggle'
    );

    if (!sidebar || !menuToggle) {
        return;
    }

    const mobileMedia = window.matchMedia(
        '(max-width: 1000px)'
    );

    body.classList.add('admin-js');

    function setMenuState(isOpen) {

        const open = mobileMedia.matches && isOpen;

        body.classList.toggle(
            'admin-menu-open',
            open
        );

        menuToggle.setAttribute(
            'aria-expanded',
            String(open)
        );

        menuToggle.setAttribute(
            'aria-label',
            open ? 'Закрыть меню' : 'Открыть меню'
        );

    }

    function syncLayout() {

        setMenuState(false);

        menuToggle.hidden = !mobileMedia.matches;

    }

    menuToggle.addEventListener('click', function () {

        const isOpen = body.classList.contains(
            'admin-menu-open'
        );

        setMenuState(!isOpen);

    });

    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            body.classList.contains('admin-menu-open')
        ) {

            setMenuState(false);

            menuToggle.focus();

        }

    });

    document.addEventListener('click', function (event) {

        if (!mobileMedia.matches) {
            return;
        }

        if (!body.classList.contains('admin-menu-open')) {
            return;
        }

        if (
            !sidebar.contains(event.target) &&
            !menuToggle.contains(event.target)
        ) {

            setMenuState(false);

        }

    });

    mobileMedia.addEventListener(
        'change',
        syncLayout
    );

    window.addEventListener('pageshow', function () {

        syncLayout();

    });

    syncLayout();

});
