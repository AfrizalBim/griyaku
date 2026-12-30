@php($pengguna = auth()->user())

@unless ($pengguna->isAdmin())
    <a href="{{ route('propertiku.tambah') }}" class="nav-sell"><x-icon.plus /> Jual Properti</a>
    <a href="{{ route('favorit.index') }}" @class(['nav-favorite', 'active' => request()->routeIs('favorit.*')]) aria-label="Properti favorit"><x-icon.heart /></a>
@endunless

<details class="account" data-tutup-saat-klik-luar>
    <summary>
        @if ($pengguna->foto)
            <img class="account-avatar" src="{{ asset('storage/' . $pengguna->foto) }}" alt="">
        @else
            <b class="account-avatar">{{ Str::of($pengguna->nama)->afterLast(' ')->substr(0, 1)->upper() }}</b>
        @endif
        {{ $pengguna->isAdmin() ? 'Admin' : 'Akun' }}
    </summary>
    <div class="account-menu">
        @if ($pengguna->isAdmin())
            <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
        @else
            <a href="{{ route('profil.index') }}">Profil</a>
            <a href="{{ route('propertiku.index') }}">Propertiku</a>
            <a href="{{ route('surveiku.index') }}">SurveiKu</a>
        @endif
        <form method="post" action="{{ route('logout') }}">
            @csrf
            <button>Logout</button>
        </form>
    </div>
</details>
