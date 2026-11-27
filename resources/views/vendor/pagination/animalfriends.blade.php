@if ($paginator->hasPages() || $paginator->total() > 0)
    <nav class="af-pagination" role="navigation" aria-label="Navigasi Halaman Katalog">
        <div class="af-pagination-summary">
            <span class="af-pagination-dot" aria-hidden="true">🐾</span>
            <span>
                Menampilkan
                <strong>{{ $paginator->firstItem() ?? 0 }}</strong>
                sampai
                <strong>{{ $paginator->lastItem() ?? 0 }}</strong>
                dari
                <strong>{{ $paginator->total() }}</strong>
                {{ $itemLabel ?? 'hewan' }}
            </span>
        </div>

        @if ($paginator->hasPages())
            <div class="af-pagination-controls">
                {{-- Previous Page Link --}}
                @if ($paginator->onFirstPage())
                    <span class="af-page-btn is-disabled" aria-disabled="true" aria-label="Halaman sebelumnya">
                        <span aria-hidden="true">←</span>
                        <span>Sebelumnya</span>
                    </span>
                @else
                    <a class="af-page-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">
                        <span aria-hidden="true">←</span>
                        <span>Sebelumnya</span>
                    </a>
                @endif

                {{-- Page Numbers --}}
                <div class="af-page-numbers">
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span class="af-page-ellipsis" aria-disabled="true">{{ $element }}</span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span class="af-page-num is-active" aria-current="page">{{ $page }}</span>
                                @else
                                    <a class="af-page-num" href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                </div>

                {{-- Next Page Link --}}
                @if ($paginator->hasMorePages())
                    <a class="af-page-btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya">
                        <span>Berikutnya</span>
                        <span aria-hidden="true">→</span>
                    </a>
                @else
                    <span class="af-page-btn is-disabled" aria-disabled="true" aria-label="Halaman berikutnya">
                        <span>Berikutnya</span>
                        <span aria-hidden="true">→</span>
                    </span>
                @endif
            </div>
        @endif
    </nav>
@endif
