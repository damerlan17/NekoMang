@php
    $navigation = [
        [
            'label' => 'Главная',
            'route' => 'moderation.dashboard',
            'pattern' => 'moderation.dashboard',
        ],
        [
            'label' => 'Пользователи',
            'route' => 'moderation.users.index',
            'pattern' => 'moderation.users.*',
        ],
        [
            'label' => 'Отзывы',
            'route' => 'moderation.reviews.index',
            'pattern' => 'moderation.reviews.*',
        ],
        [
            'label' => 'Блокировки',
            'route' => 'moderation.blocks.index',
            'pattern' => 'moderation.blocks.*',
        ],
    ];
@endphp

<aside class="admin-sidebar" id="admin-sidebar">

    <a href="{{ route('moderation.dashboard') }}"
       class="admin-brand">

        <span class="admin-brand-name">
            NekoMang
        </span>

        <span class="admin-brand-description">
            Модерация
        </span>

    </a>

    <nav class="admin-navigation"
         aria-label="Навигация модератора">

        <p class="admin-navigation-label">
            Управление
        </p>

        @foreach ($navigation as $item)

            <a href="{{ route($item['route']) }}"
               @class([
                   'admin-nav-link',
                   'is-active' => request()->routeIs($item['pattern']),
               ])
               @if (request()->routeIs($item['pattern']))
                   aria-current="page"
                @endif>

                {{ $item['label'] }}

            </a>

        @endforeach

        <div class="admin-nav-divider"></div>

        <p class="admin-navigation-label">
            Аккаунт
        </p>

        @if (auth()->user()->isAdmin())

            <a href="{{ route('admin.dashboard') }}"
               class="admin-nav-link">

                Панель администратора

            </a>

        @endif

        <a href="{{ route('home') }}"
           class="admin-nav-link">

            Вернуться на сайт

        </a>

        <a href="{{ route('library.index') }}"
           class="admin-nav-link">

            Моя библиотека

        </a>

        <form action="{{ route('logout') }}"
              method="POST">

            @csrf

            <button type="submit"
                    class="admin-nav-link admin-logout">

                Выйти из аккаунта

            </button>

        </form>

    </nav>

    <div class="admin-sidebar-bottom">

        <span class="admin-status-dot"></span>

        Модерация NekoMang

    </div>

</aside>
