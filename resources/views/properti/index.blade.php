@extends('layouts.app')

@section('content')
@include('partials.hero', ['tujuanPencarian' => route('properti.index')])

@if ($daftarProperti)
    <section class="wrap">
        <div class="list">
            @forelse ($daftarProperti as $properti)
                @include('partials.property-card')
            @empty
                <p>Properti tidak ditemukan. <a href="{{ route('properti.index') }}">Tampilkan semua</a></p>
            @endforelse
        </div>
        @include('partials.pagination', ['daftarHalaman' => $daftarProperti])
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
