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

                <span class="site-alert-icon"
                      aria-hidden="true">
                    ✓
                </span>

                <div class="site-alert-body">

                    <strong>Готово</strong>

                    <p>{{ session('success') }}</p>

                </div>

            </div>
        @endif

        @if (session('status'))
            <div class="site-alert site-alert-success"
                 role="status">

                <span class="site-alert-icon"
                      aria-hidden="true">
                    ✓
                </span>

                <div class="site-alert-body">

                    <strong>Готово</strong>

                    <p>{{ session('status') }}</p>

                </div>

            </div>
        @endif

        @if (session('error'))
            <div class="site-alert site-alert-error"
                 role="alert">

                <span class="site-alert-icon"
                      aria-hidden="true">
                    !
                </span>

                <div class="site-alert-body">

                    <strong>Не получилось</strong>

                    <p>{{ session('error') }}</p>

                </div>

            </div>
        @endif

        @if (session('warning'))
            <div class="site-alert site-alert-warning"
                 role="alert">

                <span class="site-alert-icon"
                      aria-hidden="true">
                    i
                </span>

                <div class="site-alert-body">

                    <strong>Обратите внимание</strong>

                    <p>{{ session('warning') }}</p>

                </div>

            </div>
        @endif

        @if ($errors->any())
            <div class="site-alert site-alert-error"
                 role="alert">

                <span class="site-alert-icon"
                      aria-hidden="true">
                    !
                </span>

                <div class="site-alert-body">

                    <strong>
                        Проверьте, пожалуйста, введённые данные
                    </strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            </div>
        @endif

    </div>
@endif
