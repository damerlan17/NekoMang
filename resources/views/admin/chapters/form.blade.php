@extends('admin.layouts.app')

@php
    $isEditing = $chapter->exists;

    $pageTitle = $isEditing
        ? 'Редактирование главы'
        : 'Добавление главы';
@endphp

@section('title', $pageTitle)

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-crud.css') }}">
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-chapters.css') }}">
@endpush

@section('content')

    <div class="crud-heading">

        <div>
            <h1>{{ $pageTitle }}</h1>
            <p>Основная информация о главе произведения.</p>
        </div>

        <a href="{{ route('admin.chapters.index') }}"
           class="admin-button admin-button-secondary">

            ← К списку глав

        </a>

    </div>

    <section class="admin-panel chapter-form-panel">

        <form action="{{ $isEditing
                    ? route('admin.chapters.update', $chapter)
                    : route('admin.chapters.store') }}"
              method="POST">

            @csrf

            @if ($isEditing)
                @method('PUT')
            @endif

            <div class="chapter-field">

                <label for="manga_id">Произведение *</label>

                <select id="manga_id"
                        name="manga_id"
                        required
                    @disabled($isEditing)>

                    <option value="">
                        Выберите произведение
                    </option>

                    @foreach ($mangaList as $manga)

                        <option value="{{ $manga->id }}"
                            @selected(
                                (string) old(
                                    'manga_id',
                                    $selectedManga
                                ) === (string) $manga->id
                            )>

                            {{ $manga->title }}

                        </option>

                    @endforeach

                </select>

                @if ($isEditing)

                    <small>
                        Перенос главы в другое произведение
                        недоступен.
                    </small>

                @endif

                @error('manga_id')
                <span class="chapter-error">{{ $message }}</span>
                @enderror

            </div>

            <div class="chapter-field">

                <label for="number">Номер главы *</label>

                <input type="number"
                       id="number"
                       name="number"
                       min="0"
                       max="999999.99"
                       step="0.01"
                       value="{{ old('number', $chapter->number) }}"
                       placeholder="Например, 4"
                       required>

                <small>
                    Допускаются дробные номера: 4.5, 10.1.
                </small>

                @error('number')
                <span class="chapter-error">{{ $message }}</span>
                @enderror

            </div>

            <div class="chapter-field">

                <label for="title">Название главы</label>

                <input type="text"
                       id="title"
                       name="title"
                       maxlength="255"
                       value="{{ old('title', $chapter->title) }}"
                       placeholder="Название главы">

                <small>Необязательное поле.</small>

                @error('title')
                <span class="chapter-error">{{ $message }}</span>
                @enderror

            </div>

            <div class="chapter-notice">

                @if ($isEditing)

                    Изменение номера и названия главы
                    не удаляет её страницы.

                @else

                    После создания главы откроется
                    интерфейс загрузки изображений.

                @endif

            </div>

            <div class="chapter-form-actions">

                <a href="{{ route('admin.chapters.index') }}"
                   class="admin-button admin-button-secondary">

                    Отмена

                </a>

                <button type="submit"
                        class="admin-button admin-button-primary">

                    {{ $isEditing
                        ? 'Сохранить изменения'
                        : 'Создать главу' }}

                </button>

            </div>

        </form>

    </section>

@endsection
