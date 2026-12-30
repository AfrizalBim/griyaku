<section class="hero"
    @isset($gambarHero) style="background-image: linear-gradient(#0f1e22b3, #0f1e22b3), url('{{ $gambarHero }}')" @endisset>
    @isset($urlKembali)
        <a href="{{ $urlKembali }}" class="back" aria-label="Kembali"><x-icon.arrow-left /></a>
    @endisset
    <div class="wrap">
        <h1>{{ $judulHero ?? 'Temukan Rumah Idaman Kalian' }}</h1>
        <p>{{ $sloganHero ?? 'Rumah, apartemen, ruko, dan tanah pilihan dalam satu tempat.' }}</p>
        @include('partials.search-form')
    </div>
</section>
