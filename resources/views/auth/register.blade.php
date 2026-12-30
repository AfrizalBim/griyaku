@extends('layouts.app')

@section('content')
<section class="wrap auth-page">
    <div class="auth-card register-card">
        <h1>Register</h1>

        <form method="post" action="{{ route('register.proses') }}" class="auth-form">
            @csrf
            <label for="nama">Nama</label>
            <input type="text" name="nama" id="nama" value="{{ old('nama') }}" placeholder="Masukkan Nama" maxlength="100" required autofocus autocomplete="name">
            @error('nama') <p class="form-error" role="alert">{{ $message }}</p> @enderror

            <div class="form-row">
                <div>
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Masukkan Email" maxlength="150" required autocomplete="email">
                    @error('email') <p class="form-error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="no_telp">No. Telp</label>
                    <input type="tel" name="no_telp" id="no_telp" value="{{ old('no_telp') }}" placeholder="081xxxxxxx" maxlength="20" required autocomplete="tel">
                    @error('no_telp') <p class="form-error" role="alert">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="form-row">
                <div>
                    <label for="password">Password</label>
                    <div class="password-field">
                        <input type="password" name="password" id="password" placeholder="Masukkan Password" minlength="8" pattern="(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}" title="Minimal 8 karakter, ada huruf besar, huruf kecil, dan angka" aria-describedby="syarat-password" required autocomplete="new-password">
                        <button type="button" class="password-toggle" data-lihat-password="password" aria-label="Tampilkan password" aria-pressed="false">
                            <x-icon.eye class="icon-show" />
                            <x-icon.eye-off class="icon-hide" />
                        </button>
                    </div>
                    <p class="form-hint" id="syarat-password">Minimal 8 karakter, ada huruf besar, huruf kecil, dan angka.</p>
                    @error('password') <p class="form-error" role="alert">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="password_confirmation">Ulangi Password</label>
                    <div class="password-field">
                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Masukkan Ulang Password" required autocomplete="new-password">
                        <button type="button" class="password-toggle" data-lihat-password="password_confirmation" aria-label="Tampilkan password" aria-pressed="false">
                            <x-icon.eye class="icon-show" />
                            <x-icon.eye-off class="icon-hide" />
                        </button>
                    </div>
                </div>
            </div>

            <div class="captcha-box">
                <img id="gambar-captcha" src="{{ route('captcha') }}" width="220" height="70" alt="Kode captcha">
                <button type="button" class="captcha-refresh" data-ganti-captcha="gambar-captcha" aria-label="Ganti kode captcha">
                    <x-icon.refresh />
                </button>
            </div>
            <input type="text" name="captcha" id="captcha" placeholder="Masukkan kode pada gambar" aria-label="Kode captcha" maxlength="5" required autocomplete="off" autocapitalize="characters">
            @error('captcha') <p class="form-error" role="alert">{{ $message }}</p> @enderror

            <button class="btn">Register</button>
        </form>

        <p class="auth-switch">Sudah Punya Akun? <a href="{{ route('login') }}">Login</a></p>
    </div>
</section>
@endsection
