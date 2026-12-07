@extends('layouts.app')

@section('title', 'Доступ закрыт — NekoMang')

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
                403
            </div>

            <h1 class="neko-error-title">
                Доступ закрыт
            </h1>

            <p class="neko-error-description">
                Сюда могут заглядывать только администраторы NekoMang.
                У вашего аккаунта пока нет таких прав.
            </p>

            <p class="neko-error-hint">
                Если вы попали сюда по ошибке, вернитесь на главную
                или выберите новую историю в каталоге.
            </p>

            <div class="neko-error-actions">

                <a
                    class="neko-error-button neko-error-primary"
                    href="{{ route('home') }}"
                >
                    На главную
                </a>

                <a
                    class="neko-error-button neko-error-secondary"
                    href="{{ route('catalog.index') }}"
                >
                    В каталог
                </a>

            </div>

        </div>

    </section>

@endsection
