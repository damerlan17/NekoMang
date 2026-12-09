@extends('admin.layouts.app')
@section('title', $manga->exists ? 'Редактирование манги' : 'Добавление манги')

@push('styles')
    <link rel="stylesheet" href="{{ asset('nekomang/css/custom/admin-crud.css') }}">
@endpush

@section('content')
    <div class="crud-heading">
        <div>
            <h1>{{ $manga->exists ? 'Редактирование произведения' : 'Добавление произведения' }}</h1>
            <p>{{ $manga->exists ? $manga->title : 'Заполните информацию о новом произведении.' }}</p>
        </div>
        <a href="{{ route('admin.manga.index') }}" class="admin-button admin-button-secondary">← К списку</a>
    </div>

    <form action="{{ $manga->exists ? route('admin.manga.update', $manga) : route('admin.manga.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if ($manga->exists)
            @method('PUT')
        @endif
        @php
            $chosenGenres = array_map(
                'strval',
                (array) old(
                    'genres',
                    $errors->any() ? [] : $selectedGenres
                )
            );
        @endphp

        <div class="crud-form-grid">

            <div class="crud-form-main">

                <section class="admin-panel crud-form-panel">

                    <h2>Основная информация</h2>

                    <div class="crud-field">

                        <label for="title">
                            Название *
                        </label>

                        <input type="text"
                               id="title"
                               name="title"
                               value="{{ old('title', $manga->title) }}"
                               maxlength="255"
                               required
                               placeholder="Название произведения">

                        @error('title')
                        <span class="crud-error">{{ $message }}</span>
                        @enderror

                    </div>

                    <div class="crud-fields-row">

                        <div class="crud-field">

                            <label for="author">Автор</label>

                            <input type="text"
                                   id="author"
                                   name="author"
                                   value="{{ old('author', $manga->author) }}"
                                   maxlength="255">

                            @error('author')
                            <span class="crud-error">{{ $message }}</span>
                            @enderror

                        </div>

                        <div class="crud-field">

                            <label for="artist">Художник</label>

                            <input type="text"
                                   id="artist"
                                   name="artist"
                                   value="{{ old('artist', $manga->artist) }}"
                                   maxlength="255">

                            @error('artist')
                            <span class="crud-error">{{ $message }}</span>
                            @enderror

                        </div>

                    </div>

                    <div class="crud-fields-row">

                        <div class="crud-field">

                            <label for="type">Тип *</label>

                            <select id="type"
                                    name="type"
                                    required>

                                @foreach ($types as $value => $label)

                                    <option value="{{ $value }}"
                                        @selected(old('type', $manga->type) === $value)>

                                        {{ $label }}

                                    </option>

                                @endforeach

                            </select>

                            @error('type')
                            <span class="crud-error">{{ $message }}</span>
                            @enderror

                        </div>

                        <div class="crud-field">

                            <label for="status">Статус *</label>

                            <select id="status"
                                    name="status"
                                    required>

                                @foreach ($statuses as $value => $label)

                                    <option value="{{ $value }}"
                                        @selected(old('status', $manga->status) === $value)>

                                        {{ $label }}

                                    </option>

                                @endforeach

                            </select>

                            @error('status')
                            <span class="crud-error">{{ $message }}</span>
                            @enderror

                        </div>

                    </div>

                    <div class="crud-field">

                        <label for="release_year">
                            Год выпуска
                        </label>

                        <input type="number"
                               id="release_year"
                               name="release_year"
                               min="1800"
                               max="{{ date('Y') + 1 }}"
                               value="{{ old('release_year', $manga->release_year) }}">

                        @error('release_year')
                        <span class="crud-error">{{ $message }}</span>
                        @enderror

                    </div>

                    @if ($manga->exists)

                        <div class="crud-field">

                            <label for="current_slug">
                                Адрес произведения (slug)
                            </label>

                            <input type="text"
                                   id="current_slug"
                                   value="{{ $manga->slug }}"
                                   readonly>

                            <small class="admin-muted">
                                Адрес сохраняется при редактировании названия.
                            </small>

                        </div>

                    @endif

                </section>

                <section class="admin-panel crud-form-panel">

                    <h2>Описание</h2>

                    <div class="crud-field">

                        <label for="description">
                            Описание произведения
                        </label>

                        <textarea id="description"
                                  name="description"
                                  rows="10"
                                  maxlength="10000"
                                  placeholder="Расскажите о сюжете произведения">{{ old('description', $manga->description) }}</textarea>

                        @error('description')
                        <span class="crud-error">{{ $message }}</span>
                        @enderror

                    </div>

                </section>

            </div>

            <div class="crud-form-sidebar">

                <section class="admin-panel crud-form-panel">

                    <h2>Обложка</h2>

                    @if ($manga->cover)

                        <img class="crud-cover-preview"
                             src="{{ asset('storage/' . $manga->cover) }}"
                             alt="Текущая обложка">

                    @else

                        <div class="crud-cover-preview crud-cover-placeholder">

                            Обложка отсутствует

                        </div>

                    @endif

                    <div class="crud-field">

                        <label for="cover">
                            Загрузить обложку
                        </label>

                        <input type="file"
                               id="cover"
                               name="cover"
                               accept="image/jpeg,image/png,image/webp">

                        <small class="admin-muted">
                            JPG, PNG, WebP. Максимум 5 МБ.
                        </small>

                        @error('cover')
                        <span class="crud-error">{{ $message }}</span>
                        @enderror

                    </div>

                    @if ($manga->cover)

                        <label class="crud-checkbox">

                            <input type="checkbox"
                                   name="remove_cover"
                                   value="1"
                                @checked(old('remove_cover'))>

                            Удалить текущую обложку

                        </label>

                        <small class="admin-muted">
                            При загрузке нового файла старая обложка
                            будет заменена.
                        </small>

                    @endif

                </section>

                <section class="admin-panel crud-form-panel">

                    <h2>Жанры</h2>

                    <p class="admin-muted">
                        Можно выбрать несколько жанров.
                    </p>

                    <div class="crud-genre-list">

                        @forelse ($genres as $genre)

                            <label class="crud-checkbox">

                                <input type="checkbox"
                                       name="genres[]"
                                       value="{{ $genre->id }}"
                                    @checked(in_array(
                                        (string) $genre->id,
                                        $chosenGenres,
                                        true
                                    ))>

                                {{ $genre->name }}

                            </label>

                        @empty

                            <p class="admin-muted">
                                Жанры пока не добавлены.
                            </p>

                        @endforelse

                    </div>

                    @error('genres')
                    <span class="crud-error">{{ $message }}</span>
                    @enderror

                    @error('genres.*')
                    <span class="crud-error">{{ $message }}</span>
                    @enderror

                </section>

            </div>

        </div>

        <div class="admin-panel crud-form-footer">

            <span class="admin-muted">
                * Обязательные поля
            </span>

            <div class="crud-actions">

                <a href="{{ route('admin.manga.index') }}"
                   class="admin-button admin-button-secondary">

                    Отмена

                </a>

                <button type="submit"
                        class="admin-button admin-button-primary">

                    {{ $manga->exists ? 'Сохранить изменения' : 'Добавить произведение' }}

                </button>

            </div>

        </div>
    </form>
@endsection
