
@extends('layouts.app')

@section('title', 'Слишком много запросов')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/security-errors.css') }}">
@endpush

@section('content')

    <section class="security-error-page">

        <div class="security-error-card">

            <div class="security-error-code">
                429
            </div>

            <h1>Слишком много запросов</h1>

            <p>
                Вы превысили допустимое количество
                запросов к сайту NekoMang.
                Подождите некоторое время и повторите попытку.
            </p>

            <a href="{{ route('home') }}"
               class="security-error-button">

                Вернуться на главную

            </a>

        </div>

    </section>

@endsection
