@auth

    @php
        $history = auth()->user()
            ->readingProgress()
            ->with(['manga', 'chapterPage.chapter'])
            ->orderByDesc('updated_at')
            ->limit(12)
            ->get();
    @endphp

    <section class="profile-section"
             style="margin-top: 24px; margin-bottom: 32px;">

        <h2 class="profile-section-title">
            История чтения
        </h2>

        @forelse ($history as $progress)

            @php
                $position = \App\Support\ReadingPosition::from($progress);
            @endphp

            <article class="profile-card reading-history-item">

                <h3>
                    <a href="{{ route('manga.show', [
                        'manga' => $progress->manga->slug,
                    ]) }}">
                        {{ $progress->manga->title }}
                    </a>
                </h3>

                @include('progress.position', [
                    'position' => $position,
                ])

                <p class="profile-muted">
                    Последнее открытие:
                    {{ $progress->updated_at?->format('d.m.Y H:i') }}
                </p>

            </article>

        @empty

            <h3>Здесь появится история чтения</h3>

            <p>
                Начните с любой истории — прогресс сохранится сам,
                и вы сможете вернуться с того же места.
            </p>

            <a href="{{ route('catalog.index') }}">
                Найти историю
            </a>

        @endforelse

    </section>

@endauth
