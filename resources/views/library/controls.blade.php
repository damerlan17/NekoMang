<div class="library-controls">

    @auth

        @php
            $libraryEntry = auth()->user()
                ->libraries()
                ->where('manga_id', $manga->id)
                ->first();

            $libraryStatuses = \App\Models\Library::STATUSES;
        @endphp

        <h3>Моя библиотека</h3>

        @if ($libraryEntry)

            <p class="library-current-status">
                В библиотеке:
                <strong>
                    {{ $libraryStatuses[$libraryEntry->status] ?? 'Неизвестно' }}
                </strong>
            </p>

        @endif

        <form action="{{ route('library.store', [
                    'manga' => $manga->slug,
                ]) }}"
              method="POST"
              class="library-form">

            @csrf

            <label for="library-status">
                Статус чтения
            </label>

            <select id="library-status"
                    name="status"
                    required>

                @foreach ($libraryStatuses as $value => $label)

                    <option value="{{ $value }}"
                        @selected(
                            old(
                                'status',
                                $libraryEntry?->status ?? 'planned'
                            ) === $value
                        )>

                        {{ $label }}

                    </option>

                @endforeach

            </select>
            @error('status')
            <p class="form-error" role="alert">
                {{ $message }}
            </p>
            @enderror

            <button type="submit"
                    class="library-button">

                {{ $libraryEntry
                    ? 'Сохранить статус'
                    : '+ Добавить в библиотеку' }}

            </button>

        </form>

        @if ($libraryEntry)

            <form action="{{ route('library.destroy', [
                        'manga' => $manga->slug,
                    ]) }}"
                  method="POST"
                  class="library-form">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="library-button library-button-remove">

                    Удалить из библиотеки

                </button>

            </form>

            <a href="{{ route('library.index') }}"
               class="library-text-link">

                Перейти в мою библиотеку →

            </a>

        @endif

    @else

        <p class="library-muted">
            Войдите в аккаунт, чтобы добавить произведение
            в личную библиотеку.
        </p>

        <a href="{{ route('login') }}"
           class="library-button">

            Войти в аккаунт

        </a>

    @endauth

</div>
