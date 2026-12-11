<header class="site-header header-no-js" id="site-header">

    <div class="layout-container header-inner">

        <a class="site-logo" href="{{ route('home') }}">
            NekoMang
        </a>

        <button class="header-menu-toggle"
                id="header-menu-toggle"
                type="button"
                aria-label="Открыть меню"
                aria-controls="header-navigation"
                aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="header-navigation" id="header-navigation">

            <nav class="header-nav" aria-label="Основная навигация">

                <a class="header-link" href="{{ route('catalog.index') }}">
                    Каталог
                </a>

                <a class="header-link" href="{{ route('home') }}#popular-manga-title">
                    Популярное
                </a>

                <a class="header-link" href="{{ route('home') }}#new-manga-title">
                    Новинки
                </a>

                @guest
                    <a class="header-link" href="{{ route('login') }}">
                        Войти
                    </a>
                @else
                    <a class="header-link" href="{{ route('library.index') }}">
                        Моя библиотека
                    </a>
                @endguest

                @include('partials.theme-toggle')
</nav>

        </div>

    </div>

</header>
