@if (
    session('success') ||
    session('status') ||
    session('error') ||
    session('warning') ||
    $errors->any()
)
    <div class="layout-container site-messages">

        @if (session('success'))
            <div class="site-alert site-alert-success"
                 role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('status'))
            <div class="site-alert site-alert-success"
                 role="status">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="site-alert site-alert-error"
                 role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if (session('warning'))
            <div class="site-alert site-alert-warning"
                 role="alert">
                {{ session('warning') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="site-alert site-alert-error"
                 role="alert">

                <strong>
                    Проверьте правильность введённых данных:
                </strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif

    </div>
@endif
