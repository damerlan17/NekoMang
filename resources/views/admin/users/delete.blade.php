@extends('admin.layouts.app')

@section('title', 'Удаление пользователя')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-crud.css') }}">
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-users.css') }}">
@endpush

@section('content')

    <div class="crud-heading">

        <div>
            <h1>Удаление пользователя</h1>
            <p>Подтверждение операции</p>
        </div>

        <a href="{{ route('admin.users.index') }}"
           class="admin-button admin-button-secondary">

            ← К списку

        </a>

    </div>

    <section class="admin-panel management-form-panel">

        <h2>

            Удалить аккаунт «{{ $user->username }}»?

        </h2>

        <dl class="management-details">

            <div>
                <dt>ID</dt>
                <dd>{{ $user->id }}</dd>
            </div>

            <div>
                <dt>Email</dt>
                <dd>{{ $user->email }}</dd>
            </div>

            <div>
                <dt>Роль</dt>
                <dd>{{ $user->role?->name }}</dd>
            </div>

            <div>
                <dt>Записи библиотеки</dt>
                <dd>{{ $user->libraries_count }}</dd>
            </div>

            <div>
                <dt>Избранное</dt>
                <dd>{{ $user->favorites_count }}</dd>
            </div>

            <div>
                <dt>Прогресс чтения</dt>
                <dd>{{ $user->reading_progress_count }}</dd>
            </div>

            <div>
                <dt>Оценки и отзывы</dt>
                <dd>{{ $user->reviews_count }}</dd>
            </div>

        </dl>

        <div class="management-warning">

            <strong>Внимание! Операция необратима.</strong>

            <p>

                Аккаунт, личная библиотека, избранное,
                прогресс чтения и отзывы пользователя
                будут удалены.

            </p>

            <p>

                Произведения, главы и страницы манги
                останутся в системе.

            </p>

        </div>

        <form action="{{ route('admin.users.destroy', $user) }}"
              method="POST">

            @csrf
            @method('DELETE')

            <label class="management-confirm">

                <input type="checkbox"
                       name="confirmation"
                       value="1"
                       required>

                Подтверждаю удаление пользователя
                и связанных данных.

            </label>

            @error('confirmation')

            <p class="management-error">{{ $message }}</p>

            @enderror

            <div class="management-form-actions">

                <a href="{{ route('admin.users.index') }}"
                   class="admin-button admin-button-secondary">

                    Отмена

                </a>

                <button type="submit"
                        class="admin-button admin-button-danger">

                    Удалить пользователя

                </button>

            </div>

        </form>

    </section>

@endsection
