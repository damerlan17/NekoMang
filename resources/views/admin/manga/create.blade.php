@extends('admin.layouts.app')

@section('title', 'Добавление манги')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-crud.css') }}">
@endpush

@section('content')

    <div class="crud-heading">

        <div>

            <h1>Добавление произведения</h1>

            <p>
                Заполните информацию о новом произведении.
            </p>

        </div>

        <a href="{{ route('admin.manga.index') }}"
           class="admin-button admin-button-secondary">

            ← К списку

        </a>

    </div>

    <form action="{{ route('admin.manga.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('admin.manga.form', [
            'submitLabel' => 'Добавить произведение',
        ])

    </form>

@endsection
