@extends('layouts.app')

@section('content')
<section class="wrap profile">
    <header class="profile-head">
        @if ($pengguna->foto)
            <img class="profile-avatar" src="{{ asset('storage/' . $pengguna->foto) }}" alt="">
        @else
            <b class="profile-avatar">{{ Str::of($pengguna->nama)->afterLast(' ')->substr(0, 1)->upper() }}</b>
        @endif
        <h1>{{ $pengguna->nama }}</h1>
        @if ($pengguna->created_at)
            <p>Bergabung sejak {{ $pengguna->created_at->locale('id')->translatedFormat('F Y') }}</p>
        @endif
        <button type="button" class="profile-edit" data-buka-modal="modal-profil">Edit Profil</button>
        @if (session('pesanBerhasil'))
            <p class="success-message" role="status">{{ session('pesanBerhasil') }}</p>
        @endif
    </header>

    <ul class="profile-contacts">
        <li><x-icon.mail /> {{ $pengguna->email }}</li>
        <li><x-icon.phone /> {{ $pengguna->no_telp ?: '-' }}</li>
    </ul>

    <div class="profile-stats">
        <div><strong>{{ $jumlahPropertiSaya }}</strong> Propertiku</div>
        <a href="{{ route('favorit.index') }}"><strong>{{ $jumlahFavorit }}</strong> Favorit</a>
        <div><strong>{{ $jumlahJadwalSurvei }}</strong> Jadwal Survei</div>
    </div>

    <h2>Jadwal Survei Terbaru</h2>
    <ul class="survey-list">
        @forelse ($daftarJadwalSurvei as $jadwalSurvei)
            @php($properti = $jadwalSurvei->properti)
            <li>
                <div>
                    @if ($properti && $properti->status_verifikasi === 'aktif' && $properti->status_jual === 'tersedia')
                        <a href="{{ route('properti.detail', $properti) }}">{{ $properti->judul }}</a>
                    @else
                        <span>{{ $properti?->judul ?? 'Properti sudah dihapus' }}</span>
                    @endif
                    <small>{{ $jadwalSurvei->waktu_survei->locale('id')->translatedFormat('l, d F Y - H.i') }}</small>
                </div>
                <span class="status status-{{ $jadwalSurvei->status }}">{{ ucfirst($jadwalSurvei->status) }}</span>
            </li>
        @empty
            <li>Belum ada jadwal survei.</li>
        @endforelse
    </ul>
</section>

<dialog class="modal" id="modal-profil" aria-labelledby="judul-modal-profil" @if ($errors->any()) data-buka-otomatis @endif>
    <div class="modal-head">
        <h2 id="judul-modal-profil">Edit Profil</h2>
        <button type="button" class="modal-close" data-tutup-modal aria-label="Tutup">&times;</button>
    </div>

    <form method="post" action="{{ route('profil.perbarui') }}" enctype="multipart/form-data" class="modal-form">
        @csrf
        @method('PUT')
        <label>
            Nama
            <input type="text" name="nama" value="{{ old('nama', $pengguna->nama) }}" maxlength="100" required>
        </label>
        <label>
            No. Telepon
            <input type="tel" name="no_telp" value="{{ old('no_telp', $pengguna->no_telp) }}" maxlength="20" required>
        </label>
        <label>
            Foto Profil (opsional, maks. 2 MB)
            <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
        </label>

        @foreach ($errors->all() as $pesanGalat)
            <p class="form-error">{{ $pesanGalat }}</p>
        @endforeach

        <button class="btn">Simpan</button>
    </form>
</dialog>
@endsection
