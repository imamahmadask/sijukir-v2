<div>
    @if ($paginator->hasPages())
        <nav role="navigation" aria-label="Pagination Navigation" class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-xs font-semibold tracking-wide text-gray-500 uppercase dark:text-gray-400">
            <div class="flex items-center justify-between w-full sm:hidden">
                @if ($paginator->onFirstPage())
                    <span class="px-3 py-1 text-xs font-medium text-gray-400 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md cursor-default">
                        {!! __('pagination.previous') !!}
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                        class="px-3 py-1 text-xs font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-purple">
                        {!! __('pagination.previous') !!}
                    </a>
                @endif

                <span class="text-xs text-gray-600 dark:text-gray-400 normal-case">
                    Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
                </span>

                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                        class="px-3 py-1 text-xs font-medium text-gray-700 dark:text-gray-200 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-purple">
                        {!! __('pagination.next') !!}
                    </a>
                @else
                    <span class="px-3 py-1 text-xs font-medium text-gray-400 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md cursor-default">
                        {!! __('pagination.next') !!}
                    </span>
                @endif
            </div>

            <div class="hidden sm:flex sm:items-center sm:justify-between w-full">
                <span class="flex items-center normal-case text-sm text-gray-700 dark:text-gray-400 font-normal">
                    Menampilkan <span class="font-semibold mx-1">{{ $paginator->firstItem() ?? 0 }}</span> - <span class="font-semibold mx-1">{{ $paginator->lastItem() ?? 0 }}</span> dari <span class="font-semibold mx-1">{{ $paginator->total() }}</span> data
                </span>

                <ul class="inline-flex items-center gap-1">
                    <li>
                        @if ($paginator->onFirstPage())
                            <span class="px-2 py-1 rounded-md rounded-l-lg text-gray-400 dark:text-gray-600 cursor-not-allowed inline-flex items-center" aria-disabled="true">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                    <path d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" fill-rule="evenodd"></path>
                                </svg>
                            </span>
                        @else
                            <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                                class="px-2 py-1 rounded-md rounded-l-lg hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-purple inline-flex items-center" aria-label="Previous">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                    <path d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" fill-rule="evenodd"></path>
                                </svg>
                            </a>
                        @endif
                    </li>

                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <li><span class="px-3 py-1">{{ $element }}</span></li>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                <li>
                                    @if ($page == $paginator->currentPage())
                                        <span class="px-3 py-1 text-white transition-colors duration-150 bg-purple-600 border border-purple-600 rounded-md" aria-current="page">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a href="{{ $url }}"
                                            class="px-3 py-1 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-purple">
                                            {{ $page }}
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        @endif
                    @endforeach

                    <li>
                        @if ($paginator->hasMorePages())
                            <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                                class="px-2 py-1 rounded-md rounded-r-lg hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:shadow-outline-purple inline-flex items-center" aria-label="Next">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                    <path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" fill-rule="evenodd"></path>
                                </svg>
                            </a>
                        @else
                            <span class="px-2 py-1 rounded-md rounded-r-lg text-gray-400 dark:text-gray-600 cursor-not-allowed inline-flex items-center" aria-disabled="true">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                    <path d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" fill-rule="evenodd"></path>
                                </svg>
                            </span>
                        @endif
                    </li>
                </ul>
            </div>
        </nav>
    @endif
</div>
