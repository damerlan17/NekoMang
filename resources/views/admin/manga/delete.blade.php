@extends('admin.layouts.app')

@section('title', 'Удаление произведения')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-crud.css') }}">
@endpush

@section('content')

    <div class="crud-heading">

        <div>

            <h1>Удаление произведения</h1>

            <p>Подтверждение операции</p>

        </div>

        <a href="{{ route('admin.manga.index') }}"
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
            Удалить «{{ $manga->title }}»?
        </h2>

        <p>
            Это действие необратимо.
            Вместе с произведением будут удалены
            связанные данные.
        </p>

        <dl class="crud-delete-details">

            <div>
                <dt>Главы и их страницы</dt>
                <dd>{{ $manga->chapters_count }} глав</dd>
            </div>

            <div>
                <dt>Записи в библиотеках</dt>
                <dd>{{ $manga->libraries_count }}</dd>
            </div>

            <div>
                <dt>Записи в избранном</dt>
                <dd>{{ $manga->favorites_count }}</dd>
            </div>

            <div>
                <dt>Позиции чтения</dt>
                <dd>{{ $manga->reading_progress_count }}</dd>
            </div>

            <div>
                <dt>Оценки и отзывы</dt>
                <dd>{{ $manga->reviews_count }}</dd>
            </div>

        </dl>

        <form action="{{ route('admin.manga.destroy', $manga) }}"
              method="POST">

            @csrf
            @method('DELETE')

            <label class="crud-checkbox crud-confirmation">

                <input type="checkbox"
                       name="confirmation"
                       value="1"
                       required>

                Я понимаю последствия и подтверждаю удаление.

            </label>

            <div class="crud-actions">

                <a href="{{ route('admin.manga.index') }}"
                   class="admin-button admin-button-secondary">

                    Отмена

                </a>

                <button type="submit"
                        class="admin-button admin-button-danger">

                    Удалить навсегда

                </button>

            </div>

        </form>

    </section>

@endsection
