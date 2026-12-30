@php
    $fotoUtama = $properti->foto->first();
    $daftarFotoKecil = $properti->foto->slice(1, 3)->values();
    $jumlahFotoTersembunyi = max($properti->foto->count() - 4, 0);
    $lokasi = $properti->kecamatan;
    $sudahDifavoritkan = in_array($properti->id, $idPropertiFavorit);
@endphp

<article class="card">
    <div class="photos">
        <img class="main" src="{{ $fotoUtama?->url ?? $properti->kategori->gambar_url }}" alt="{{ $properti->judul }}" loading="lazy">
        <div class="thumbs">
            @foreach ($daftarFotoKecil as $foto)
                <div class="thumb">
                    <img src="{{ $foto->url }}" alt="" loading="lazy">
                    @if ($loop->last && $jumlahFotoTersembunyi > 0)
                        <span class="thumb-more">+{{ $jumlahFotoTersembunyi }}</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
    <div class="body">
        <div class="meta">
            @if ($luas = $properti->luas_tanah ?? $properti->luas_bangunan)
                <span>Luas : {{ $luas }} m²</span>
            @endif
            <span class="waktu">{{ $properti->created_at->locale('id')->diffForHumans() }}</span>
        </div>
        <h3 title="{{ $properti->judul }}">{{ $properti->judul }}</h3>
        <p>{{ $lokasi->kota->provinsi->nama }} &rsaquo; {{ $lokasi->kota->nama }} &rsaquo; {{ $lokasi->nama }}</p>
        <div class="price">{{ $properti->harga_singkat }}</div>
        <div class="agent">
            @if ($properti->user->foto)
                <img class="avatar" src="{{ asset('storage/' . $properti->user->foto) }}" alt="">
            @else
                <b class="avatar">{{ Str::of($properti->user->nama)->afterLast(' ')->substr(0, 1)->upper() }}</b>
            @endif
            {{ $properti->user->nama }}
        </div>
        <div class="actions">
            @auth
                <form method="post" action="{{ route('properti.favorit', $properti) }}">
                    @csrf
                    <button class="fav" aria-label="Favorit" aria-pressed="{{ $sudahDifavoritkan ? 'true' : 'false' }}"><x-icon.heart /></button>
                </form>
            @else
                <button class="fav" type="button" disabled title="Login untuk menyimpan favorit" aria-label="Login untuk menyimpan favorit"><x-icon.heart /></button>
            @endauth
            <a href="{{ route('properti.detail', $properti) }}" class="btn">Detail</a>
        </div>
    </div>
</article>
