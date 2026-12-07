@extends('admin.layouts.app')

@section('title', 'Управление мангой')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-crud.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/pagination.css') }}">
@endpush

@section('content')

    <div class="crud-heading">

        <div>
            <h1>Управление мангой</h1>

            <p>
                Всего найдено: {{ $manga->total() }}
            </p>
        </div>

        <a href="{{ route('admin.manga.create') }}"
           class="admin-button admin-button-primary">

            + Добавить мангу

        </a>

    </div>

    <section class="admin-panel crud-search-panel">

        <form action="{{ route('admin.manga.index') }}"
              method="GET"
              class="crud-search">

            <input type="search"
                   name="search"
                   value="{{ $search }}"
                   maxlength="100"
                   aria-label="Поиск произведений"
                   placeholder="Название, автор или slug">

            <button type="submit"
                    class="admin-button admin-button-primary">

                Найти

            </button>

            @if ($search !== '')

                <a href="{{ route('admin.manga.index') }}"
                   class="admin-button admin-button-secondary">

                    Сбросить

                </a>

            @endif

        </form>

    </section>

    <section class="admin-panel">

        <div class="admin-table-wrapper">

            <table class="admin-table crud-table">

                <thead>
                <tr>
                    <th>ID</th>
                    <th>Произведение</th>
                    <th>Тип</th>
                    <th>Статус</th>
                    <th>Главы</th>
                    <th>Действия</th>
                </tr>
                </thead>

                <tbody>

                @forelse ($manga as $item)

                    <tr>

                        <td>{{ $item->id }}</td>

                        <td>

                            <div class="crud-manga-info">

                                @if ($item->cover)

                                    <img class="crud-cover"
                                         src="{{ asset('storage/' . $item->cover) }}"
                                         alt="Обложка: {{ $item->title }}"
                                         loading="lazy">

                                @else

                                    <div class="crud-cover crud-cover-placeholder">

                                        Neko

                                    </div>

                                @endif

                                <div>

                                    <a class="admin-table-title"
                                       href="{{ route('manga.show', ['manga' => $item->slug]) }}">

                                        {{ $item->title }}

                                    </a>

                                    <small class="admin-table-caption">

                                        {{ $item->author ?? 'Автор не указан' }}

                                    </small>

                                    <small class="admin-table-caption">

                                        {{ $item->genres->pluck('name')->join(', ') }}

                                    </small>

                                </div>

                            </div>

                        </td>

                        <td>
                            {{ $types[$item->type] ?? $item->type }}
                        </td>

                        <td>

                            <span @class([
                                'admin-badge',
                                'admin-badge-success' => $item->status === 'completed',
                                'admin-badge-neutral' => $item->status !== 'completed',
                            ])>

                                {{ $statuses[$item->status] ?? $item->status }}

                            </span>

                        </td>

                        <td>{{ $item->chapters_count }}</td>

                        <td>

                            <div class="crud-actions">

                                <a href="{{ route('admin.manga.edit', $item) }}"
                                   class="admin-button admin-button-secondary">

                                    Изменить

                                </a>

                                <a href="{{ route('admin.manga.delete', $item) }}"
                                   class="admin-button admin-button-danger">

                                    Удалить

                                </a>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="6"
                            class="admin-empty">

                            Произведения не найдены.

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        @if ($manga->hasPages())

            <div class="crud-pagination">

                {{ $manga->onEachSide(1)->links('pagination.nekomang') }}

            </div>

        @endif

    </section>

@endsection
