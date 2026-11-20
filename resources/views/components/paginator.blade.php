
@if ($paginator->hasPages())
    <nav aria-label="Пагинация">

        {{-- Предыдущая страница --}}
        @if ($paginator->onFirstPage())
            <span aria-disabled="true">&larr;</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev">
                &larr;
            </a>
        @endif

        {{-- Номера страниц --}}
        @php
            $current = $paginator->currentPage();
            $last = $paginator->lastPage();

            $start = max(1, $current - 4);
            $end = min($last, $start + 8);

            $start = max(1, $end - 8);
        @endphp

        @for ($page = $start; $page <= $end; $page++)
            @if ($page == $current)
                <span aria-current="page">
                    {{ $page }}
                </span>
            @else
                <a href="{{ $paginator->url($page) }}">
                    {{ $page }}
                </a>
            @endif
        @endfor

        {{-- Последняя страница --}}
        @if ($last > 9)
            @if ($end < $last)
                <span>...</span>

                @if ($last != $current)
                    <a href="{{ $paginator->url($last) }}">
                        {{ $last }}
                    </a>
                @endif
            @endif
        @endif

        {{-- Следующая страница --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next">
                &rarr;
            </a>
        @else
            <span aria-disabled="true">&rarr;</span>
        @endif

    </nav>
@endif
