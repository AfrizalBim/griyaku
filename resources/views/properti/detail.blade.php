@extends('layouts.app')

@section('content')
@php
    $lokasi = $properti->kecamatan;
    $fotoUtama = $properti->foto->first();
    $daftarFotoSamping = $properti->foto->slice(1, 3)->values();
    $jumlahFotoTersembunyi = max($properti->foto->count() - 4, 0);
    // Semua foto untuk pop up, termasuk yang tersembunyi di balik "+n"
    $daftarUrlFoto = $properti->foto->isEmpty()
        ? [$properti->kategori->gambar_url]
        : $properti->foto->map->url->all();
    $urlKembali = url()->previous() === url()->current() ? route('properti.index') : url()->previous();
@endphp

<article class="wrap detail">
    <a href="{{ $urlKembali }}" class="back back-detail" aria-label="Kembali"><x-icon.arrow-left /></a>

    <div @class(['gallery', 'gallery-single' => $daftarFotoSamping->isEmpty()])
         data-daftar-foto="{{ json_encode($daftarUrlFoto) }}" data-judul-foto="{{ $properti->judul }}">
        <button type="button" class="photo-button gallery-main" data-indeks-foto="0" aria-label="Perbesar foto utama">
            <img src="{{ $fotoUtama?->url ?? $properti->kategori->gambar_url }}" alt="{{ $properti->judul }}">
        </button>
        @if ($daftarFotoSamping->isNotEmpty())
            <div class="gallery-side">
                @foreach ($daftarFotoSamping as $foto)
                    <div class="thumb">
                        <button type="button" class="photo-button" data-indeks-foto="{{ $loop->iteration }}" aria-label="Perbesar foto {{ $loop->iteration + 1 }}">
                            <img src="{{ $foto->url }}" alt="Foto {{ $loop->iteration + 1 }}">
                            @if ($loop->last && $jumlahFotoTersembunyi > 0)
                                <span class="thumb-more">+{{ $jumlahFotoTersembunyi }}</span>
                            @endif
                        </button>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="detail-content">
        <div class="detail-info">
            <h1>{{ $properti->judul }}</h1>
            <p class="address">
                <x-icon.map-pin />
                {{ $properti->alamat }}, {{ $lokasi->nama }}, {{ $lokasi->kota->nama }}, {{ $lokasi->kota->provinsi->nama }}
            </p>
            <h2>Harga</h2>
            <p class="detail-price">{{ $properti->harga_singkat }}</p>
            <h2>Deskripsi</h2>
            <p class="description">{{ $properti->deskripsi }}</p>
        </div>

        <aside class="detail-panel">
            <h2>Spesifikasi</h2>
            <dl class="specs">
                @foreach ($properti->ambilSpesifikasi() as $spesifikasi)
                    <div>
                        <x-dynamic-component :component="'icon.' . $spesifikasi['ikon']" />
                        <dt>{{ $spesifikasi['label'] }}</dt>
                        <dd>{{ $spesifikasi['nilai'] }}</dd>
                    </div>
                @endforeach
            </dl>

            <div class="seller">
                @if ($properti->user->foto)
                    <img class="avatar" src="{{ asset('storage/' . $properti->user->foto) }}" alt="">
                @else
                    <b class="avatar">{{ Str::of($properti->user->nama)->afterLast(' ')->substr(0, 1)->upper() }}</b>
                @endif
                <span>{{ $properti->user->nama }}</span>
            </div>

            <div class="seller-actions">
                @auth
                    <button type="button" class="btn" data-buka-modal="modal-wa"><x-icon.whatsapp /> Tanya Detail</button>
                @else
                    <a href="{{ route('properti.tanya', $properti) }}" class="btn"><x-icon.whatsapp /> Tanya Detail</a>
                @endauth
                @if ($jadwalSurveiAktif)
                    <button type="button" class="btn" disabled>
                        {{ $jadwalSurveiAktif->status === 'menunggu' ? 'Menunggu Persetujuan' : 'Survei Disetujui' }}
                    </button>
                    <p class="survey-time">{{ $jadwalSurveiAktif->waktu_survei->locale('id')->translatedFormat('l, d F Y - H.i') }}</p>
                @elseif (auth()->guest())
                    <a href="{{ route('properti.survei.form', $properti) }}" class="btn">Jadwalkan Survei</a>
                @elseif (auth()->id() !== $properti->user_id)
                    <button type="button" class="btn" data-buka-modal="modal-survei">Jadwalkan Survei</button>
                @endif
            </div>
        </aside>
    </div>
</article>

@auth
    @include('partials.modal-wa')
@endauth

@if (auth()->check() && ! $jadwalSurveiAktif && auth()->id() !== $properti->user_id)
    @include('partials.modal-survei')
@endif
@endsection
