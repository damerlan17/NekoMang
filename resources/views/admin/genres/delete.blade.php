@extends('admin.layouts.app')

@section('title', 'Удаление жанра')

@push('styles')

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-crud.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-genres.css') }}">

@endpush

@section('content')

    <div class="crud-heading">

        <div>

            <h1>Удаление жанра</h1>

            <p>Подтверждение операции</p>

        </div>

        <a href="{{ route('admin.genres.index') }}"
           class="admin-button admin-button-secondary">

            ← К списку

        </a>

    </div>

    <section class="admin-panel crud-delete-panel">

        <div class="crud-delete-icon"
             aria-hidden="true">

            !

        </div>

        <h2>

            Удалить жанр «{{ $genre->name }}»?

        </h2>

        <p>

            Жанр будет удалён из базы данных
            и перестанет отображаться в каталоге.

        </p>

        <dl class="crud-delete-details">

            <div>

                <dt>Название</dt>

                <dd>{{ $genre->name }}</dd>

            </div>

            <div>

                <dt>Slug</dt>

                <dd>{{ $genre->slug }}</dd>

            </div>

            <div>

                <dt>Связанные произведения</dt>

                <dd>{{ $genre->manga_count }}</dd>

            </div>

        </dl>

        @if ($genre->manga_count > 0)

            <div class="genre-admin-warning">

                <strong>
                    Жанр используется в произведениях.
                </strong>

                <p>

                    При удалении будут удалены связи
                    с этим жанром. Сами произведения,
                    главы, страницы, оценки и отзывы
                    останутся в базе данных.

                </p>

            </div>

        @else

            <div class="genre-admin-note">

                Этот жанр не связан ни с одним
                произведением.

            </div>

        @endif

        <form action="{{ route('admin.genres.destroy', $genre) }}"
              method="POST">

            @csrf
            @method('DELETE')

            <label class="crud-checkbox crud-confirmation">

                <input type="checkbox"
                       name="confirmation"
                       value="1"
                       required>

                Подтверждаю удаление жанра.

            </label>

            @error('confirmation')

            <p class="crud-error"
               role="alert">

                {{ $message }}

            </p>

            @enderror

            <div class="crud-actions">

                <a href="{{ route('admin.genres.index') }}"
                   class="admin-button admin-button-secondary">

                    Отмена

                </a>

                <button type="submit"
                        class="admin-button admin-button-danger">

                    Удалить жанр

                </button>

            </div>

        </form>

    </section>

@endsection
