
@extends('moderation.layouts.app')

@section('title', 'Отзывы')

@section('content')

    <div class="crud-heading">

        <div>

            <h1>Отзывы пользователей</h1>

            <p>
                Просмотр и модерация пользовательских отзывов.
            </p>

        </div>

    </div>

    <section class="admin-panel management-panel">

        <form action="{{ route('moderation.reviews.index') }}"
              method="GET"
              class="management-filter">

            <div class="management-field">

                <label for="search">Поиск отзывов</label>

                <input type="search"
                       id="search"
                       name="search"
                       maxlength="100"
                       value="{{ $search }}"
                       placeholder="Пользователь, манга или текст">

            </div>

            <button type="submit"
                    class="admin-button admin-button-primary">

                Найти

            </button>

            <a href="{{ route('moderation.reviews.index') }}"
               class="admin-button admin-button-secondary">

                Сбросить

            </a>

        </form>

    </section>

    <div class="management-result">

        Найдено отзывов: {{ $reviews->total() }}

    </div>

    <div class="management-review-list">

        @forelse ($reviews as $review)

            <article class="admin-panel management-review">

                <div class="management-review-header">

                    <div>

                        <h3>{{ $review->user->username }}</h3>

                        <small class="management-muted">

                            {{ $review->user->role?->name }}

                        </small>

                        <p>

                            <a href="{{ route('manga.show', $review->manga->slug) }}#reviews"
                               class="management-manga-link">

                                {{ $review->manga->title }}

                            </a>

                        </p>

                        <small class="management-muted">

                            {{ $review->updated_at?->format('d.m.Y H:i') }}

                        </small>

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

                <div class="moderation-review-actions">

                    @if (auth()->user()->isAdmin() || $review->user->isReader())

                        <details class="moderation-action">

                            <summary class="admin-button admin-button-danger">

                                Удалить отзыв

                            </summary>

                            <form action="{{ route('moderation.reviews.destroy', $review) }}"
                                  method="POST"
                                  class="moderation-action-form">

                                @csrf
                                @method('DELETE')

                                <p>

                                    Отзыв и оценка будут удалены.
                                    Отменить это действие нельзя.

                                </p>

                                <label class="moderation-checkbox">

                                    <input type="checkbox"
                                           name="confirmation"
                                           value="1"
                                           required>

                                    Подтверждаю удаление

                                </label>

                                <button type="submit"
                                        class="admin-button admin-button-danger">

                                    Подтвердить удаление

                                </button>

                            </form>

                        </details>

                    @else

                        <span class="management-protected">

                            Отзыв защищён от удаления модератором

                        </span>

                    @endif

                </div>

            </article>

        @empty

            <section class="admin-panel management-empty">

                Отзывы не найдены.

            </section>

        @endforelse

    </div>

    @if ($reviews->hasPages())

        <div class="management-pagination">

            {{ $reviews->onEachSide(1)->links('pagination.nekomang') }}

        </div>

    @endif

@endsection
