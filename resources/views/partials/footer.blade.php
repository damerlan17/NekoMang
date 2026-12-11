<footer class="site-footer">

    <div class="layout-container footer-inner">

        <p class="footer-copyright">
            &copy; {{ now()->year }} NekoMang — Все права защищены
        </p>

        <nav class="footer-navigation" aria-label="Навигация в подвале">

            <a class="footer-link" href="{{ route('home') }}">
                Главная
            </a>

            <a class="footer-link" href="{{ route('catalog.index') }}">
                Каталог
            </a>

            <a class="footer-link" href="{{ route('home') }}#popular-manga-title">
                Популярное
            </a>

            <a class="footer-link" href="{{ route('home') }}#new-manga-title">
                Новинки
            </a>

            @guest
                <a class="footer-link" href="{{ route('login') }}">
                    Войти
                </a>
            @else
                <a class="footer-link" href="{{ route('library.index') }}">
                    Моя библиотека
                </a>
            @endguest

            @if(Route::has('about'))
                <a class="footer-link" href="{{ route('about') }}">
                    О нас
                </a>
            @else
                <span class="footer-link">О нас</span>
            @endif

        </nav>

    </div>

</footer>