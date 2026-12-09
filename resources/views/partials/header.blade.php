<header class="site-header">
    <div class="header-inner">
        <a class="site-logo" href="{{ route('home') }}">NekoMang</a>
        <nav class="header-nav" aria-label="Основная навигация">
            @include('partials.catalog-navigation')
            @guest
                <a href="{{ route('login') }}">Войти</a>
            @else
                <a href="{{ route('library.index') }}" @if(request()->routeIs('library.index')) aria-current="page" @endif>Моя библиотека</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}">Администрирование</a>
                @endif
                @include('partials.theme-choice')
            @endguest
        </nav>
    </div>
</header>
