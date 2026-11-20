@if ($paginator->hasPages())

    <nav aria-label="Пагинация"
         class="flex flex-wrap items-center justify-center gap-2">

        {{-- Предыдущая страница --}}
        @if ($paginator->onFirstPage())

            <span class="flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-gray-600"
                  aria-disabled="true">
                &larr;
            </span>

        @else

            <a href="{{ $paginator->previousPageUrl() }}"
               rel="prev"
               class="flex h-10 w-10 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-gray-300 transition hover:border-blue-500 hover:bg-gray-700 hover:text-white">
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

                <span aria-current="page"
                      class="flex h-10 min-w-10 items-center justify-center rounded-lg border border-blue-500 bg-blue-600 px-3 font-medium text-white shadow-lg shadow-blue-600/20">
                    {{ $page }}
                </span>

            @else

                <a href="{{ $paginator->url($page) }}"
                   class="flex h-10 min-w-10 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 px-3 font-medium text-gray-300 transition hover:border-blue-500 hover:bg-gray-700 hover:text-white">
                    {{ $page }}
                </a>

            @endif

        @endfor

        {{-- Последняя страница --}}
        @if ($last > 9 && $end < $last)

            <span class="flex h-10 items-center px-1 text-gray-500">
                ...
            </span>

            @if ($last != $current)

                <a href="{{ $paginator->url($last) }}"
                   class="flex h-10 min-w-10 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 px-3 font-medium text-gray-300 transition hover:border-blue-500 hover:bg-gray-700 hover:text-white">
                    {{ $last }}
                </a>

            @endif

        @endif

        {{-- Следующая страница --}}
        @if ($paginator->hasMorePages())

            <a href="{{ $paginator->nextPageUrl() }}"
               rel="next"
               class="flex h-10 w-10 items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-gray-300 transition hover:border-blue-500 hover:bg-gray-700 hover:text-white">
                &rarr;
            </a>

        @else

            <span class="flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-lg border border-gray-700 bg-gray-800 text-gray-600"
                  aria-disabled="true">
                &rarr;
            </span>

        @endif

    </nav>

@endif
