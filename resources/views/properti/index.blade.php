@extends('layouts.app')

@section('content')
<section class="hero">
    <div class="wrap">
        <h1>Daftar Properti</h1>
        @include('partials.search-form', ['tujuanPencarian' => route('properti.index')])
    </div>
</section>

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
@endsection
