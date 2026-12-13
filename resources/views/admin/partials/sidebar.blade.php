@php
    $navigation = [
        [
            'label' => 'Главная',
            'route' => 'admin.dashboard',
            'pattern' => 'admin.dashboard',
        ],
        [
            'label' => 'Манга',
            'route' => 'admin.manga.index',
            'pattern' => 'admin.manga.*',
        ],
        [
            'label' => 'Жанры',
            'route' => 'admin.genres.index',
            'pattern' => 'admin.genres.*',
        ],
        [
            'label' => 'Главы и страницы',
            'route' => 'admin.chapters.index',
            'pattern' => 'admin.chapters.*',
        ],
        [
            'label' => 'Пользователи',
            'route' => 'admin.users.index',
            'pattern' => 'admin.users.*',
        ],
        [
            'label' => 'Отзывы',
            'route' => 'admin.reviews.index',
            'pattern' => 'admin.reviews.*',
        ],
    ];
@endphp
<aside class="admin-sidebar"
       id="admin-sidebar">
    <a href="{{ route('admin.dashboard') }}"
       class="admin-brand">
        <span class="admin-brand-name">
            NekoMang
        </span>
        <span class="admin-brand-description">
            	Администрирование
        </span>
    </a>
    <nav class="admin-navigation"
         aria-label="Административная навигация">
        <p class="admin-navigation-label">
            Управление
        </p>
        @foreach ($navigation as $item)
            @if (Route::has($item['route']))
                <a href="{{ route($item['route']) }}"
                   @class([
                       'admin-nav-link',
                       'is-active' => request()->routeIs($item['pattern']),
                   ])
                   @if (request()->routeIs($item['pattern']))
                       aria-current="page"
                    @endif>
                    <span class="admin-nav-icon"
                          aria-hidden="true">
                    </span>
                    <span>
                        {{ $item['label'] }}
                    </span>
                </a>
            @else
                <span class="admin-nav-link is-disabled"
                      aria-disabled="true">
                    <span class="admin-nav-icon"
                          aria-hidden="true">

                        {{ $item['icon'] }}
                    </span>
                    <span>
                        {{ $item['label'] }}
                    </span>
                    <small class="admin-nav-soon">
                        Скоро
                    </small>
                </span>
            @endif
        @endforeach

        <a href="{{ route('moderation.dashboard') }}"
           class="admin-nav-link">

            Панель модерации

        </a>

        <div class="admin-nav-divider"></div>
        <p class="admin-navigation-label">
            Аккаунт
        </p>
        <a href="{{ route('home') }}"
           class="admin-nav-link">
            <span class="admin-nav-icon"
                  aria-hidden="true">
            </span>
            Вернуться на сайт
        </a>

        <a href="{{ route('library.index') }}"
           class="admin-nav-link">
            <span class="admin-nav-icon"
                  aria-hidden="true">
            </span>
            Моя библиотека
        </a>

        <form action="{{ route('logout') }}"
              method="POST">
            @csrf
            <button type="submit"
                    class="admin-nav-link admin-logout">
                <span class="admin-nav-icon"
                      aria-hidden="true">
                </span>
                Выйти из аккаунта
            </button>
        </form>
    </nav>
    <div class="admin-sidebar-bottom">
        <span class="admin-status-dot"></span>
        Система управления NekoMang
    </div>
</aside>
