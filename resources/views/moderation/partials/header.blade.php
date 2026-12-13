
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
                NekoMang / Модерация
            </span>

            <strong>
                @yield('title', 'Панель модерации')
            </strong>

        </div>

    </div>

    <div class="admin-header-right">

        <a href="{{ route('home') }}"
           class="admin-button admin-button-secondary admin-site-link">

            На сайт

        </a>

        <button type="button"
                class="theme-toggle admin-theme-toggle"
                aria-label="Переключить тему"
                aria-pressed="false"
                title="Переключить тему">

            <svg class="admin-theme-moon"
                 xmlns="http://www.w3.org/2000/svg"
                 width="22"
                 height="22"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 stroke-linecap="round"
                 stroke-linejoin="round"
                 aria-hidden="true">

                <path d="M20.9 13.35A9 9 0 0 1 10.65 3.1
                         9 9 0 1 0 20.9 13.35Z"/>

            </svg>

            <svg class="admin-theme-sun"
                 xmlns="http://www.w3.org/2000/svg"
                 width="22"
                 height="22"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.7"
                 stroke-linecap="round"
                 aria-hidden="true">

                <circle cx="12" cy="12" r="4"/>

                <path d="M12 2v2
                         M12 20v2
                         M2 12h2
                         M20 12h2
                         M4.93 4.93l1.42 1.42
                         M17.65 17.65l1.42 1.42
                         M4.93 19.07l1.42-1.42
                         M17.65 6.35l1.42-1.42"/>

            </svg>

        </button>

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
                    {{ auth()->user()->role?->name }}
                </small>

            </span>

        </a>

    </div>

</header>
