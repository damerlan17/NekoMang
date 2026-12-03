
@extends('layouts.app')

@section('title', 'Страница не найдена — NekoMang')

@section('body-class', 'error-page')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/errors.css') }}">
@endpush

@section('content')

    <section class="neko-error-container">

        <div class="neko-error-card">

            <div class="neko-error-brand">
                NekoMang
            </div>

            <div class="neko-error-code"
                 aria-hidden="true">
                404
            </div>

            <h1 class="neko-error-title">
                Страница не найдена
            </h1>

            <p class="neko-error-description">
                Возможно, произведение, глава или страница
                не существует, была удалена или перемещена.
            </p>

            <p class="neko-error-hint">
                Проверьте адрес или выберите другое
                произведение в каталоге.
            </p>

            <div class="neko-error-actions">

                <a
                    class="neko-error-button neko-error-primary"
                    href="{{ route('catalog.index') }}"
                >
                    Перейти в каталог
                </a>

                <a
                    class="neko-error-button neko-error-secondary"
                    href="{{ route('home') }}"
                >
                    На главную
                </a>

            </div>

        </div>

    </section>

@endsection
