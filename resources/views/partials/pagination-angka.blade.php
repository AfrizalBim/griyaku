@if ($paginator->hasPages())
    <nav class="pagination pagination-angka" aria-label="Halaman properti">
        @if ($paginator->onFirstPage())
            <span class="page-link disabled" aria-hidden="true">&lsaquo;</span>
        @else
            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" aria-label="Sebelumnya">&lsaquo;</a>
        @endif

        @foreach ($elements as $elemen)
            @if (is_string($elemen))
                <span>{{ $elemen }}</span>
            @else
                @foreach ($elemen as $nomorHalaman => $urlHalaman)
                    <a href="{{ $urlHalaman }}" @class(['page-link', 'active' => $nomorHalaman === $paginator->currentPage()])
                       @if ($nomorHalaman === $paginator->currentPage()) aria-current="page" @endif>{{ $nomorHalaman }}</a>
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" aria-label="Berikutnya">&rsaquo;</a>
        @else
            <span class="page-link disabled" aria-hidden="true">&rsaquo;</span>
        @endif
    </nav>
@endif
