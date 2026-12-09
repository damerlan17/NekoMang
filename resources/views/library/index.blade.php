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
                        С нами с
                        {{ $user->created_at?->format('d.m.Y') }}
                    </p>

                </div>

                <nav class="library-navigation"
                     aria-label="Личные разделы">

                    <a href="{{ route('library.index') }}"
                       class="library-nav-active"
                       aria-current="page">
                        Моя библиотека
                    </a>

                    @if (Route::has('favorites.index'))

                        <a href="{{ route('favorites.index') }}">
                            Избранное
                        </a>

                    @else

                        <span class="library-nav-disabled">
                        Избранное
                    </span>

                    @endif

                    <a href="{{ route('library.index', [
                    'status' => 'reading',
                ]) }}">
                        Читаемое
                    </a>

                    <a href="{{ route('library.index', [
                    'status' => 'completed',
                ]) }}">
                        Прочитанное
                    </a>

                    <a href="{{ route('profile.edit') }}">
                        Настроить профиль
                    </a>

                    <form action="{{ route('logout') }}"
                          method="POST">

                        @csrf

                        <button type="submit"
                                class="library-logout">
                            Выход
                        </button>

                    </form>

                </nav>

            </aside>

            {{-- Основная часть библиотеки --}}

            <section class="library-content">

                <div class="library-heading">

                    <div>

                        <h1>Моя библиотека</h1>

                        <p>
                            В коллекции: {{ $total }}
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
                        @php
                            $readingPositions = $user->readingProgress()
                                ->whereIn('manga_id', $entries->pluck('manga_id'))
                                ->with(['chapterPage.chapter', 'manga'])
                                ->get()
                                ->keyBy('manga_id');
                        @endphp
                        @foreach ($entries as $entry)

                            @php
                                $manga = $entry->manga;

                                $position = \App\Support\ReadingPosition::from(
                                    $readingPositions->get($manga->id)
                                );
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
                                    @if ($position)
                                        <div class="reading-position">
                                            <p>Глава {{ $position['chapter'] }} · страница {{ $position['page'] }} из {{ $position['total'] }}</p>
                                            <progress value="{{ $position['page'] }}" max="{{ $position['total'] }}" aria-label="Позиция в текущей главе"></progress>
                                            <a class="library-button" href="{{ $position['url'] }}">Продолжить чтение</a>
                                        </div>
                                    @endif

                                    <form action="{{ route('library.store', [
                                            'manga' => $manga->slug,
                                        ]) }}"
                                          method="POST"
                                          class="library-form">

                                        @csrf

                                        <label for="status-{{ $entry->id }}">
                                            Статус чтения
                                        </label>

                                        <select id="status-{{ $entry->id }}"
                                                name="status"
                                                required>

                                            @foreach ($statuses as $value => $label)

                                                <option value="{{ $value }}"
                                                    @selected($entry->status === $value)>

                                                    {{ $label }}

                                                </option>

                                            @endforeach

                                        </select>

                                        <button type="submit"
                                                class="library-button">

                                            Сохранить

                                        </button>

                                    </form>

                                    <form action="{{ route('library.destroy', [
                                            'manga' => $manga->slug,
                                        ]) }}"
                                          method="POST"
                                          class="library-form"
                                          onsubmit="return confirm('Убрать это произведение из библиотеки?');">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="library-button library-button-remove">

                                            Убрать

                                        </button>

                                    </form>

                                </div>

                            </article>

                        @endforeach

                    </div>

                @else

                    <div class="library-empty">

                        @if ($total === 0)

                            <h2>Ваша библиотека пока пуста</h2>

                            <p>
                                Сохраняйте сюда то, что читаете
                                или только планируете прочитать.
                                Начните с каталога — там уже есть истории.
                            </p>

                            <a href="{{ route('catalog.index') }}"
                               class="library-button">

                                Найти историю

                            </a>

                        @elseif ($status !== 'all')

                            <h2>С таким статусом пока пусто</h2>

                            <p>
                                Загляните в другой раздел или добавьте
                                новую историю в библиотеку.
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

            </section>

        </div>

    </div>

@endsection
