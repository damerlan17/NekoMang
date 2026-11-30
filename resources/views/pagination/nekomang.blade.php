
@if ($paginator->hasPages())
    <div class="nekomang-pagination">

        {{-- Pagination results information --}}

        <div class="nekomang-pagination-info">
            <p class="nekomang-pagination-results">
                Показано

                <strong>
                    {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}
                </strong>

                из

                <strong>
                    {{ $paginator->total() }}
                </strong>

                {{ trans_choice(
                    'произведения|произведений|произведений',
                    $paginator->total(),
                    [],
                    'ru'
                ) }}
            </p>
        </div>

        {{-- Pagination navigation --}}

        <nav
            class="nekomang-pagination-nav"
            aria-label="Навигация по страницам"
        >
            <ul class="nekomang-pagination-list">

                {{-- Previous page --}}

                @if ($paginator->onFirstPage())
                    <li class="nekomang-pagination-item">
                        <span
                            class="nekomang-pagination-link nekomang-pagination-arrow is-disabled"
                            aria-disabled="true"
                            aria-label="Предыдущая страница недоступна"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="18"
                                height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="m15 18-6-6 6-6"/>
                            </svg>
                        </span>
                    </li>
                @else
                    <li class="nekomang-pagination-item">
                        <a
                            href="{{ $paginator->previousPageUrl() }}"
                            class="nekomang-pagination-link nekomang-pagination-arrow"
                            rel="prev"
                            aria-label="Предыдущая страница"
                            title="Предыдущая страница"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="18"
                                height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="m15 18-6-6 6-6"/>
                            </svg>
                        </a>
                    </li>
                @endif

                {{-- Pagination elements --}}

                @foreach ($elements as $element)

                    {{-- Three dots separator --}}

                    @if (is_string($element))
                        <li class="nekomang-pagination-item">
                            <span
                                class="nekomang-pagination-dots"
                                aria-hidden="true"
                            >
                                {{ $element }}
                            </span>
                        </li>
                    @endif

                    {{-- Page numbers --}}

                    @if (is_array($element))
                        @foreach ($element as $page => $url)

                            @if ($page == $paginator->currentPage())
                                <li class="nekomang-pagination-item">
                                    <span
                                        class="nekomang-pagination-link is-active"
                                        aria-current="page"
                                        aria-label="Страница {{ $page }}, текущая"
                                    >
                                        {{ $page }}
                                    </span>
                                </li>
                            @else
                                <li class="nekomang-pagination-item">
                                    <a
                                        href="{{ $url }}"
                                        class="nekomang-pagination-link"
                                        aria-label="Перейти на страницу {{ $page }}"
                                        title="Страница {{ $page }}"
                                    >
                                        {{ $page }}
                                    </a>
                                </li>
                            @endif

                        @endforeach
                    @endif

                @endforeach

                {{-- Next page --}}

                @if ($paginator->hasMorePages())
                    <li class="nekomang-pagination-item">
                        <a
                            href="{{ $paginator->nextPageUrl() }}"
                            class="nekomang-pagination-link nekomang-pagination-arrow"
                            rel="next"
                            aria-label="Следующая страница"
                            title="Следующая страница"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="18"
                                height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </a>
                    </li>
                @else
                    <li class="nekomang-pagination-item">
                        <span
                            class="nekomang-pagination-link nekomang-pagination-arrow is-disabled"
                            aria-disabled="true"
                            aria-label="Следующая страница недоступна"
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="18"
                                height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                aria-hidden="true"
                            >
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </span>
                    </li>
                @endif

            </ul>
        </nav>

        {{-- Current page information --}}

        <p class="nekomang-pagination-current">
            Страница {{ $paginator->currentPage() }}
            из {{ $paginator->lastPage() }}
        </p>

    </div>
@endif
