<?php

namespace App\Http\Controllers;

use GdImage;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CaptchaController extends Controller
{
    public const KUNCI_SESI = 'kode_captcha';

    // Tanpa karakter yang mirip (0/O, 1/I/L)
    private const KARAKTER = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    private const PANJANG_KODE = 5;

    private const LEBAR = 220;

    private const TINGGI = 70;

    public function tampilkanGambar(Request $request): Response
    {
        $kodeCaptcha = '';
        for ($urutan = 0; $urutan < self::PANJANG_KODE; $urutan++) {
            $kodeCaptcha .= self::KARAKTER[random_int(0, strlen(self::KARAKTER) - 1)];
        }
        $request->session()->put(self::KUNCI_SESI, $kodeCaptcha);

        ob_start();
        imagepng($this->buatGambar($kodeCaptcha));

        return response(ob_get_clean(), 200, [
            'Content-Type' => 'image/png',
            'Cache-Control' => 'no-store',
        ]);
    }

    private function buatGambar(string $kodeCaptcha): GdImage
    {
        $gambar = imagecreatetruecolor(self::LEBAR, self::TINGGI);
        $warnaLatar = imagecolorallocate($gambar, 232, 237, 238);
        imagefill($gambar, 0, 0, $warnaLatar);

        foreach (str_split($kodeCaptcha) as $urutan => $huruf) {
            // Huruf bawaan GD kecil, jadi dibuat dulu lalu diperbesar dan dimiringkan
            $hurufKecil = imagecreatetruecolor(11, 17);
            imagefill($hurufKecil, 0, 0, $warnaLatar);
            imagestring($hurufKecil, 5, 1, 1, $huruf, imagecolorallocate($hurufKecil, 15, 30, 34));

            $hurufBesar = imagescale($hurufKecil, 33, 51, IMG_NEAREST_NEIGHBOUR);
            $hurufMiring = imagerotate($hurufBesar, random_int(-20, 20), $warnaLatar);

            imagecopy(
                $gambar, $hurufMiring,
                12 + $urutan * 40, random_int(0, 8),
                0, 0,
                imagesx($hurufMiring), imagesy($hurufMiring)
            );
        }

        // Garis dan titik pengganggu
        $warnaGangguan = imagecolorallocate($gambar, 11, 111, 60);
        for ($garis = 0; $garis < 5; $garis++) {
            imageline($gambar, 0, random_int(0, self::TINGGI), self::LEBAR, random_int(0, self::TINGGI), $warnaGangguan);
        }
        for ($titik = 0; $titik < 250; $titik++) {
            imagesetpixel($gambar, random_int(0, self::LEBAR - 1), random_int(0, self::TINGGI - 1), $warnaGangguan);
        }

        return $gambar;
    }
}
