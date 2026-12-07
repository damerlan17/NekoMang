@php
    $reviewsQuery = $manga->reviews();

    $reviewsCount = $reviewsQuery->count();

    $averageRating = $reviewsCount > 0
        ? (float) $manga->reviews()->avg('rating')
        : 0;

    $reviews = $manga->reviews()
        ->with('user')
        ->orderByDesc('updated_at')
        ->orderByDesc('id')
        ->paginate(10, ['*'], 'reviews_page')
        ->withQueryString()
        ->fragment('reviews');

    $myReview = auth()->check()
        ? $manga->reviews()
            ->where('user_id', auth()->id())
            ->first()
        : null;
@endphp

<section class="reviews-section" id="reviews">

    <h2 class="reviews-heading">Что думают читатели</h2>

    <div class="reviews-summary">

        <div class="reviews-average">

            {{ number_format($averageRating, 1, ',', '') }}

        </div>

        <div>

            <div class="reviews-stars"
                 aria-label="Средняя оценка {{ $averageRating }} из 5">

                @for ($star = 1; $star <= 5; $star++)

                    <span class="{{ $star <= round($averageRating)
                        ? 'star-filled'
                        : 'star-empty' }}">★</span>

                @endfor

            </div>

            <p class="reviews-muted">

                Всего оценок: {{ $reviewsCount }}

            </p>

        </div>

    </div>

    @auth

        <div class="reviews-form-panel">

            <h3>

                {{ $myReview
                    ? 'Ваш отзыв'
                    : 'Как вам эта история?' }}

            </h3>

            <form action="{{ route('reviews.store', [
                    'manga' => $manga->slug,
                ]) }}"
                  method="POST">

                @csrf

                <fieldset class="reviews-rating-field">

                    <legend>Ваша оценка *</legend>

                    <div class="reviews-rating-options">

                        @for ($rating = 5; $rating >= 1; $rating--)

                            <input type="radio"
                                   id="review-rating-{{ $rating }}"
                                   name="rating"
                                   value="{{ $rating }}"
                                   @checked(
                                       (int) old(
                                           'rating',
                                           $myReview?->rating ?? 0
                                       ) === $rating
                                   )
                                   required>

                            <label for="review-rating-{{ $rating }}"
                                   title="{{ $rating }} из 5">

                                <span aria-hidden="true">★</span>

                                <span class="reviews-sr-only">
                                    {{ $rating }} из 5
                                </span>

                            </label>

                        @endfor

                    </div>

                </fieldset>

                @error('rating')

                <p class="reviews-error">{{ $message }}</p>

                @enderror

                <div class="reviews-field">

                    <label for="review-comment">

                        Ваш отзыв

                    </label>

                    <textarea id="review-comment"
                              name="comment"
                              maxlength="2000"
                              rows="5"
                              placeholder="Поделитесь своим мнением о произведении...">{{ old('comment', $myReview?->comment) }}</textarea>

                    <small class="reviews-muted">

                        Необязательное поле.
                        Максимум 2000 символов.

                    </small>

                </div>

                @error('comment')

                <p class="reviews-error">{{ $message }}</p>

                @enderror

                <button type="submit"
                        class="reviews-button reviews-primary">

                    {{ $myReview
                        ? 'Сохранить изменения'
                        : 'Опубликовать отзыв' }}

                </button>

            </form>

            @if ($myReview)

                <details class="reviews-delete">

                    <summary>Удалить свой отзыв и оценку</summary>

                    <form action="{{ route('reviews.destroy', [
                            'manga' => $manga->slug,
                        ]) }}"
                          method="POST">

                        @csrf
                        @method('DELETE')

                        <p>
                            Удалить свою оценку и отзыв?
                            Это действие нельзя отменить.
                        </p>

                        <button type="submit"
                                class="reviews-button reviews-danger">

                            Подтвердить удаление

                        </button>

                    </form>

                </details>

            @endif

        </div>

    @else

        <div class="reviews-guest">

            <p>

                Хотите добавить свою оценку? Войдите —
                и сможете поддержать историю и поделиться мнением.

            </p>

            <a href="{{ route('login') }}"
               class="reviews-button reviews-primary">

                Войти и оценить

            </a>

        </div>

    @endauth

    <h3 class="reviews-list-heading">

        Отзывы читателей

    </h3>

    <div class="reviews-list">

        @forelse ($reviews as $review)

            <article class="reviews-item">

                <div class="reviews-item-header">

                    <div class="reviews-user">

                        @if ($review->user->avatar_url)

                            <img class="reviews-avatar"
                                 src="{{ asset(
                                     'storage/' .
                                     $review->user->avatar_url
                                 ) }}"
                                 alt="{{ $review->user->avatar_alt
                                     ?: 'Аватар пользователя' }}"
                                 loading="lazy">

                        @else

                            <div class="reviews-avatar reviews-avatar-placeholder"
                                 aria-hidden="true">

                                {{ mb_strtoupper(
                                    mb_substr(
                                        $review->user->username,
                                        0,
                                        1
                                    )
                                ) }}

                            </div>

                        @endif

                        <div>

                            <strong>

                                {{ $review->user->username }}

                            </strong>

                            <div class="reviews-muted">

                                {{ $review->updated_at
                                    ->format('d.m.Y H:i') }}

                            </div>

                        </div>

                    </div>

                    <div class="reviews-stars"
                         aria-label="Оценка {{ $review->rating }} из 5">

                        @for ($star = 1; $star <= 5; $star++)

                            <span class="{{ $star <= $review->rating
                                ? 'star-filled'
                                : 'star-empty' }}">★</span>

                        @endfor

                    </div>

                </div>

                @if ($review->comment)

                    <p class="reviews-comment">

                        {{ $review->comment }}

                    </p>

                @else

                    <p class="reviews-muted">

                        Читатель поставил оценку без комментария.

                    </p>

                @endif

            </article>

        @empty

            <div class="reviews-empty">

                <h3>Отзывов пока нет</h3>

                <p>Станьте первым, кто оценит произведение.</p>

            </div>

        @endforelse

    </div>

    @if ($reviews->hasPages())

        <div class="reviews-pagination">

            {{ $reviews->onEachSide(1)->links(
                'pagination.nekomang'
            ) }}

        </div>

    @endif

</section>
