@extends('admin.layouts.app')

@section('title', 'Управление жанрами')

@push('styles')

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-crud.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-genres.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/pagination.css') }}">

@endpush

@section('content')

    <div class="crud-heading">

        <div>

            <h1>Управление жанрами</h1>

            <p>
                Всего найдено: {{ $genres->total() }}
            </p>

        </div>

        <a href="{{ route('admin.genres.create') }}"
           class="admin-button admin-button-primary">

            + Добавить жанр

        </a>

    </div>

    <section class="admin-panel crud-search-panel">

        <form action="{{ route('admin.genres.index') }}"
              method="GET"
              class="crud-search">

            <input type="search"
                   name="search"
                   value="{{ $search }}"
                   maxlength="100"
                   placeholder="Название жанра или slug"
                   aria-label="Поиск жанров">

            <button type="submit"
                    class="admin-button admin-button-primary">

                Найти

            </button>

            @if ($search !== '')

                <a href="{{ route('admin.genres.index') }}"
                   class="admin-button admin-button-secondary">

                    Сбросить

                </a>

            @endif

        </form>

    </section>

    <section class="admin-panel">

        <div class="admin-table-wrapper">

            <table class="admin-table genre-admin-table">

                <thead>

                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Slug</th>
                    <th>Произведения</th>
                    <th>Действия</th>
                </tr>

                </thead>

                <tbody>

                @forelse ($genres as $genre)

                    <tr>

                        <td>{{ $genre->id }}</td>

                        <td>

                            <span class="genre-admin-name">

                                {{ $genre->name }}

                            </span>

                        </td>

                        <td>

                            <code class="genre-admin-slug">

                                {{ $genre->slug }}

                            </code>

                        </td>

                        <td>

                            <a href="{{ route('catalog.index', [
                                'genre' => $genre->slug,
                            ]) }}"
                               class="genre-admin-count"
                               title="Открыть произведения жанра">

                                {{ $genre->manga_count }}

                            </a>

                        </td>

                        <td>

                            <div class="crud-actions">

                                <a href="{{ route('admin.genres.edit', $genre) }}"
                                   class="admin-button admin-button-secondary">

                                    Изменить

                                </a>

                                <a href="{{ route('admin.genres.delete', $genre) }}"
                                   class="admin-button admin-button-danger">

                                    Удалить

                                </a>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="5"
                            class="admin-empty">

                            Жанры не найдены.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        @if ($genres->hasPages())

            <div class="crud-pagination">

                {{ $genres->onEachSide(1)->links('pagination.nekomang') }}

            </div>

        @endif

    </section>

    <div class="genre-admin-note">

        <strong>Информация</strong>

        <p>
            Жанры используются при добавлении произведений
            и фильтрации каталога. Нажмите на количество
            произведений, чтобы открыть соответствующий
            раздел каталога.
        </p>

    </div>

@endsection
