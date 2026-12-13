
@extends('moderation.layouts.app')

@section('title', 'Панель модерации')

@section('content')

    <div class="crud-heading">

        <div>

            <h1>Панель модерации</h1>

            <p>
                Добро пожаловать, {{ auth()->user()->username }}!
            </p>

        </div>

    </div>

    <section class="admin-panel moderation-panel">

        <h2>Статистика сайта</h2>

        <div class="moderation-stat-list">

            <a href="{{ route('moderation.users.index') }}"
               class="moderation-stat-row">

                <span>Читатели</span>

                <strong>{{ $readersCount }}</strong>

            </a>

            <a href="{{ route('moderation.blocks.index') }}"
               class="moderation-stat-row">

                <span>Заблокированные аккаунты</span>

                <strong>{{ $blockedCount }}</strong>

            </a>

            <a href="{{ route('moderation.reviews.index') }}"
               class="moderation-stat-row">

                <span>Оценки и отзывы</span>

                <strong>{{ $reviewsCount }}</strong>

            </a>

            <div class="moderation-stat-row">

                <span>Модераторы</span>

                <strong>{{ $moderatorsCount }}</strong>

            </div>

        </div>

    </section>

    <section class="admin-panel moderation-panel">

        <div class="moderation-section-heading">

            <h2>Последние отзывы</h2>

            <a href="{{ route('moderation.reviews.index') }}"
               class="admin-button admin-button-secondary">

                Все отзывы

            </a>

        </div>

        @forelse ($latestReviews as $review)

            <article class="moderation-recent-review">

                <div class="moderation-section-heading">

                    <strong>
                        {{ $review->user->username }}
                    </strong>

                    <span class="management-muted">

                        {{ $review->rating }} из 5

                    </span>

                </div>

                <a href="{{ route('manga.show', $review->manga->slug) }}#reviews"
                   class="management-manga-link">

                    {{ $review->manga->title }}

                </a>

                <p>

                    {{ \Illuminate\Support\Str::limit(
                        $review->comment ?: 'Оценка без текста.',
                        180
                    ) }}

                </p>

                <small class="management-muted">

                    {{ $review->updated_at?->format('d.m.Y H:i') }}

                </small>

            </article>

        @empty

            <p class="management-muted">

                Отзывов пока нет.

            </p>

        @endforelse

    </section>

@endsection
