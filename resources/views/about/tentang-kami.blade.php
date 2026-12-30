@extends('layouts.app')

@section('content')
@php
    $daftarKeunggulan = [
        ['ikon' => 'search', 'judul' => 'Pencarian Mudah', 'isi' => 'Cari berdasarkan kategori, lokasi, atau kata kunci.'],
        ['ikon' => 'ruler', 'judul' => 'Spesifikasi Jelas', 'isi' => 'Luas, kamar, daya listrik, dan sertifikat dalam satu halaman.'],
        ['ikon' => 'whatsapp', 'judul' => 'Hubungi Penjual', 'isi' => 'Tanya langsung ke penjual lewat WhatsApp.'],
        ['ikon' => 'heart', 'judul' => 'Simpan Favorit', 'isi' => 'Tandai properti yang Anda suka.'],
    ];
    $daftarKontak = [
        ['ikon' => 'map-pin', 'label' => 'Alamat', 'nilai' => 'Mrican, Kota Kediri, Jawa Timur', 'tautan' => null],
        ['ikon' => 'mail', 'label' => 'Email', 'nilai' => 'griyaku67@gmail.com', 'tautan' => 'mailto:griyaku@gmail.com'],
        ['ikon' => 'phone', 'label' => 'Telepon', 'nilai' => '0812-3153-7241', 'tautan' => 'tel:081231537241'],
    ];
    $daftarLangkah = [
        'Cari properti yang sesuai kebutuhan.',
        'Lihat foto dan spesifikasinya di halaman detail.',
        'Ajukan jadwal survei atau hubungi penjual.',
    ];
@endphp

<section class="hero">
    <div class="wrap">
        <h1>Tentang GriyaKu</h1>
        <p>Membantu Anda menemukan tempat yang layak disebut rumah.</p>
    </div>
</section>

{{-- Siapa Kami di kiri, Kenapa GriyaKu di kanan --}}
<section class="wrap block about-profil">
    <article class="about-card about-siapa">
        <h2>Siapa Kami</h2>
        <p>GriyaKu adalah website jual beli properti yang mempertemukan pembeli dan penjual. Rumah, apartemen, ruko, dan tanah dikumpulkan dalam satu tempat, sehingga Anda bisa mencari dan membandingkan tanpa berpindah-pindah.</p>
        <div class="about-tags">
            @foreach ($daftarKategori as $kategori)
                <a href="{{ route('properti.index', ['kategori' => $kategori->id]) }}">{{ $kategori->nama }}</a>
            @endforeach
        </div>
    </article>
    <div>
        <h2>Kenapa GriyaKu</h2>
        <div class="about-keunggulan">
            @foreach ($daftarKeunggulan as $keunggulan)
                <article class="about-card">
                    <span class="about-ikon"><x-dynamic-component :component="'icon.' . $keunggulan['ikon']" /></span>
                    <h3>{{ $keunggulan['judul'] }}</h3>
                    <p>{{ $keunggulan['isi'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Cara Kerja di kiri, kontak di kanan --}}
<section class="wrap block about-bawah">
    <div>
        <h2>Cara Kerja</h2>
        <ol class="about-steps">
            @foreach ($daftarLangkah as $langkah)
                <li class="about-card">
                    <b>0{{ $loop->iteration }}</b>
                    <p>{{ $langkah }}</p>
                </li>
            @endforeach
        </ol>
    </div>
    <div class="about-kontak">
        <div>
            <h2>Hubungi Kami</h2>
            <p>Ada pertanyaan seputar properti atau GriyaKu? Kami siap membantu.</p>
        </div>
        <ul>
            @foreach ($daftarKontak as $kontak)
                <li>
                    <span class="about-ikon"><x-dynamic-component :component="'icon.' . $kontak['ikon']" /></span>
                    <div>
                        <small>{{ $kontak['label'] }}</small>
                        @if ($kontak['tautan'])
                            <a href="{{ $kontak['tautan'] }}">{{ $kontak['nilai'] }}</a>
                        @else
                            <span>{{ $kontak['nilai'] }}</span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endsection
