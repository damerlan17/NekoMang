<header class="admin-header">

    <div class="admin-header-left">

        <button type="button"
                class="admin-menu-toggle"
                id="admin-menu-toggle"
                aria-controls="admin-sidebar"
                aria-expanded="false"
                aria-label="Открыть меню"
                hidden>

            <span></span>
            <span></span>
            <span></span>

        </button>

        <div class="admin-header-heading">

            <span class="admin-header-caption">
                NekoMang / Администрирование
            </span>

            <strong>
                @yield('title', 'Панель управления')
            </strong>

        </div>

    </div>

    <div class="admin-header-right">
        @include('partials.theme-choice')

        <a href="{{ route('home') }}"
           class="admin-button admin-button-secondary admin-site-link">

            На сайт

        </a>

        <a href="{{ route('library.index') }}"
           class="admin-user">

            @if (auth()->user()->avatar_url)

                <img class="admin-avatar"
                     src="{{ asset('storage/' . auth()->user()->avatar_url) }}"
                     alt="{{ auth()->user()->avatar_alt ?? 'Аватар пользователя' }}">

            @else

                <span class="admin-avatar admin-avatar-placeholder"
                      aria-hidden="true">

                    {{ mb_strtoupper(mb_substr(auth()->user()->username, 0, 1)) }}

                </span>

            @endif

            <span class="admin-user-info">

                <strong>
                    {{ auth()->user()->username }}
                </strong>

                <small>
                    Администратор
                </small>

            </span>

        </a>

    </div>

</header>
