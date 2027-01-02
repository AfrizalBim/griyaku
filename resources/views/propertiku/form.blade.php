@extends('layouts.app')

@section('content')
@php
    $sedangEdit = $properti->exists;
    $pengguna = auth()->user();
    $luasTersimpan = $sedangEdit ? $properti->ambilLuasUtama()['nilai'] : null;
    $daftarFoto = $sedangEdit ? $properti->foto : collect();
@endphp

<article class="wrap detail sell">
    <a href="{{ route('propertiku.index') }}" class="back back-detail" aria-label="Kembali"><x-icon.arrow-left /></a>

    <form method="post" id="form-properti" enctype="multipart/form-data"
          action="{{ $sedangEdit ? route('propertiku.perbarui', $properti) : route('propertiku.simpan') }}">
        @csrf
        @if ($sedangEdit) @method('PUT') @endif

        @foreach ($errors->all() as $pesanGalat)
            <p class="form-error" role="alert">{{ $pesanGalat }}</p>
        @endforeach

        <div data-kelola-foto data-maksimal="{{ $maksimalFoto }}"
             data-foto-lama="{{ $daftarFoto->map(fn ($foto) => ['id' => $foto->id, 'url' => $foto->url])->values()->toJson() }}">
            <div class="gallery">
                <button type="button" class="photo-slot"><span>+ Foto utama</span><img alt="Foto 1" hidden></button>
                <div class="gallery-side">
                    @for ($nomorSlot = 2; $nomorSlot <= 4; $nomorSlot++)
                        <button type="button" class="photo-slot"><span>+ Foto {{ $nomorSlot }}</span><img alt="Foto {{ $nomorSlot }}" hidden></button>
                    @endfor
                </div>
            </div>
            <div class="extra-photos"></div>
            <p class="photo-hint">Klik kotak untuk memilih foto. Maksimal {{ $maksimalFoto }} foto, masing-masing 2 MB.</p>
            <p class="form-error photo-error" role="alert"></p>

            {{-- Diisi oleh JavaScript lalu dikirim bersama form --}}
            <input type="file" name="foto[]" id="input-foto" accept="image/jpeg,image/png,image/webp" multiple hidden>
            <div data-perubahan-foto-lama hidden></div>
            <input type="file" data-pemilih-foto accept="image/jpeg,image/png,image/webp" multiple hidden>
        </div>

        <div class="detail-content">
            <div class="detail-info sell-fields">
                <input type="text" name="judul" class="sell-title" value="{{ old('judul', $properti->judul) }}" placeholder="Judul" aria-label="Judul" maxlength="150" required>
                <input type="text" name="alamat" value="{{ old('alamat', $properti->alamat) }}" placeholder="Alamat" aria-label="Alamat" maxlength="255" required>
                @php
                    $kecamatanDipilih = (string) old('kecamatan_id', $properti->kecamatan_id);
                    $kotaDipilih = (string) old('kota_id', $properti->kecamatan?->kota_id);
                @endphp
                <select name="kota_id" aria-label="Kota atau kabupaten" data-pilih-kota required>
                    <option value="">Pilih kabupaten/kota</option>
                    @foreach ($daftarKota as $kota)
                        <option value="{{ $kota->id }}" data-nama="{{ $kota->nama }}" data-provinsi="{{ $kota->provinsi->nama }}" @selected($kotaDipilih === (string) $kota->id)>{{ $kota->nama }}</option>
                    @endforeach
                    <option value="lainnya" @selected($kotaDipilih === 'lainnya')>Lainnya (isi sendiri)</option>
                </select>
                <select name="kecamatan_id" aria-label="Kecamatan" data-pilih-lokasi required>
                    <option value="">Pilih kecamatan</option>
                    @foreach ($daftarKota as $kota)
                        @foreach ($kota->kecamatan as $kecamatan)
                            <option value="{{ $kecamatan->id }}" data-kota="{{ $kota->id }}" @selected($kecamatanDipilih === (string) $kecamatan->id)>{{ $kecamatan->nama }}</option>
                        @endforeach
                    @endforeach
                    <option value="lainnya" @selected($kecamatanDipilih === 'lainnya')>Lainnya (isi sendiri)</option>
                </select>
                <fieldset class="lokasi-baru" data-lokasi-baru @if ($kecamatanDipilih !== 'lainnya') hidden disabled @endif>
                    <input type="text" name="provinsi_baru" value="{{ old('provinsi_baru') }}" placeholder="Provinsi, contoh: Jawa Timur" aria-label="Provinsi" maxlength="100" required>
                    <input type="text" name="kota_baru" value="{{ old('kota_baru') }}" placeholder="Kota/Kabupaten, contoh: Kabupaten Nganjuk" aria-label="Nama kota atau kabupaten" maxlength="100" required>
                    <input type="text" name="kecamatan_baru" value="{{ old('kecamatan_baru') }}" placeholder="Kecamatan" aria-label="Nama kecamatan" maxlength="100" required>
                </fieldset>
                <select name="kategori_id" aria-label="Kategori" data-pilih-kategori required>
                    <option value="">Pilih kategori</option>
                    @foreach ($daftarKategori as $kategori)
                        <option value="{{ $kategori->id }}" data-nama="{{ $kategori->nama }}" @selected(old('kategori_id', $properti->kategori_id) == $kategori->id)>{{ $kategori->nama }}</option>
                    @endforeach
                </select>

                <h2>Harga</h2>
                <input type="number" name="harga" value="{{ old('harga', $properti->harga) }}" placeholder="Harga dalam Rupiah, contoh: 450000000" aria-label="Harga" min="1" required>

                <h2>Deskripsi</h2>
                <textarea name="deskripsi" rows="7" placeholder="Ceritakan kondisi dan keunggulan properti" aria-label="Deskripsi" maxlength="5000" required>{{ old('deskripsi', $properti->deskripsi) }}</textarea>
            </div>

            <aside class="detail-panel">
                <h2>Spesifikasi</h2>
                <div class="specs">
                    <label>
                        <x-icon.ruler />
                        <span data-label-luas>{{ $properti->kategori?->nama === 'Tanah' ? 'Luas Tanah' : 'Luas Bangunan' }}</span>
                        <input type="number" name="luas" value="{{ old('luas', $luasTersimpan) }}" placeholder="m²" min="1">
                    </label>
                    @foreach ([
                        ['bed', 'kamar_tidur', 'Kamar Tidur', '0'],
                        ['bath', 'kamar_mandi', 'Kamar Mandi', '0'],
                        ['stairs', 'jumlah_lantai', 'Jumlah Lantai', '0'],
                        ['bolt', 'daya_listrik', 'Daya Listrik', 'VA'],
                    ] as [$ikon, $namaInput, $label, $contoh])
                        <label>
                            <x-dynamic-component :component="'icon.' . $ikon" />
                            <span>{{ $label }}</span>
                            <input type="number" name="{{ $namaInput }}" value="{{ old($namaInput, $properti->$namaInput) }}" placeholder="{{ $contoh }}" min="0">
                        </label>
                    @endforeach
                    <label>
                        <x-icon.certificate />
                        <span>Sertifikat</span>
                        <select name="sertifikat">
                            <option value="">-</option>
                            @foreach ($daftarSertifikat as $sertifikat)
                                <option @selected(old('sertifikat', $properti->sertifikat) === $sertifikat)>{{ $sertifikat }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>

                <div class="seller">
                    @if ($pengguna->foto)
                        <img class="avatar" src="{{ asset('storage/' . $pengguna->foto) }}" alt="">
                    @else
                        <b class="avatar">{{ Str::of($pengguna->nama)->afterLast(' ')->substr(0, 1)->upper() }}</b>
                    @endif
                    <span>{{ $pengguna->nama }}</span>
                </div>

                <div class="seller-actions">
                    <button class="btn">{{ $sedangEdit ? 'Simpan' : 'Publikasikan' }}</button>
                    @if ($sedangEdit)
                        <button class="btn btn-danger" form="form-hapus">Hapus</button>
                    @endif
                </div>
            </aside>
        </div>
    </form>

    @if ($sedangEdit)
        <form method="post" id="form-hapus" action="{{ route('propertiku.hapus', $properti) }}" data-konfirmasi="Hapus properti ini?">
            @csrf
            @method('DELETE')
        </form>
    @endif
</article>

<dialog class="modal photo-menu" id="modal-kelola-foto" aria-label="Kelola foto">
    <img alt="">
    <button type="button" class="btn" data-aksi-foto="ganti">Ganti</button>
    <button type="button" class="btn btn-danger" data-aksi-foto="hapus">Hapus</button>
    <button type="button" class="photo-cancel" data-tutup-modal>Batal</button>
</dialog>
@endsection
