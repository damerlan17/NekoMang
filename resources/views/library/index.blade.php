@extends('layouts.app')

@section('title', 'Моя библиотека')

@push('styles')

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/progress.css') }}">
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/library.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/pagination.css') }}">
@endpush

@section('content')

    <div class="layout-container library-page">

        <nav class="library-breadcrumbs"
             aria-label="Хлебные крошки">

            <a href="{{ route('home') }}">Главная</a>

            <span aria-hidden="true">/</span>

            <span aria-current="page">Моя библиотека</span>

        </nav>

        <div class="library-layout">

            {{-- Боковая панель пользователя --}}

            <aside class="library-sidebar">

                <div class="library-user">

                    <div class="library-avatar">

                        @if ($user->avatar_url)

                            <img
                                src="{{ asset('storage/' . $user->avatar_url) }}"
                                alt="{{ $user->avatar_alt ?? 'Аватар пользователя' }}"
                                width="96"
                                height="96"
                            >

                        @else

                            <span aria-hidden="true">
                            {{ mb_strtoupper(mb_substr($user->username, 0, 1)) }}
                        </span>

                        @endif

                    </div>

                    <h2>{{ $user->username }}</h2>

                    <p>
                        На сайте с
                        {{ $user->created_at?->format('d.m.Y') }}
                    </p>

                </div>

                <nav class="library-navigation" aria-label="Личные разделы">

    <a href="{{ route('library.index') }}"
       @class([
    'library-nav-active' =>
        !in_array(request('section'), ['favorites', 'history'], true)
])>
        Моя библиотека
    </a>

    <a href="{{ route('library.index', [
    'section' => 'favorites'
]) }}"
   @class([
       'library-nav-active' =>
           request('section') === 'favorites'
   ])>
        Избранное
    </a>

    <a href="{{ route('library.index', ['section' => 'history']) }}"
   @class(['library-nav-active' => request('section') === 'history'])>
        История чтения
    </a>

    <a href="{{ route('profile.edit') }}">
        Настройки профиля
    </a>

    @if($user->isAdmin())
        <a href="{{ route('admin.dashboard') }}">
            Панель администратора
        </a>
    @endif

        @if($user->canModerate())
        <a href="{{ route('moderation.dashboard') }}">
            Панель модерации
        </a>
    @endif

    <form method="POST" action="{{ route('logout') }}">
        @csrf

        <button type="submit" class="library-logout">
            Выйти из аккаунта
        </button>
    </form>

</nav>

            </aside>

            {{-- Основная часть библиотеки --}}

            <section class="library-content">

    @if (request('section') === 'favorites')

        @include('library.favorites')

    @elseif (request('section') === 'history')

        <div class="library-heading">
            <h1>История чтения</h1>
        </div>

        @include('progress.history', ['user' => $user])

    @else


                <div class="library-heading">

                    <div>

                        <h1>Моя библиотека</h1>

                        <p>
                            Всего произведений: {{ $total }}
                        </p>

                    </div>

                    <a href="{{ route('catalog.index') }}"
                       class="library-button">

                        + Добавить мангу

                    </a>

                </div>

                {{-- Фильтры по статусам --}}

                <nav class="library-tabs"
                     aria-label="Фильтрация библиотеки">

                    <a href="{{ route('library.index') }}"
                       @class([
                           'library-tab',
                           'library-tab-active' => $status === 'all',
                       ])
                       @if ($status === 'all')
                           aria-current="page"
                        @endif>

                        Все

                        <span>{{ $total }}</span>

                    </a>

                    @foreach ($statuses as $value => $label)

                        <a href="{{ route('library.index', [
                        'status' => $value,
                    ]) }}"
                           @class([
                               'library-tab',
                               'library-tab-active' => $status === $value,
                           ])
                           @if ($status === $value)
                               aria-current="page"
                            @endif>

                            {{ $label }}

                            <span>
                            {{ $counts->get($value, 0) }}
                        </span>

                        </a>

                    @endforeach

                </nav>

                {{-- Список произведений --}}

                @if ($entries->count())

                    <div class="library-grid">
                        
                        @foreach ($entries as $entry)

                            @php
                                $manga = $entry->manga;

                                
                            @endphp

                            <article class="library-card">

                                <a href="{{ route('manga.show', [
                                'manga' => $manga->slug,
                            ]) }}"
                                   class="library-cover-link">

                                    @if ($manga->cover)

                                        <img
                                            class="library-cover"
                                            src="{{ asset('storage/' . $manga->cover) }}"
                                            alt="Обложка: {{ $manga->title }}"
                                            width="220"
                                            height="280"
                                            loading="lazy"
                                        >

                                    @else

                                        <div class="library-cover library-cover-placeholder"
                                             role="img"
                                             aria-label="Обложка отсутствует">

                                            <strong>NekoMang</strong>
                                            <small>Нет обложки</small>

                                        </div>

                                    @endif

                                </a>

                                <div class="library-card-body">

                                    <h2>

                                        <a href="{{ route('manga.show', [
                                        'manga' => $manga->slug,
                                    ]) }}">

                                            {{ $manga->title }}

                                        </a>

                                    </h2>

                                    <span class="library-status library-status-{{ $entry->status }}">

                                    {{ $statuses[$entry->status] ?? 'Неизвестно' }}

                                </span>

                                    <p class="library-chapters">

                                        {{ $manga->chapters_count }}

                                        {{ trans_choice(
                                            'глава|главы|глав',
                                            $manga->chapters_count,
                                            [],
                                            'ru'
                                        ) }}

                                    </p>
                                    

                                    

                                    

                                </div>

                            </article>

                        @endforeach

                    </div>

                @else

                    <div class="library-empty">

                        @if ($total === 0)

                            <h2>Ваша библиотека пока пуста</h2>

                            <p>
                                Откройте каталог, выберите интересное
                                произведение и добавьте его в библиотеку.
                            </p>

                            <a href="{{ route('catalog.index') }}"
                               class="library-button">

                                Перейти в каталог

                            </a>

                        @elseif ($status !== 'all')

                            <h2>Нет произведений с таким статусом</h2>

                            <p>
                                Выберите другой статус или добавьте
                                новые произведения.
                            </p>

                            <a href="{{ route('library.index') }}"
                               class="library-button">

                                Показать все произведения

                            </a>

                        @else

                            <h2>На этой странице нет произведений</h2>

                            <a href="{{ route('library.index') }}"
                               class="library-button">

                                Вернуться к началу

                            </a>

                        @endif

                    </div>

                @endif

                @if ($entries->hasPages())

                    <div class="library-pagination">

                        {{ $entries->onEachSide(1)->links('pagination.nekomang') }}

                    </div>

                @endif

            
    @endif
</section>

        </div>

    </div>




@endsection