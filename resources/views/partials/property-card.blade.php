<article class="card">
    <div class="photos">
        <img class="main" src="{{ asset('images/'.$property['photos'][0].'.svg') }}" alt="{{ $property['title'] }}">
        <div class="thumbs">
            @foreach (array_slice($property['photos'], 1) as $photo)
                <img src="{{ asset('images/'.$photo.'.svg') }}" alt="">
            @endforeach
        </div>
    </div>
    <div class="body">
        <div class="meta"><span>Luas: {{ $property['area'] }} m²</span><span>3 jam yang lalu</span></div>
        <h3>{{ $property['title'] }}</h3>
        <p>Jawa Timur &rsaquo; {{ $property['city'] }} &rsaquo; {{ $property['district'] }}</p>
        <div class="price">{{ $property['price'] }}</div>
        <div class="agent"><b>{{ substr($property['agent'], -4, 1) }}</b>{{ $property['agent'] }}</div>
        <div class="actions">
            <button class="fav" aria-label="Simpan ke favorit" aria-pressed="false"
                onclick="this.setAttribute('aria-pressed', this.getAttribute('aria-pressed') !== 'true')">&#9829;</button>
            <a href="#" class="btn">Detail</a>
        </div>
    </div>
</article>
