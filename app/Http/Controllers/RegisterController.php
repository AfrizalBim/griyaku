<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\User;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function tampilkanFormRegister()
    {
        // Footer membutuhkan daftar kategori
        return view('auth.register', [
            'daftarKategori' => Kategori::ambilDenganJumlahProperti(),
        ]);
    }

    public function prosesRegister(Request $request): RedirectResponse
    {
        $dataRegister = $request->validate(
            [
                'nama' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:150', 'unique:users,email'],
                // Nomor Indonesia: diawali 08, 628, atau +628
                'no_telp' => ['required', 'string', 'regex:/^(\+?62|0)8\d{7,12}$/'],
                'password' => ['required', 'string', 'confirmed', Password::min(8)->mixedCase()->numbers()],
                'captcha' => ['required', 'string', $this->aturanCaptcha($request)],
            ],
            [
                'nama.required' => 'Nama wajib diisi.',
                'nama.max' => 'Nama maksimal 100 karakter.',
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'email.max' => 'Email maksimal 150 karakter.',
                'email.unique' => 'Email sudah terdaftar.',
                'no_telp.required' => 'No. Telp wajib diisi.',
                'no_telp.regex' => 'Gunakan nomor yang diawali 08, contoh 081234567890.',
                'password.required' => 'Password wajib diisi.',
                'password.confirmed' => 'Ulangi password tidak sama.',
                'password.min' => 'Password minimal 8 karakter.',
                'password.mixed' => 'Password harus memiliki huruf besar dan huruf kecil.',
                'password.numbers' => 'Password harus memiliki angka.',
                'captcha.required' => 'Masukkan kode captcha.',
            ]
        );

        // Role tidak diambil dari form, otomatis "user" dari database
        $pengguna = User::create($request->only('nama', 'email', 'no_telp') + ['password' => $dataRegister['password']]);

        Auth::login($pengguna);
        $request->session()->regenerate();

        // Kembali ke halaman yang dituju sebelum diminta login
        return redirect()->intended(route('home'));
    }

    private function aturanCaptcha(Request $request): Closure
    {
        return function (string $atribut, mixed $jawaban, Closure $gagal) use ($request) {
            // Kode hanya berlaku sekali, benar ataupun salah
            $kodeCaptcha = $request->session()->pull(CaptchaController::KUNCI_SESI);

            if (! $kodeCaptcha || ! hash_equals($kodeCaptcha, strtoupper(trim($jawaban)))) {
                $gagal('Kode captcha salah, coba lagi.');
            }
        };
    }
}
