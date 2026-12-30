@php
    $fotoUtama = $properti->foto->first();
    $daftarFotoKecil = $properti->foto->slice(1, 3)->values();
    $jumlahFotoTersembunyi = max($properti->foto->count() - 4, 0);
    // Semua foto untuk pop up, pakai gambar kategori jika belum ada foto
    $daftarUrlFoto = $properti->foto->isEmpty()
        ? [$properti->kategori->gambar_url]
        : $properti->foto->map->url->all();
    $lokasi = $properti->kecamatan;
    $luas = $properti->ambilLuasUtama()['nilai'];
    $sudahDifavoritkan = in_array($properti->id, $idPropertiFavorit);
@endphp

<article class="card">
    <div class="photos" data-daftar-foto="{{ json_encode($daftarUrlFoto) }}" data-judul-foto="{{ $properti->judul }}">
        <button type="button" class="photo-button" data-indeks-foto="0" aria-label="Perbesar foto utama">
            <img class="main" src="{{ $daftarUrlFoto[0] }}" alt="{{ $properti->judul }}" loading="lazy">
        </button>
        <div class="thumbs">
            @foreach ($daftarFotoKecil as $foto)
                <div class="thumb">
                    <button type="button" class="photo-button" data-indeks-foto="{{ $loop->iteration }}" aria-label="Perbesar foto {{ $loop->iteration + 1 }}">
                        <img src="{{ $foto->url }}" alt="" loading="lazy">
                        @if ($loop->last && $jumlahFotoTersembunyi > 0)
                            <span class="thumb-more">+{{ $jumlahFotoTersembunyi }}</span>
                        @endif
                    </button>
                </div>
            @endforeach
        </div>
    </div>
    <div class="body">
        <div class="meta">
            <span>Luas : {{ $luas === null ? '-' : $luas . ' m²' }}</span>
            <span class="waktu">{{ $properti->created_at->locale('id')->diffForHumans() }}</span>
        </div>
        <h3 title="{{ $properti->judul }}">
            <a href="{{ route('properti.detail', $properti) }}">{{ $properti->judul }}</a>
        </h3>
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
