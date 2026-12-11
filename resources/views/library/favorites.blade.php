@php
    $favorites = $user->favorites()
        ->with([
            'manga' => fn ($query) =>
                $query->withCount('chapters')
        ])
        ->orderByDesc('created_at')
        ->orderByDesc('id')
        ->paginate(12, ['*'], 'favorites_page')
        ->appends(['section' => 'favorites']);
@endphp

<div class="library-heading">

    <div>
        <h1>Избранное</h1>

        <p>
            Всего произведений: {{ $favorites->total() }}
        </p>
    </div>

    <a href="{{ route('catalog.index') }}"
       class="library-button">

        + Добавить мангу

    </a>

</div>

@if ($favorites->count())

    <div class="library-grid">

        @foreach ($favorites as $favorite)

            @php
                $manga = $favorite->manga;
            @endphp

            <article class="library-card">

                <a href="{{ route('manga.show', [
                    'manga' => $manga->slug,
                ]) }}"
                   class="library-cover-link">

                    @if ($manga->cover)

                        <img
                            class="library-cover"
                            src="{{ asset('storage/' . $manga->cover) }}"
                            alt="Обложка: {{ $manga->title }}"
                            width="220"
                            height="280"
                            loading="lazy"
                        >

                    @else

                        <div class="library-cover library-cover-placeholder"
                             role="img"
                             aria-label="Обложка отсутствует">

                            <strong>NekoMang</strong>
                            <small>Нет обложки</small>

                        </div>

                    @endif

                </a>

                <div class="library-card-body">

                    <h2>

                        <a href="{{ route('manga.show', [
                            'manga' => $manga->slug,
                        ]) }}">

                            {{ $manga->title }}

                        </a>

                    </h2>

                    <p class="library-chapters">

                        {{ $manga->chapters_count }}

                        {{ trans_choice(
                            'глава|главы|глав',
                            $manga->chapters_count,
                            [],
                            'ru'
                        ) }}

                    </p>

                </div>

            </article>

        @endforeach

    </div>

    @if ($favorites->hasPages())

        <div class="library-pagination">

            {{ $favorites->onEachSide(1)->links('pagination.nekomang') }}

        </div>

    @endif

@else

    <div class="library-empty">

        <h2>В избранном пока ничего нет</h2>

        <p>
            Добавляйте понравившуюся мангу,
            чтобы не потерять её.
        </p>

        <a href="{{ route('catalog.index') }}"
           class="library-button">

            Перейти в каталог

        </a>

    </div>

@endif
