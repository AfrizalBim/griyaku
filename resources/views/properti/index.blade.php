@extends('layouts.app')

@section('content')
@php
    [$judulHero, $sloganHero] = $kategoriTerpilih?->ambilTeksHero() ?? ($daftarProperti
        ? ['Hasil Pencarian Properti', 'Properti yang sesuai dengan pencarian Anda.']
        : ['Jelajahi Semua Properti', 'Pilih kategori yang sesuai dengan kebutuhan Anda.']);
@endphp

@include('partials.hero', [
    'judulHero' => $judulHero,
    'sloganHero' => $sloganHero,
    'tujuanPencarian' => route('properti.index'),
    'gambarHero' => $kategoriTerpilih?->gambar_url,
    'urlKembali' => $daftarProperti ? route('properti.index') : null,
])

@if ($daftarProperti)
    <section class="wrap category-row">
        <div class="section-head">
            <h2>{{ $kategoriTerpilih?->nama ?? 'Hasil Pencarian' }}</h2>
            <form action="{{ route('properti.index') }}" method="get" class="sort">
                @foreach (request()->only('kategori', 'kota', 'kata_kunci') as $namaFilter => $nilaiFilter)
                    <input type="hidden" name="{{ $namaFilter }}" value="{{ $nilaiFilter }}">
                @endforeach
                <label for="urutkan">Urutkan :</label>
                <select name="urutkan" id="urutkan" data-kirim-otomatis>
                    @foreach (\App\Models\Properti::PILIHAN_URUTAN as $kunci => [$label])
                        <option value="{{ $kunci }}" @selected($urutanAktif === $kunci)>{{ $label }}</option>
                    @endforeach
                </select>
                <noscript><button>Terapkan</button></noscript>
            </form>
        </div>
        <div class="list list-selengkapnya">
            @forelse ($daftarProperti as $properti)
                @include('partials.property-card')
            @empty
                <p>Properti tidak ditemukan. <a href="{{ route('properti.index') }}">Tampilkan semua</a></p>
            @endforelse
        </div>
        {{ $daftarProperti->onEachSide(1)->links('partials.pagination-angka') }}
    </section>
@else
    @forelse ($daftarBarisKategori as $baris)
        <section class="wrap category-row">
            <div class="section-head">
                <h2>{{ $baris['kategori']->nama }}</h2>
                <a href="{{ route('properti.index', ['kategori' => $baris['kategori']->id]) }}">
                    Selengkapnya <x-icon.arrow-right />
                </a>
            </div>
            <div class="carousel" tabindex="0" role="region" aria-label="{{ $baris['kategori']->nama }}, geser ke samping">
                @foreach ($baris['daftarProperti'] as $properti)
                    @include('partials.property-card')
                @endforeach
            </div>
        </section>
    @empty
        <p class="wrap category-row">Belum ada properti yang tayang.</p>
    @endforelse
@endif
@endsection
