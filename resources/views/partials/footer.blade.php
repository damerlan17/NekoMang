<footer class="site-footer">
    <p>© {{ now()->year }} NekoMang — Все права защищены</p>
    <nav aria-label="Навигация в подвале">
        @include('partials.catalog-navigation')
        @guest
            <a href="{{ route('login') }}">Войти</a>
        @else
            <a href="{{ route('library.index') }}">Моя библиотека</a>
        @endguest
        <a href="{{ route('about') }}">О нас</a>
        @include('partials.theme-choice')
    </nav>
</footer>
