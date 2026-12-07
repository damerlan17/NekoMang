@extends('admin.layouts.app')

@php
    $isEditing = $genre->exists;

    $pageTitle = $isEditing
        ? 'Редактирование жанра'
        : 'Добавление жанра';
@endphp

@section('title', $pageTitle)

@push('styles')

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-crud.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-genres.css') }}">

@endpush

@section('content')

    <div class="crud-heading">

        <div>

            <h1>{{ $pageTitle }}</h1>

            <p>

                @if ($isEditing)

                    Изменение жанра «{{ $genre->name }}»

                @else

                    Создание новой категории произведений.

                @endif

            </p>

        </div>

        <a href="{{ route('admin.genres.index') }}"
           class="admin-button admin-button-secondary">

            ← К списку

        </a>

    </div>

    <section class="admin-panel genre-admin-form">

        <h2>Информация о жанре</h2>

        <form action="{{ $isEditing
                    ? route('admin.genres.update', $genre)
                    : route('admin.genres.store') }}"
              method="POST">

            @csrf

            @if ($isEditing)

                @method('PUT')

            @endif

            <div class="crud-field">

                <label for="name">

                    Название жанра *

                </label>

                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name', $genre->name) }}"
                       maxlength="100"
                       placeholder="Например, Киберпанк"
                       required
                       autofocus>

                <small class="admin-muted">

                    Максимальная длина — 100 символов.

                </small>

                @error('name')

                <span class="crud-error"
                      role="alert">

                        {{ $message }}

                    </span>

                @enderror

            </div>

            @if ($isEditing)

                <div class="crud-field">

                    <label for="slug">

                        Slug

                    </label>

                    <input type="text"
                           id="slug"
                           value="{{ $genre->slug }}"
                           readonly>

                    <small class="admin-muted">

                        Адрес сохраняется при изменении названия.

                    </small>

                </div>

            @else

                <div class="genre-admin-note">

                    Slug будет сформирован автоматически
                    на основании названия жанра.

                </div>

            @endif

            <div class="genre-admin-form-actions">

                <a href="{{ route('admin.genres.index') }}"
                   class="admin-button admin-button-secondary">

                    Отмена

                </a>

                <button type="submit"
                        class="admin-button admin-button-primary">

                    {{ $isEditing
                        ? 'Сохранить изменения'
                        : 'Добавить жанр' }}

                </button>

            </div>

        </form>

    </section>

@endsection
