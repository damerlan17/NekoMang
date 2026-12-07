
<header class="site-header header-no-js" id="site-header">

    <div class="layout-container header-inner">

        {{-- Логотип сайта --}}

        <a
            class="site-logo"
            href="{{ route('home') }}"
            aria-label="NekoMang — главная страница"
        >
            NekoMang
        </a>

        {{-- Кнопка мобильного меню --}}

        <button
            class="header-menu-toggle"
            id="header-menu-toggle"
            type="button"
            aria-label="Открыть меню"
            aria-controls="header-navigation"
            aria-expanded="false"
        >
            <span aria-hidden="true"></span>
            <span aria-hidden="true"></span>
            <span aria-hidden="true"></span>
        </button>

        <div
            class="header-navigation"
            id="header-navigation"
        >

            {{-- Основная навигация --}}

            <nav
                class="header-nav"
                aria-label="Основная навигация"
            >

                <a
                    class="header-link {{ request()->routeIs('home') ? 'is-active' : '' }}"
                    href="{{ route('home') }}"
                    @if (request()->routeIs('home'))
                        aria-current="page"
                    @endif
                >
                    Главная
                </a>

                @if (Route::has('catalog.index'))

                    <a
                        class="header-link {{ request()->routeIs('catalog.*') ? 'is-active' : '' }}"
                        href="{{ route('catalog.index') }}"
                        @if (request()->routeIs('catalog.index'))
                            aria-current="page"
                        @endif
                    >
                        Каталог
                    </a>

                @else

                    <span
                        class="header-link is-disabled"
                        aria-disabled="true"
                    >
                        Каталог
                    </span>

                @endif

                @if (Route::has('about'))

                    <a
                        class="header-link {{ request()->routeIs('about') ? 'is-active' : '' }}"
                        href="{{ route('about') }}"
                        @if (request()->routeIs('about'))
                            aria-current="page"
                        @endif
                    >
                        О проекте
                    </a>

                @endif

            </nav>

            {{-- Поиск произведений --}}

            @if (Route::has('catalog.index'))

                @php
                    $isCatalogPage = request()
                        ->routeIs('catalog.index');

                    $headerSearch = $isCatalogPage
                        ? request()->query('search', '')
                        : '';

                    $headerSearch = is_string($headerSearch)
                        ? mb_substr(trim($headerSearch), 0, 100)
                        : '';

                    $headerGenre = $isCatalogPage
                        ? ($genre ?? '')
                        : '';

                    $headerStatus = $isCatalogPage
                        ? ($status ?? '')
                        : '';

                    $headerSort = $isCatalogPage
                        ? ($sort ?? 'newest')
                        : 'newest';
                @endphp

                <form
                    class="header-search"
                    id="header-search"
                    action="{{ route('catalog.index') }}"
                    method="GET"
                    role="search"
                    aria-label="Поиск произведений в каталоге"
                >

                    {{-- Сохранение выбранного жанра --}}

                    @if ($headerGenre !== '')

                        <input
                            type="hidden"
                            name="genre"
                            value="{{ $headerGenre }}"
                        >

                    @endif

                    {{-- Сохранение выбранного статуса --}}

                    @if ($headerStatus !== '')

                        <input
                            type="hidden"
                            name="status"
                            value="{{ $headerStatus }}"
                        >

                    @endif

                    {{-- Сохранение сортировки --}}

                    @if ($headerSort !== 'newest')

                        <input
                            type="hidden"
                            name="sort"
                            value="{{ $headerSort }}"
                        >

                    @endif

                    <input
                        class="header-search-input"
                        id="header-search-input"
                        type="search"
                        name="search"
                        value="{{ $headerSearch }}"
                        placeholder="Найти историю..."
                        maxlength="100"
                        aria-label="Найти мангу по названию"
                        enterkeyhint="search"
                    >

                    <button
                        class="header-search-button"
                        type="submit"
                        aria-label="Найти мангу"
                        title="Найти мангу"
                    >

                        <img
                            src="{{ asset('nekomang/img/loop.png') }}"
                            alt=""
                            width="20"
                            height="20"
                            aria-hidden="true"
                        >

                    </button>

                </form>

            @endif

            {{-- Авторизация и действия пользователя --}}

            <div class="header-actions">

                @guest

                    <a
                        class="header-login-button"
                        href="{{ route('login') }}"
                    >
                        Войти
                    </a>

                    <a
                        class="header-register-link"
                        href="{{ route('register') }}"
                    >
                        Регистрация
                    </a>

                @endguest

                @auth

                    {{-- Библиотека пользователя --}}

                    @if (Route::has('library.index'))

                        <a
                            class="header-icon-link"
                            href="{{ route('library.index') }}"
                            aria-label="Моя библиотека"
                            title="Моя библиотека"
                        >

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                                focusable="false"
                            >
                                <path d="M4 19V5a2 2 0 0 1 2-2h14v18H6a2 2 0 0 1 0-4h14"/>
                                <path d="M8 7h8"/>
                            </svg>

                        </a>

                    @endif

                    {{-- Избранное --}}

                    @if (Route::has('favorites.index'))

                        <a
                            class="header-icon-link"
                            href="{{ route('favorites.index') }}"
                            aria-label="Избранное"
                            title="Избранное"
                        >

                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="24"
                                height="24"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                                focusable="false"
                            >
                                <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"/>
                            </svg>

                        </a>

                    @endif

                    {{-- Меню авторизованного пользователя --}}

                    <details
                        class="header-user-menu"
                        id="header-user-menu"
                    >

                        <summary
                            class="header-user-trigger"
                            aria-label="Меню пользователя: {{ auth()->user()->username }}"
                        >

                            <span class="header-avatar">

                                @if (auth()->user()->avatar_url)

                                    <img
                                        src="{{ asset('storage/' . auth()->user()->avatar_url) }}"
                                        alt="{{ auth()->user()->avatar_alt ?? 'Аватар пользователя' }}"
                                        width="38"
                                        height="38"
                                    >

                                @else

                                    <span aria-hidden="true">

                                        {{ mb_strtoupper(
                                            mb_substr(
                                                auth()->user()->username,
                                                0,
                                                1
                                            )
                                        ) }}

                                    </span>

                                @endif

                            </span>

                            <span class="header-username">
                                {{ auth()->user()->username }}
                            </span>

                            <svg
                                class="header-chevron"
                                xmlns="http://www.w3.org/2000/svg"
                                width="16"
                                height="16"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                                focusable="false"
                            >
                                <path d="m6 9 6 6 6-6"/>
                            </svg>

                        </summary>

                        <div
                            class="header-user-dropdown"
                            id="header-user-dropdown"
                        >

                            {{-- Информация о пользователе --}}

                            <div class="header-user-info">

                                <strong>
                                    {{ auth()->user()->username }}
                                </strong>

                                <small>
                                    {{ auth()->user()->role?->name ?? 'Пользователь' }}
                                </small>

                            </div>

                            {{-- Личный профиль --}}

                            <a
                                class="header-dropdown-link"
                                href="{{ route('profile.index') }}"
                                @if (request()->routeIs('profile.index'))
                                    aria-current="page"
                                @endif
                            >
                                Мой профиль
                            </a>

                            {{-- Личная библиотека --}}

                            @if (Route::has('library.index'))

                                <a
                                    class="header-dropdown-link"
                                    href="{{ route('library.index') }}"
                                    @if (request()->routeIs('library.index'))
                                        aria-current="page"
                                    @endif
                                >
                                    Моя библиотека
                                </a>

                            @endif

                            {{-- Избранные произведения --}}

                            @if (Route::has('favorites.index'))

                                <a
                                    class="header-dropdown-link"
                                    href="{{ route('favorites.index') }}"
                                    @if (request()->routeIs('favorites.index'))
                                        aria-current="page"
                                    @endif
                                >
                                    Избранное
                                </a>

                            @endif

                            {{-- Панель администратора --}}

                            @if (
                                auth()->user()->isAdmin()
                                && Route::has('admin.dashboard')
                            )

                                <a
                                    class="header-dropdown-link header-admin-link"
                                    href="{{ route('admin.dashboard') }}"
                                    @if (request()->routeIs('admin.dashboard'))
                                        aria-current="page"
                                    @endif
                                >
                                    Панель администратора
                                </a>

                            @endif

                            {{-- Безопасный выход из аккаунта --}}

                            <form
                                class="header-logout-form"
                                action="{{ route('logout') }}"
                                method="POST"
                            >

                                @csrf

                                <button
                                    class="header-logout-button"
                                    type="submit"
                                >
                                    Выйти
                                </button>

                            </form>

                        </div>

                    </details>

                @endauth

            </div>

        </div>

    </div>

</header>
