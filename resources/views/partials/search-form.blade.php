<form action="{{ $tujuanPencarian }}" method="get" class="search">
    @if (($urutanAktif ?? 'terbaru') !== 'terbaru')
        <input type="hidden" name="urutkan" value="{{ $urutanAktif }}">
    @endif
    <select name="kategori" aria-label="Kategori">
        <option value="">Semua kategori</option>
        @foreach ($daftarKategori as $kategori)
            <option value="{{ $kategori->id }}" @selected(request('kategori') == $kategori->id)>{{ $kategori->nama }}</option>
        @endforeach
    </select>
    <select name="kota" aria-label="Lokasi">
        <option value="">Semua lokasi</option>
        @foreach ($daftarKota as $kota)
            <option value="{{ $kota->id }}" @selected(request('kota') == $kota->id)>{{ $kota->nama }}</option>
        @endforeach
    </select>
    <input type="search" name="kata_kunci" value="{{ request('kata_kunci') }}" maxlength="100" placeholder="Kata kunci" aria-label="Kata kunci">
    <button class="btn"><x-icon.search /> Cari</button>
</form>
