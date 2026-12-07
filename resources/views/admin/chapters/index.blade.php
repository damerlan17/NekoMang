@extends('admin.layouts.app')

@section('title', 'Управление главами')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-crud.css') }}">
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-chapters.css') }}">
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/pagination.css') }}">
@endpush

@section('content')

    <div class="crud-heading">

        <div>
            <h1>Управление главами</h1>
            <p>Всего найдено: {{ $chapters->total() }}</p>
        </div>

        <a href="{{ route('admin.chapters.create', [
                'manga_id' => $mangaId,
            ]) }}"
           class="admin-button admin-button-primary">

            + Добавить главу

        </a>

    </div>

    <section class="admin-panel chapter-admin-panel">

        <form action="{{ route('admin.chapters.index') }}"
              method="GET"
              class="chapter-filter">

            <div class="chapter-field">

                <label for="manga_id">Произведение</label>

                <select id="manga_id" name="manga_id">

                    <option value="">
                        Все произведения
                    </option>

                    @foreach ($mangaList as $manga)

                        <option value="{{ $manga->id }}"
                            @selected($mangaId === $manga->id)>

                            {{ $manga->title }}

                        </option>

                    @endforeach

                </select>

            </div>

            <button type="submit"
                    class="admin-button admin-button-primary">

                Показать

            </button>

            <a href="{{ route('admin.chapters.index') }}"
               class="admin-button admin-button-secondary">

                Сбросить

            </a>

        </form>

    </section>

    <section class="admin-panel">

        <div class="admin-table-wrapper">

            <table class="admin-table chapter-admin-table">

                <thead>

                <tr>
                    <th>ID</th>
                    <th>Произведение</th>
                    <th>Номер</th>
                    <th>Название главы</th>
                    <th>Страницы</th>
                    <th>Действия</th>
                </tr>

                </thead>

                <tbody>

                @forelse ($chapters as $chapter)

                    <tr>

                        <td>{{ $chapter->id }}</td>

                        <td>

                            <a href="{{ route('manga.show', [
                                'manga' => $chapter->manga->slug,
                            ]) }}"
                               class="chapter-title-link">

                                {{ $chapter->manga->title }}

                            </a>

                        </td>

                        <td>

                            {{ rtrim(rtrim(
                                (string) $chapter->number,
                                '0'
                            ), '.') }}

                        </td>

                        <td>{{ $chapter->title ?: 'Без названия' }}</td>

                        <td>

                            <span class="chapter-count">

                                {{ $chapter->pages_count }}

                            </span>

                        </td>

                        <td>

                            <div class="chapter-actions">

                                <a href="{{ route(
                                    'admin.chapters.pages.index',
                                    $chapter
                                ) }}"
                                   class="admin-button admin-button-primary">

                                    Страницы

                                </a>

                                <a href="{{ route(
                                    'admin.chapters.edit',
                                    $chapter
                                ) }}"
                                   class="admin-button admin-button-secondary">

                                    Изменить

                                </a>

                            </div>

                            <details class="chapter-delete-details">

                                <summary>Удалить главу</summary>

                                <p>
                                    Будут удалены все страницы
                                    и связанный с ними прогресс чтения.
                                </p>

                                <form action="{{ route(
                                    'admin.chapters.destroy',
                                    $chapter
                                ) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <label class="chapter-confirm">

                                        <input type="checkbox"
                                               name="confirmation"
                                               value="1"
                                               required>

                                        Подтверждаю удаление

                                    </label>

                                    <button type="submit"
                                            class="admin-button admin-button-danger">

                                        Удалить окончательно

                                    </button>

                                </form>

                            </details>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6" class="chapter-empty">

                            Главы не найдены.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        @if ($chapters->hasPages())

            <div class="chapter-pagination">

                {{ $chapters->onEachSide(1)->links(
                    'pagination.nekomang'
                ) }}

            </div>

        @endif

    </section>

@endsection
