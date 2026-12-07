@extends('admin.layouts.app')

@section('title', 'Редактирование манги')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-crud.css') }}">
@endpush

@section('content')

    <div class="crud-heading">

        <div>

            <h1>Редактирование произведения</h1>

            <p>{{ $manga->title }}</p>

        </div>

        <a href="{{ route('admin.manga.index') }}"
           class="admin-button admin-button-secondary">

            ← К списку

        </a>

    </div>

    <form action="{{ route('admin.manga.update', $manga) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.manga.form', [
            'submitLabel' => 'Сохранить изменения',
        ])

    </form>

@endsection
