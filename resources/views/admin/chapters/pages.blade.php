@extends('admin.layouts.app')

@php
    $chapterNumber = rtrim(
        rtrim((string) $chapter->number, '0'),
        '.'
    );
@endphp

@section('title', 'Страницы главы')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-crud.css') }}">
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-chapters.css') }}">
@endpush

@section('content')

    <div class="crud-heading">

        <div>

            <h1>
                {{ $chapter->manga->title }}
                — Глава {{ $chapterNumber }}
            </h1>

            <p>
                {{ $chapter->title ?: 'Без названия' }}
                · Страниц: {{ $pages->count() }}
            </p>

        </div>

        <div class="chapter-actions">

            <a href="{{ route('admin.chapters.index', [
                    'manga_id' => $chapter->manga_id,
                ]) }}"
               class="admin-button admin-button-secondary">

                ← К главам

            </a>

            @if ($pages->isNotEmpty())

                <a href="{{ route('reader.show', [
                        'manga' => $chapter->manga->slug,
                        'chapter' => $chapter->id,
                    ]) }}"
                   class="admin-button admin-button-primary"
                   target="_blank"
                   rel="noopener noreferrer">

                    Открыть читалку

                </a>

            @endif

        </div>

    </div>

    @if ($errors->any())

        <div class="chapter-error-summary" role="alert">

            <strong>Не удалось выполнить операцию.</strong>

            <ul>

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <section class="admin-panel chapter-admin-panel">

        <h2>Загрузка страниц</h2>

        <form action="{{ route(
                'admin.chapters.pages.store',
                $chapter
            ) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="chapter-upload">

                <label for="images">

                    Выберите изображения страниц

                </label>

                <input type="file"
                       id="images"
                       name="images[]"
                       accept="image/jpeg,image/png,image/webp"
                       multiple
                       required>

                <p>

                    JPG, JPEG, PNG, WebP.
                    До 20 изображений за одну загрузку,
                    не более 10 МБ на файл.

                </p>

                <p>

                    Изображения сортируются по имени файла:
                    1.jpg, 2.jpg, 3.jpg и далее.

                </p>

            </div>

            <button type="submit"
                    class="admin-button admin-button-primary">

                Загрузить страницы

            </button>

        </form>

    </section>

    <div class="chapter-section-heading">

        <h2>Загруженные страницы</h2>

        <span>{{ $pages->count() }}</span>

    </div>

    @if ($pages->isNotEmpty())

        <div class="chapter-pages-grid">

            @foreach ($pages as $page)

                <article class="chapter-page-card">

                    <div class="chapter-page-preview">

                        @if (\Illuminate\Support\Facades\Storage::disk(
                            'public'
                        )->exists($page->image_path))

                            <a href="{{ asset(
                                    'storage/' . $page->image_path
                                ) }}"
                               target="_blank"
                               rel="noopener noreferrer">

                                <img src="{{ asset(
                                        'storage/' . $page->image_path
                                    ) }}"
                                     alt="Страница {{ $page->page_number }}"
                                     loading="lazy">

                            </a>

                        @else

                            <div class="chapter-image-missing">

                                Изображение отсутствует

                            </div>

                        @endif

                    </div>

                    <div class="chapter-page-content">

                        <h3>

                            Страница {{ $page->page_number }}

                        </h3>

                        <form action="{{ route(
                                'admin.chapters.pages.update',
                                [
                                    'chapter' => $chapter->id,
                                    'page' => $page->id,
                                ]
                            ) }}"
                              method="POST"
                              enctype="multipart/form-data">

                            @csrf
                            @method('PATCH')

                            <div class="chapter-field">

                                <label for="number-{{ $page->id }}">

                                    Номер страницы

                                </label>

                                <input type="number"
                                       id="number-{{ $page->id }}"
                                       name="page_number"
                                       min="1"
                                       max="{{ $pages->max('page_number') }}"
                                       value="{{ $page->page_number }}"
                                       required>

                            </div>

                            <div class="chapter-field">

                                <label for="image-{{ $page->id }}">

                                    Заменить изображение

                                </label>

                                <input type="file"
                                       id="image-{{ $page->id }}"
                                       name="image"
                                       accept="image/jpeg,image/png,image/webp">

                            </div>

                            <button type="submit"
                                    class="admin-button admin-button-primary chapter-full-button">

                                Сохранить

                            </button>

                        </form>

                        <details class="chapter-delete-details">

                            <summary>Удалить страницу</summary>

                            <p>

                                Прогресс чтения,
                                связанный с этой страницей,
                                также будет удалён.

                            </p>

                            <form action="{{ route(
                                    'admin.chapters.pages.destroy',
                                    [
                                        'chapter' => $chapter->id,
                                        'page' => $page->id,
                                    ]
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
                                        class="admin-button admin-button-danger chapter-full-button">

                                    Удалить

                                </button>

                            </form>

                        </details>

                    </div>

                </article>

            @endforeach

        </div>

    @else

        <section class="admin-panel chapter-empty">

            <h3>В главе пока нет страниц</h3>

            <p>

                Загрузите изображения,
                используя форму выше.

            </p>

        </section>

    @endif

@endsection
