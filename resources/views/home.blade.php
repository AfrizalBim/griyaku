@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="wrap">
        <h1>Temukan Rumah Idaman Kalian</h1>
        <p>Rumah, apartemen, ruko, dan tanah pilihan dalam satu tempat.</p>
        @include('partials.search-form', ['tujuanPencarian' => route('home') . '#properti'])
    </div>
</section>

<section class="wrap block" id="kategori">
    <h2>Kategori Properti</h2>
    <div class="cats">
        @foreach ($daftarKategori as $kategori)
            <a class="cat" href="{{ route('properti.index', ['kategori' => $kategori->id]) }}"
               style="background-image:url('{{ $kategori->gambar_url }}')">
                <strong>{{ $kategori->nama }}</strong>
                <span>{{ $kategori->jumlah_properti }} Properti <x-icon.arrow-right /></span>
            </a>
        @endforeach
    </div>
</section>

<section class="wrap block" id="properti">
    @if ($hasilPencarian)
        <h2>Hasil Pencarian</h2>
        <div class="list">
            @forelse ($hasilPencarian as $properti)
                @include('partials.property-card')
            @empty
                <p>Properti tidak ditemukan. <a href="{{ route('home') }}#properti">Tampilkan semua</a></p>
            @endforelse
        </div>
        @include('partials.pagination', ['daftarHalaman' => $hasilPencarian])
    @else
        <h2>Properti Terbaru</h2>
        @if ($daftarPropertiTerbaru->isEmpty())
            <p>Belum ada properti yang tayang.</p>
        @else
            <div class="carousel" tabindex="0" role="region" aria-label="Properti terbaru, geser ke samping">
                @foreach ($daftarPropertiTerbaru as $properti)
                    @include('partials.property-card')
                @endforeach
            </div>
            <a href="{{ route('properti.index') }}" class="btn see-all">Lihat Semua</a>
        @endif
    @endif
</section>
@endsection
