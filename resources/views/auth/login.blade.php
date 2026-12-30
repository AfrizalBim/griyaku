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
            <input type="password" name="password" id="password" placeholder="Masukkan Password" required autocomplete="current-password">

            @error('email')
                <p class="form-error" role="alert">{{ $message }}</p>
            @enderror

            <button class="btn">Login</button>
        </form>

        <p class="auth-switch">Belum Punya Akun ? <a href="#">Register</a></p>
    </div>
</section>
@endsection
