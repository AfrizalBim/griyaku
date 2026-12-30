@extends('layouts.app')

@section('content')
<section class="wrap favorite-page owner-page">
    <h1>PropertiKu</h1>

    @if (session('pesanBerhasil'))
        <p class="success-message" role="status">{{ session('pesanBerhasil') }}</p>
    @endif

    <div class="owner-stats">
        <div><strong>{{ $jumlahProperti }}</strong> Jumlah Properti</div>
        <div><strong>{{ $jumlahTerjual }}</strong> Properti Terjual</div>
    </div>

    @forelse ($daftarProperti as $properti)
        @php
            $sudahTerjual = $properti->status_jual === 'terjual';
            $status = $sudahTerjual ? 'terjual' : $properti->status_verifikasi;
            $daftarUrlFoto = $properti->foto->isEmpty()
                ? [$properti->kategori->gambar_url]
                : $properti->foto->map->url->all();
            $daftarFotoKecil = array_slice($daftarUrlFoto, 1, 3);
            $jumlahFotoTersembunyi = max(count($daftarUrlFoto) - 4, 0);
        @endphp

        <article class="owner-card">
            <div class="owner-gallery {{ $daftarFotoKecil ? '' : 'owner-gallery-single' }}"
                 data-daftar-foto="{{ json_encode($daftarUrlFoto) }}" data-judul-foto="{{ $properti->judul }}">
                <button type="button" class="photo-button" data-indeks-foto="0" aria-label="Perbesar foto utama">
                    <img src="{{ $daftarUrlFoto[0] }}" alt="{{ $properti->judul }}" loading="lazy">
                </button>
                @if ($daftarFotoKecil)
                    <div class="owner-thumbs">
                        @foreach ($daftarFotoKecil as $urlFoto)
                            <button type="button" class="photo-button" data-indeks-foto="{{ $loop->iteration }}" aria-label="Perbesar foto {{ $loop->iteration + 1 }}">
                                <img src="{{ $urlFoto }}" alt="" loading="lazy">
                                @if ($loop->last && $jumlahFotoTersembunyi > 0)
                                    <span class="thumb-more">+{{ $jumlahFotoTersembunyi }}</span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="owner-info">
                <span class="status status-{{ $status }}">{{ ucfirst($status) }}</span>
                <h2>{{ $properti->judul }}</h2>
                <p class="detail-price">{{ $properti->harga_singkat }}</p>
                @if ($status === 'ditolak' && $properti->alasan_penolakan)
                    <p>Alasan: {{ $properti->alasan_penolakan }}</p>
                @endif
            </div>

            <div class="owner-actions">
                <a href="{{ route('propertiku.edit', $properti) }}" class="btn">Edit</a>
                <form method="post" action="{{ route('propertiku.status', $properti) }}"
                      data-konfirmasi="{{ $sudahTerjual ? 'Tandai properti ini tersedia lagi?' : 'Tandai properti ini sudah terjual?' }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status_jual" value="{{ $sudahTerjual ? 'tersedia' : 'terjual' }}">
                    <button class="btn btn-secondary">{{ $sudahTerjual ? 'Tandai Tersedia' : 'Tandai Terjual' }}</button>
                </form>
                <form method="post" action="{{ route('propertiku.hapus', $properti) }}" data-konfirmasi="Hapus properti ini?">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </article>
    @empty
        <p>Belum ada properti. <a href="{{ route('propertiku.tambah') }}">Jual properti pertama Anda</a></p>
    @endforelse

    {{ $daftarProperti->links('partials.pagination-angka') }}
</section>
@endsection
