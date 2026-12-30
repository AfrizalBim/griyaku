@extends('layouts.app')

@section('content')
<section class="wrap category-row">
    <div class="section-head">
        <h1>Galery</h1>
        <form action="{{ route('galery.index') }}" method="get" class="sort">
            <label for="urutkan">Urutkan :</label>
            <select name="urutkan" id="urutkan" data-kirim-otomatis>
                @foreach (\App\Models\Properti::PILIHAN_URUTAN as $kunci => [$label])
                    <option value="{{ $kunci }}" @selected($urutanAktif === $kunci)>{{ $label }}</option>
                @endforeach
            </select>
            <noscript><button>Terapkan</button></noscript>
        </form>
    </div>

    <div class="galery-grid">
        @forelse ($daftarProperti as $properti)
            @php($sudahDifavoritkan = in_array($properti->id, $idPropertiFavorit))
            <article class="galery-item">
                <a href="{{ route('properti.detail', $properti) }}" class="galery-link">
                    <img src="{{ $properti->foto->first()->url }}" alt="{{ $properti->judul }}" loading="lazy">
                </a>
                <div class="galery-info">
                    <h2>{{ $properti->judul }}</h2>
                    @auth
                        <form method="post" action="{{ route('properti.favorit', $properti) }}">
                            @csrf
                            <button class="galery-fav" aria-label="Favorit" aria-pressed="{{ $sudahDifavoritkan ? 'true' : 'false' }}"><x-icon.heart /></button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="galery-fav" aria-label="Login untuk menyimpan favorit" title="Login untuk menyimpan favorit"><x-icon.heart /></a>
                    @endauth
                </div>
            </article>
        @empty
            <p>Belum ada foto properti.</p>
        @endforelse
    </div>

    {{ $daftarProperti->onEachSide(1)->links('partials.pagination-angka') }}
</section>
@endsection
