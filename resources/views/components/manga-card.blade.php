
@props([
    'manga',
    'variant' => 'home',
    'statuses' => [
        'ongoing' => 'Выходит',
        'completed' => 'Завершено',
        'hiatus' => 'На паузе',
        'cancelled' => 'Отменено',
    ],
])

@php
    $isCatalog = $variant === 'catalog';

    $prefix = $isCatalog
        ? 'catalog-card'
        : 'home-manga';

    $status = array_key_exists($manga->status, $statuses)
        ? $manga->status
        : 'unknown';

    $chaptersCount = (int) $manga->chapters_count;
@endphp

<article
    {{ $attributes->class([$isCatalog ? 'catalog-card' : 'home-manga-card']) }}
>

    {{-- =====================================
         Обложка произведения
         ===================================== --}}

    @if ($manga->cover)

        <img
            class="{{ $prefix }}-cover"
            src="{{ asset('storage/' . $manga->cover) }}"
            alt="Обложка: {{ $manga->title }}"
            width="220"
            height="280"
            loading="lazy"
        >

    @else

        <div
            class="{{ $prefix }}-placeholder"
            aria-label="Обложка отсутствует"
        >

            NekoMang

        </div>

    @endif

    {{-- =====================================
         Название произведения
         ===================================== --}}

    <h3 class="{{ $prefix }}-title">

        {{ $manga->title }}

    </h3>

    {{-- =====================================
         Статус произведения
         ===================================== --}}

    @if ($isCatalog)

        <span class="catalog-card-status catalog-status-{{ $status }}">

            {{ $statuses[$manga->status] ?? 'Неизвестно' }}

        </span>

    @endif

    {{-- =====================================
         Количество глав
         ===================================== --}}

    <p class="{{ $prefix }}-chapters">

        {{ $chaptersCount }}

        {{ trans_choice(
            'глава|главы|глав',
            $chaptersCount,
            [],
            'ru'
        ) }}

    </p>

    {{-- =====================================
         Жанры произведения
         ===================================== --}}

    @if ($isCatalog && $manga->genres->isNotEmpty())

        <div class="catalog-card-genres">

            @foreach ($manga->genres as $genre)

                <span class="catalog-card-genre">

                    {{ $genre->name }}

                </span>

            @endforeach

        </div>

    @endif

</article>
