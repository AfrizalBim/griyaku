@extends('layouts.app')

@section('content')
<section class="wrap favorite-page">
    <h1>Favorite</h1>

    @if ($daftarProperti->isEmpty())
        <p>Belum ada properti favorit. <a href="{{ route('properti.index') }}">Cari properti</a></p>
    @else
        <div class="list list-selengkapnya">
            @foreach ($daftarProperti as $properti)
                @include('partials.property-card')
            @endforeach
        </div>
        {{ $daftarProperti->onEachSide(1)->links('partials.pagination-angka') }}
    @endif
</section>
@endsection
