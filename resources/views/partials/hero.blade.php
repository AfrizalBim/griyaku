<section class="hero"
    @isset($gambarHero) style="background-image: linear-gradient(#0f1e22b3, #0f1e22b3), url('{{ $gambarHero }}')" @endisset>
    <div class="wrap">
        <h1>Temukan Rumah Idaman Kalian</h1>
        <p>Rumah, apartemen, ruko, dan tanah pilihan dalam satu tempat.</p>
        <div class="search-row">
            @isset($urlKembali)
                <a href="{{ $urlKembali }}" class="back" aria-label="Kembali"><x-icon.arrow-left /></a>
            @endisset
            @include('partials.search-form')
        </div>
    </div>
</section>
