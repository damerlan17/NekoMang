@extends('admin.layouts.app')

@section('title', 'Оценки и отзывы')

@push('styles')
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-crud.css') }}">
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/admin-users.css') }}">
    <link rel="stylesheet"
          href="{{ asset('nekomang/css/custom/pagination.css') }}">
@endpush

@section('content')

    <div class="crud-heading">

        <div>
            <h1>Оценки и отзывы</h1>
            <p>Модерация пользовательских отзывов.</p>
        </div>

    </div>

    <div class="management-stats">

        <article class="management-stat">
            <span>Всего оценок</span>
            <strong>{{ $totalReviews }}</strong>
        </article>

        <article class="management-stat">

            <span>Средняя оценка</span>

            <strong>

                {{ number_format(
                    $averageRating,
                    1,
                    ',',
                    ''
                ) }}

            </strong>

        </article>

        <article class="management-stat">
            <span>Текстовые отзывы</span>
            <strong>{{ $commentsCount }}</strong>
        </article>

    </div>

    <section class="admin-panel management-panel">

        <form action="{{ route('admin.reviews.index') }}"
              method="GET"
              class="management-filter">

            <div class="management-field">

                <label for="search">Поиск</label>

                <input type="search"
                       id="search"
                       name="search"
                       value="{{ $search }}"
                       maxlength="100"
                       placeholder="Пользователь, манга или текст">

            </div>

            <div class="management-field">

                <label for="rating">Оценка</label>

                <select id="rating" name="rating">

                    <option value="">Все оценки</option>

                    @for ($number = 5; $number >= 1; $number--)

                        <option value="{{ $number }}"
                            @selected(
                                $rating === (string) $number
                            )>

                            {{ $number }} из 5

                        </option>

                    @endfor

                </select>

            </div>

            <button type="submit"
                    class="admin-button admin-button-primary">

                Найти

            </button>

            <a href="{{ route('admin.reviews.index') }}"
               class="admin-button admin-button-secondary">

                Сбросить

            </a>

        </form>

    </section>

    <div class="management-result">

        Найдено записей: {{ $reviews->total() }}

    </div>

    <div class="management-review-list">

        @forelse ($reviews as $review)

            <article class="admin-panel management-review">

                <div class="management-review-header">

                    <div>

                        <h3>{{ $review->user->username }}</h3>

                        <a href="{{ route('manga.show', [
                            'manga' => $review->manga->slug,
                        ]) }}#reviews"
                           class="management-manga-link">

                            {{ $review->manga->title }}

                        </a>

                        <p class="management-muted">

                            {{ $review->updated_at
                                ->format('d.m.Y H:i') }}

                        </p>

                    </div>

                    <div class="management-review-rating">

                        <div aria-label="Оценка {{ $review->rating }} из 5">

                            @for ($star = 1; $star <= 5; $star++)

                                <span class="{{ $star <= $review->rating
                                    ? 'management-star-filled'
                                    : 'management-star-empty' }}">★</span>

                            @endfor

                        </div>

                        <strong>

                            {{ $review->rating }} из 5

                        </strong>

                    </div>

                </div>

                <div class="management-review-comment">

                    @if ($review->comment)

                        {{ $review->comment }}

                    @else

                        <span class="management-muted">

                            Оценка без текстового отзыва.

                        </span>

                    @endif

                </div>

                <details class="management-delete-review">

                    <summary>Удалить отзыв и оценку</summary>

                    <form action="{{ route(
                            'admin.reviews.destroy',
                            $review
                        ) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <p>

                            Оценка и текст отзыва будут
                            полностью удалены из системы.

                        </p>

                        <label class="management-confirm">

                            <input type="checkbox"
                                   name="confirmation"
                                   value="1"
                                   required>

                            Подтверждаю удаление

                        </label>

                        <button type="submit"
                                class="admin-button admin-button-danger">

                            Удалить окончательно

                        </button>

                    </form>

                </details>

            </article>

        @empty

            <section class="admin-panel management-empty">

                Оценки и отзывы не найдены.

            </section>

        @endforelse

    </div>

    @if ($reviews->hasPages())

        <div class="management-pagination">

            {{ $reviews->onEachSide(1)->links(
                'pagination.nekomang'
            ) }}

        </div>

    @endif

@endsection
