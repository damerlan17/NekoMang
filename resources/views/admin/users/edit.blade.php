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
            <p>Аккаунт: {{ $user->username }}</p>
        </div>

        <a href="{{ route('admin.users.index') }}"
           class="admin-button admin-button-secondary">

            ← К списку

        </a>

    </div>

    <section class="admin-panel management-form-panel">

        <form action="{{ route('admin.users.update', $user) }}"
              method="POST">

            @csrf
            @method('PATCH')

            <div class="management-field">

                <label for="username">Имя пользователя *</label>

                <input type="text"
                       id="username"
                       name="username"
                       value="{{ old(
                           'username',
                           $user->username
                       ) }}"
                       minlength="3"
                       maxlength="50"
                       required>

                @error('username')

                <span class="management-error">
                        {{ $message }}
                    </span>

                @enderror

            </div>

            <div class="management-field">

                <label for="email">Email *</label>

                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email', $user->email) }}"
                       maxlength="255"
                       required>

                @error('email')

                <span class="management-error">
                        {{ $message }}
                    </span>

                @enderror

            </div>

            <div class="management-field">

                <label for="role_id">Роль *</label>

                <select id="role_id"
                        name="role_id"
                        required>

                    @foreach ($roles as $role)

                        <option value="{{ $role->id }}"
                            @selected(
                                (string) old(
                                    'role_id',
                                    $user->role_id
                                ) === (string) $role->id
                            )>

                            {{ $role->name }}

                        </option>

                    @endforeach

                </select>

                @error('role_id')

                <span class="management-error">
                        {{ $message }}
                    </span>

                @enderror

            </div>

            <div class="management-warning">

                <strong>Права доступа</strong>

                <p>

                    Назначение роли администратора
                    предоставляет пользователю доступ
                    ко всем административным разделам.

                </p>

            </div>

            <div class="management-form-actions">

                <a href="{{ route('admin.users.index') }}"
                   class="admin-button admin-button-secondary">

                    Отмена

                </a>

                <button type="submit"
                        class="admin-button admin-button-primary">

                    Сохранить изменения

                </button>

            </div>

        </form>

    </section>

@endsection
