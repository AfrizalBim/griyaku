<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function tampilkanFormLogin()
    {
        // Footer membutuhkan daftar kategori
        return view('auth.login', [
            'daftarKategori' => Kategori::ambilDenganJumlahProperti(),
        ]);
    }

    public function prosesLogin(Request $request): RedirectResponse
    {
        $dataLogin = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($dataLogin, $request->boolean('ingat_saya'))) {
            throw ValidationException::withMessages(['email' => 'Email atau password salah.']);
        }

        $request->session()->regenerate();

        // Kembali ke halaman yang dituju sebelum diminta login
        return redirect()->intended(route('home'));
    }

    public function prosesLogout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
