<div class="favorite-controls">

    @auth

        @php
            $isFavorite = auth()->user()
                ->favorites()
                ->where('manga_id', $manga->id)
                ->exists();
        @endphp

        @if ($isFavorite)

            <form action="{{ route('favorites.destroy', [
                        'manga' => $manga->slug,
                    ]) }}"
                  method="POST"
                  onsubmit="return confirm('Убрать это произведение из избранного?');">

                @csrf
                @method('DELETE')

                <button type="submit"
                        class="favorite-button favorite-button-active">

                    <span aria-hidden="true">♥</span>

                    Убрать из избранного

                </button>

            </form>

            <a href="{{ route('favorites.index') }}"
               class="favorite-text-link">

                Перейти в избранное →

            </a>

        @else

            <form action="{{ route('favorites.store', [
                        'manga' => $manga->slug,
                    ]) }}"
                  method="POST">

                @csrf

                <button type="submit"
                        class="favorite-button">

                    <span aria-hidden="true">♡</span>

                    Добавить в избранное

                </button>

            </form>

        @endif

    @else

        <a href="{{ route('login') }}"
           class="favorite-button">

            <span aria-hidden="true">♡</span>

            В избранное

        </a>

    @endauth

</div>
