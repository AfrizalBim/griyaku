<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Kecamatan;
use App\Models\Properti;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/**
 * Data uji tampilan kartu. Jalankan setelah seeder utama:
 * php artisan db:seed --class=FotoContohSeeder
 */
class FotoContohSeeder extends Seeder
{
    // Variasi jumlah foto untuk menguji grid dan overlay "+n"
    private const VARIASI_JUMLAH_FOTO = [6, 4, 3, 2, 1, 9];

    private const WARNA_FOTO = ['#0b6f3c', '#2f6690', '#a1662f', '#6b4e8c', '#8c3b4a', '#3f6f6a', '#5c6b2f', '#444f5a', '#7a5c3e'];

    public function run(): void
    {
        $this->buatPropertiJudulPanjang();

        $daftarPropertiContoh = Properti::where('judul', 'like', 'Contoh %')
            ->orWhere('judul', 'like', 'Uji Tampilan%')
            ->latest()
            ->latest('id')
            ->get();

        foreach ($daftarPropertiContoh as $urutanProperti => $properti) {
            // Properti yang sudah punya foto tidak diubah
            if ($properti->foto()->exists()) {
                continue;
            }

            $jumlahFoto = self::VARIASI_JUMLAH_FOTO[$urutanProperti % count(self::VARIASI_JUMLAH_FOTO)];

            for ($nomorFoto = 1; $nomorFoto <= $jumlahFoto; $nomorFoto++) {
                $properti->foto()->create([
                    'path' => $this->simpanGambarContoh($nomorFoto),
                    'urutan' => $nomorFoto,
                ]);
            }
        }
    }

    private function buatPropertiJudulPanjang(): void
    {
        $properti = User::where('email', 'dodi@griyaku.test')->firstOrFail()->properti()->firstOrNew([
            'judul' => 'Uji Tampilan Rumah Minimalis Dua Lantai Dekat Kampus dan Pusat Perbelanjaan Siap Huni',
        ]);

        $properti->fill([
            'kategori_id' => Kategori::orderBy('id')->value('id'),
            'kecamatan_id' => Kecamatan::orderBy('id')->value('id'),
            'deskripsi' => 'Data contoh untuk menguji judul panjang.',
            'alamat' => 'Jalan Contoh No. 99',
            'harga' => 1_250_000_000,
            'luas_tanah' => 120,
        ]);
        $properti->status_verifikasi = 'aktif';
        $properti->save();
    }

    private function simpanGambarContoh(int $nomorFoto): string
    {
        $path = "properti/contoh/foto-{$nomorFoto}.svg";
        $warna = self::WARNA_FOTO[$nomorFoto - 1];

        Storage::disk('public')->put($path, <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="500" viewBox="0 0 800 500">
    <rect width="800" height="500" fill="{$warna}"/>
    <text x="400" y="310" font-family="sans-serif" font-size="180" fill="#fff" text-anchor="middle">{$nomorFoto}</text>
</svg>
SVG);

        return $path;
    }
}
