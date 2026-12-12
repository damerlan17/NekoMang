
@extends('layouts.app')

@section('title', 'Доступ запрещён')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/security-errors.css') }}">
@endpush

@section('content')

    <section class="security-error-page">

        <div class="security-error-card">

            <div class="security-error-code">
                403
            </div>

            <h1>Доступ запрещён</h1>

            <p>
                У вас недостаточно прав для просмотра
                данной страницы. Доступ к административной
                панели разрешён только администраторам.
            </p>

            <a href="{{ route('home') }}"
               class="security-error-button">

                Вернуться на главную

            </a>

        </div>

    </section>

@endsection
