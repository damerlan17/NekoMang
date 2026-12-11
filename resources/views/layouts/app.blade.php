<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <meta name="description"
          content="@yield('description', 'NekoMang — информационная система для чтения манги онлайн.')">

    <meta name="theme-color"
          content="#1A1A2E">

    <title>@yield('title', 'Главная') — {{ config('app.name', 'NekoMang') }}</title>

    {{-- Original NekoMang fonts --}}

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/font.css') }}">

    {{-- Global responsive layout --}}

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/layout.css') }}">

    {{-- Header styles --}}

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/header.css') }}">

    {{-- Footer styles --}}

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/footer.css') }}">

    {{-- Page-specific styles --}}

    @stack('styles')


    <script src="{{ asset('nekomang/js/theme.js') }}"></script>

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/theme.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/validation.css') }}">
</head>

<body class="site-body @yield('body-class')">

{{-- Keyboard navigation --}}

<a href="#main-content"
   class="site-skip-link">

    Перейти к основному содержимому

</a>

{{-- Website header --}}

@include('partials.header')

{{-- Main page content --}}

<main class="site-main"
      id="main-content"
      tabindex="-1">

    {{-- System messages --}}

    @include('partials.messages')

    {{-- Unique page content --}}

    @yield('content')

</main>

{{-- Website footer --}}

@include('partials.footer')

{{-- Header JavaScript --}}

<script src="{{ asset('nekomang/js/header.js') }}"
        defer></script>

{{-- Page-specific scripts --}}

@stack('scripts')

</body>

</html>
