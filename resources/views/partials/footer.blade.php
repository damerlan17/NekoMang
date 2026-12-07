
<footer class="site-footer">

    <div class="layout-container footer-inner">

        {{-- Подпись проекта --}}
        <div class="footer-brand">

            <p class="footer-copyright">
                &copy; {{ now()->year }} NekoMang
            </p>

            <p class="footer-tagline">
                Манга, манхва и маньхуа онлайн
            </p>

        </div>

        {{-- Навигация подвала --}}
        <nav class="footer-navigation"
             aria-label="Навигация в подвале сайта">

            {{-- О нас --}}
            @if (Route::has('about'))

                <a href="{{ route('about') }}"
                   class="footer-link {{ request()->routeIs('about') ? 'is-active' : '' }}">
                    О нас
                </a>

            @else

                <span class="footer-link is-disabled"
                      aria-disabled="true"
                      title="Страница находится в разработке">
                    О нас
                </span>

            @endif

            {{-- Библиотека --}}
            @if (Route::has('library.index'))

                <a href="{{ route('library.index') }}"
                   class="footer-link {{ request()->routeIs('library.*') ? 'is-active' : '' }}">
                    Библиотека
                </a>

            @else

                <span class="footer-link is-disabled"
                      aria-disabled="true"
                      title="Раздел находится в разработке">
                    Библиотека
                </span>

            @endif

            {{-- Избранное --}}
            @if (Route::has('favorites.index'))

                <a href="{{ route('favorites.index') }}"
                   class="footer-link {{ request()->routeIs('favorites.*') ? 'is-active' : '' }}">
                    Избранное
                </a>

            @else

                <span class="footer-link is-disabled"
                      aria-disabled="true"
                      title="Раздел находится в разработке">
                    Избранное
                </span>

            @endif

            {{-- Каталог --}}
            @if (Route::has('catalog.index'))

                <a href="{{ route('catalog.index') }}"
                   class="footer-link {{ request()->routeIs('catalog.*') ? 'is-active' : '' }}">
                    Каталог
                </a>

            @else

                <span class="footer-link is-disabled"
                      aria-disabled="true"
                      title="Каталог находится в разработке">
                    Каталог
                </span>

            @endif

            {{-- Авторизация --}}
            @guest

                <a href="{{ route('login') }}"
                   class="footer-link">
                    Войти
                </a>

            @else

                <a href="{{ route('profile.index') }}"
                   class="footer-link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
                    Личный кабинет
                </a>

            @endguest

        </nav>

    </div>

</footer>
