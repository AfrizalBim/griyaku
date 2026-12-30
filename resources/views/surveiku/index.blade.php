@extends('layouts.app')

@section('content')
<section class="wrap favorite-page owner-page">
    <h1>SurveiKu</h1>

    @if (session('pesanBerhasil'))
        <p class="success-message" role="status">{{ session('pesanBerhasil') }}</p>
    @endif

    <nav class="tabs" aria-label="Jenis jadwal survei">
        <a href="{{ route('surveiku.index') }}" @class(['active' => $tabAktif === 'diajukan'])>Survei Diajukan</a>
        <a href="{{ route('surveiku.index', ['tab' => 'masuk']) }}" @class(['active' => $tabAktif === 'masuk'])>
            Perlu Verifikasi
            @if ($jumlahMenungguVerifikasi)
                <span class="tab-count">{{ $jumlahMenungguVerifikasi }}</span>
            @endif
        </a>
    </nav>

    @forelse ($daftarJadwal as $jadwal)
        @php
            $properti = $jadwal->properti;
            $daftarUrlFoto = $properti->foto->isEmpty()
                ? [$properti->kategori->gambar_url]
                : $properti->foto->map->url->all();
            $daftarFotoKecil = array_slice($daftarUrlFoto, 1, 3);
            $jumlahFotoTersembunyi = max(count($daftarUrlFoto) - 4, 0);
            $iklanMasihTampil = ! $properti->trashed() && $properti->status_verifikasi === 'aktif' && $properti->status_jual === 'tersedia';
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
                <span class="status status-{{ $jadwal->status }}">{{ ucfirst($jadwal->status) }}</span>
                <h2>{{ $properti->judul }}</h2>
                <p class="detail-price">{{ $properti->harga_singkat }}</p>
                @if ($tabAktif === 'masuk')
                    <p>Diajukan oleh: <strong>{{ $jadwal->user->nama }}</strong> ({{ $jadwal->user->no_telp }})</p>
                @endif
                @if ($jadwal->catatan)
                    <p>Catatan: {{ $jadwal->catatan }}</p>
                @endif
            </div>

            <div class="owner-actions">
                <p class="survey-schedule">
                    {{ $jadwal->waktu_survei->locale('id')->translatedFormat('l, d F Y') }}
                    <strong>{{ $jadwal->waktu_survei->format('H.i') }}</strong>
                </p>

                @if ($tabAktif === 'masuk')
                    @php
                        $daftarAksi = match (true) {
                            $jadwal->status === 'menunggu' && $jadwal->waktu_survei->isFuture() && $properti->sedangTampil() => ['disetujui' => ['Setujui', ''], 'ditolak' => ['Tolak', 'btn-danger']],
                            $jadwal->status === 'menunggu' => ['ditolak' => ['Tolak', 'btn-danger']],
                            $jadwal->status === 'disetujui' && $jadwal->waktu_survei->isPast() => ['selesai' => ['Tandai Selesai', 'btn-secondary']],
                            default => [],
                        };
                    @endphp
                    @foreach ($daftarAksi as $statusBaru => [$labelTombol, $kelasTombol])
                        <form method="post" action="{{ route('surveiku.verifikasi', $jadwal) }}" data-konfirmasi="{{ $labelTombol }} jadwal survei ini?">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="{{ $statusBaru }}">
                            <button class="btn {{ $kelasTombol }}">{{ $labelTombol }}</button>
                        </form>
                    @endforeach
                @else
                    @if ($iklanMasihTampil)
                        <a href="{{ route('properti.detail', $properti) }}" class="btn">Detail</a>
                    @endif
                    @if (in_array($jadwal->status, ['menunggu', 'disetujui']))
                        <form method="post" action="{{ route('surveiku.batal', $jadwal) }}" data-konfirmasi="Batalkan jadwal survei ini?">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-danger">Batalkan</button>
                        </form>
                    @endif
                @endif
            </div>
        </article>
    @empty
        <p>{{ $tabAktif === 'masuk' ? 'Belum ada permintaan survei.' : 'Anda belum mengajukan survei.' }}</p>
    @endforelse

    {{ $daftarJadwal->links('partials.pagination-angka') }}
</section>
@endsection
