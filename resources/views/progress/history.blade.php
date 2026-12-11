@auth

    @php
        $history = auth()->user()
            ->readingProgress()
            ->with(['manga', 'chapterPage.chapter'])
            ->orderByDesc('updated_at')
            ->limit(12)
            ->get();
    @endphp

    <section class="reading-history">

        @forelse ($history as $progress)

            @php
                $manga = $progress->manga;

                $position = \App\Support\ReadingPosition::from($progress);

                $hasCover = $manga->cover
                    && \Illuminate\Support\Facades\Storage::disk('public')
                        ->exists($manga->cover);
            @endphp

            <article class="reading-history-card">

                <a class="reading-history-cover"
                   href="{{ route('manga.show', $manga->slug) }}">

                    @if ($hasCover)

                        <img
                            src="{{ asset('storage/' . $manga->cover) }}"
                            alt="{{ $manga->title }}"
                            loading="lazy"
                        >

                    @else

                        <div class="reading-history-placeholder">
                            NekoMang
                            <small>Нет обложки</small>
                        </div>

                    @endif

                </a>

                <div class="reading-history-content">

                    <h3>
                        <a href="{{ route('manga.show', $manga->slug) }}">
                            {{ $manga->title }}
                        </a>
                    </h3>

                    @include('progress.position', [
                        'position' => $position,
                    ])

                    <p class="reading-history-date">
                        Последнее чтение:
                        {{ $progress->updated_at?->format('d.m.Y H:i') }}
                    </p>

                </div>

            </article>

        @empty

            <div class="reading-history-empty">

                <h2>История чтения пока пуста</h2>

                <p>
                    Начните читать мангу, чтобы здесь
                    появились ваши произведения.
                </p>

                <a class="library-button"
                   href="{{ route('catalog.index') }}">
                    Перейти в каталог
                </a>

            </div>

        @endforelse

    </section>

@endauth
