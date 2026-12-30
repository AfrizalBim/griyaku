@extends('layouts.app')

@section('content')
<section class="wrap auth-page">
    <div class="auth-card">
        <h1>Login</h1>

        <form method="post" action="{{ route('login.proses') }}" class="auth-form">
            @csrf
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Masukkan Email" required autofocus autocomplete="email">

            <label for="password">Password</label>
            <div class="password-field">
                <input type="password" name="password" id="password" placeholder="Masukkan Password" required autocomplete="current-password">
                <button type="button" class="password-toggle" data-lihat-password="password" aria-label="Tampilkan password" aria-pressed="false">
                    <x-icon.eye class="icon-show" />
                    <x-icon.eye-off class="icon-hide" />
                </button>
            </div>

            @error('email')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            <label class="remember">
                <input type="checkbox" name="ingat_saya" value="1" @checked(old('ingat_saya'))>
                Ingat saya
            </label>

            <button class="btn">Login</button>
        </form>

        <p class="auth-switch">Belum Punya Akun ? <a href="{{ route('register') }}">Register</a></p>
    </div>
</section>
@endsection
