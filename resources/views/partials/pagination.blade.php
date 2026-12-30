    @if ($daftarHalaman->hasPages())
        <nav class="pagination" aria-label="Halaman properti">
            @unless ($daftarHalaman->onFirstPage())
                <a class="btn" href="{{ $daftarHalaman->previousPageUrl() }}">Sebelumnya</a>
            @endunless
            <span>Halaman {{ $daftarHalaman->currentPage() }} dari {{ $daftarHalaman->lastPage() }}</span>
            @if ($daftarHalaman->hasMorePages())
                <a class="btn" href="{{ $daftarHalaman->nextPageUrl() }}">Berikutnya</a>
            @endif
        </nav>
    @endif
