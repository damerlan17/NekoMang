<!DOCTYPE html>
<html lang="ru">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <meta name="theme-color" content="#1A1A2E">

    <title>@yield('title', 'Модерация') — NekoMang</title>

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/font.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-crud.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-users.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/pagination.css') }}">

    <script src="{{ asset('nekomang/js/theme.js') }}"></script>

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/theme.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/validation.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/moderation.css') }}">

    @stack('styles')


    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-validation.css') }}">

    <script src="{{ asset('nekomang/js/admin-validation.js') }}"
            defer></script>

</head>

<body class="admin-body moderation-body">

<a href="#admin-content" class="admin-skip-link">
    Перейти к содержимому
</a>

<div class="admin-shell">

    @include('moderation.partials.sidebar')

    <div class="admin-workspace">

        @include('moderation.partials.header')

        <main class="admin-content"
              id="admin-content"
              tabindex="-1">

            @if (session('success'))

                <div class="admin-alert admin-alert-success"
                     role="status">

                    {{ session('success') }}

                </div>

            @endif

            @if (session('error'))

                <div class="admin-alert admin-alert-error"
                     role="alert">

                    {{ session('error') }}

                </div>

            @endif

            @if ($errors->any())

                <div class="admin-alert admin-alert-error"
                     role="alert">

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif

            @yield('content')

        </main>

        <footer class="admin-footer">

            <span>
                &copy; {{ date('Y') }} NekoMang
            </span>

            <span>Панель модерации</span>

        </footer>

    </div>

</div>

<script src="{{ asset('nekomang/js/admin.js') }}"
        defer></script>

@stack('scripts')

</body>

</html>
