@extends('admin.layouts.app')

@section('title', 'Редактирование пользователя')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-crud.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-users.css') }}">
@endpush

@section('content')

    <div class="crud-heading">

        <div>
            <h1>Редактирование пользователя</h1>
            <p>Изменение данных и прав доступа.</p>
        </div>

        <a href="{{ route('admin.users.index') }}"
           class="admin-button admin-button-secondary">

            К списку пользователей

        </a>

    </div>

    <section class="admin-panel management-form-panel">

        <h2>{{ $user->username }}</h2>

        <p class="management-muted">
            ID пользователя: {{ $user->id }}
        </p>

        <form action="{{ route('admin.users.update', $user) }}"
              method="POST">

            @csrf
            @method('PATCH')

            <div class="crud-field">

                <label for="username">
                    Имя пользователя
                </label>

                <input type="text"
                       id="username"
                       name="username"
                       value="{{ old('username', $user->username) }}"
                       minlength="3"
                       maxlength="50"
                       required>

                @error('username')
                <p class="management-error">
                    {{ $message }}
                </p>
                @enderror

            </div>

            <div class="crud-field">

                <label for="email">
                    Электронная почта
                </label>

                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email', $user->email) }}"
                       maxlength="255"
                       required>

                @error('email')
                <p class="management-error">
                    {{ $message }}
                </p>
                @enderror

            </div>

            <div class="crud-field">

                <label for="role_id">
                    Роль пользователя
                </label>

                <select id="role_id"
                        name="role_id"
                        required>

                    @foreach ($roles as $role)

                        <option value="{{ $role->id }}"
                            @selected(
                                (string) old('role_id', $user->role_id)
                                === (string) $role->id
                            )>

                            {{ $role->name }}

                        </option>

                    @endforeach

                </select>

                @error('role_id')
                <p class="management-error">
                    {{ $message }}
                </p>
                @enderror

                <small class="management-muted">
                    Модератор получает доступ к управлению
                    отзывами и блокировками читателей.
                </small>

            </div>

            <div class="management-form-actions">

                <button type="submit"
                        class="admin-button admin-button-primary">

                    Сохранить изменения

                </button>

                <a href="{{ route('admin.users.index') }}"
                   class="admin-button admin-button-secondary">

                    Отмена

                </a>

            </div>

        </form>

    </section>

@endsection
