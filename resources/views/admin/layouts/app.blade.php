<!DOCTYPE html>
<html lang="ru">
<link rel="stylesheet"
      href="{{ asset('nekomang/css/custom/admin-validation.css') }}">

<script src="{{ asset('nekomang/js/admin-validation.js') }}"
        defer></script>

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <meta name="theme-color"
          content="#1A1A2E">

    <title>@yield('title', 'Панель управления') — NekoMang Admin</title>

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/font.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin.css') }}">

    @stack('styles')


    <script src="{{ asset('nekomang/js/theme.js') }}"></script>

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/theme.css') }}">

    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/validation.css') }}">
</head>

<body class="admin-body">

<a href="#admin-content"
   class="admin-skip-link">
    Перейти к содержимому
</a>

<div class="admin-shell">

    @include('admin.partials.sidebar')

    <div class="admin-workspace">

        @include('admin.partials.header')

        <main class="admin-content"
              id="admin-content"
              tabindex="-1">

            @if (session('success') || session('status'))

                <div class="admin-alert admin-alert-success"
                     role="status">

                    {{ session('success') ?? session('status') }}

                </div>

            @endif

            @if (session('error'))

                <div class="admin-alert admin-alert-error"
                     role="alert">

                    {{ session('error') }}

                </div>

            @endif

            @if (session('warning'))

                <div class="admin-alert admin-alert-warning"
                     role="alert">

                    {{ session('warning') }}

                </div>

            @endif

            @if ($errors->any())

                <div class="admin-alert admin-alert-error"
                     role="alert">

                    <strong>
                        Проверьте введённые данные:
                    </strong>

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

            <span>
                Панель управления информационной системой
            </span>

        </footer>

    </div>

</div>

<script src="{{ asset('nekomang/js/admin.js') }}"
        defer></script>

@stack('scripts')

<script src="{{ asset('nekomang/js/content-validation.js') }}"
        defer></script>

</body>

</html>
