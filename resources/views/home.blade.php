@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="wrap">
        <h1>Temukan Rumah Idaman Kalian</h1>
        <p>Rumah, apartemen, ruko, dan tanah pilihan dalam satu tempat.</p>
        <form action="{{ route('home') }}#properti" method="get" class="search">
            <select name="kategori" aria-label="Kategori">
                <option value="">Semua kategori</option>
                @foreach ($categories as $c)
                    <option @selected(request('kategori') === $c['name'])>{{ $c['name'] }}</option>
                @endforeach
            </select>
            <select name="lokasi" aria-label="Lokasi">
                <option value="">Semua lokasi</option>
                @foreach ($cities as $city)
                    <option @selected(request('lokasi') === $city)>{{ $city }}</option>
                @endforeach
            </select>
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Kata kunci" aria-label="Kata kunci">
            <button class="btn">Cari</button>
        </form>
    </div>
</section>

<section class="wrap block" id="kategori">
    <h2>Kategori Properti</h2>
    <div class="cats">
        @foreach ($categories as $c)
            <a class="cat {{ $c['image'] }}" href="{{ route('home', ['kategori' => $c['name']]) }}#properti"
               style="background-image:url('{{ asset('images/'.$c['image'].'.svg') }}')">
                <strong>{{ $c['name'] }}</strong>
                <span>{{ $c['total'] }} Properti &rarr;</span>
            </a>
        @endforeach
    </div>
</section>

<section class="wrap block" id="properti">
    <h2>Properti Terbaru</h2>
    <div class="list">
        @forelse ($properties as $property)
            @include('partials.property-card')
        @empty
            <p>Properti tidak ditemukan. <a href="{{ route('home') }}#properti">Tampilkan semua</a></p>
        @endforelse
    </div>
</section>
@endsection
