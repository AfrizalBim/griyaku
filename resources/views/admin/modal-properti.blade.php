@php
    $lokasi = $properti->kecamatan;
    $daftarUrlFoto = $properti->foto->isEmpty()
        ? [$properti->kategori->gambar_url]
        : $properti->foto->map->url->all();
@endphp

<dialog class="modal admin-modal" id="modal-properti-{{ $properti->id }}" aria-labelledby="judul-properti-{{ $properti->id }}">
    <div class="modal-head">
        <h2 id="judul-properti-{{ $properti->id }}">{{ $properti->judul }}</h2>
        <button type="button" class="modal-close" data-tutup-modal aria-label="Tutup">&times;</button>
    </div>

    <div class="admin-photos" data-daftar-foto="{{ json_encode($daftarUrlFoto) }}" data-judul-foto="{{ $properti->judul }}">
        @foreach ($daftarUrlFoto as $urlFoto)
            <button type="button" class="photo-button" data-indeks-foto="{{ $loop->index }}" aria-label="Perbesar foto {{ $loop->iteration }}">
                <img src="{{ $urlFoto }}" alt="" loading="lazy">
            </button>
        @endforeach
    </div>

    <p class="detail-price">{{ $properti->harga_singkat }}</p>
    <p>{{ $properti->alamat }}, {{ $lokasi->nama }}, {{ $lokasi->kota->nama }}, {{ $lokasi->kota->provinsi->nama }}</p>
    <p>Penjual: {{ $properti->user->nama }} ({{ $properti->user->no_telp }})</p>

    <dl class="admin-specs">
        <dt>Kategori</dt>
        <dd>{{ $properti->kategori->nama }}</dd>
        @foreach ($properti->ambilSpesifikasi() as $spesifikasi)
            <dt>{{ $spesifikasi['label'] }}</dt>
            <dd>{{ $spesifikasi['nilai'] }}</dd>
        @endforeach
    </dl>

    <p class="description">{{ $properti->deskripsi }}</p>

    <div class="admin-actions">
        @foreach (['aktif' => ['Setujui', ''], 'ditolak' => ['Tolak', 'btn-danger']] as $status => [$label, $kelas])
            @if ($properti->status_verifikasi !== $status)
                <form method="post" action="{{ route('admin.properti.verifikasi', $properti) }}" data-konfirmasi="{{ $label }} properti ini?">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $status }}">
                    <button class="btn admin-button {{ $kelas }}">{{ $label }}</button>
                </form>
            @endif
        @endforeach
        <form method="post" action="{{ route('admin.properti.hapus', $properti) }}" data-konfirmasi="Hapus properti ini?">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger admin-button">Hapus</button>
        </form>
    </div>
</dialog>
