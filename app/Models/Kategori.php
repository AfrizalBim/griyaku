<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kategori extends Model
{
    protected $table = 'kategori';
    public $timestamps = false;
    protected $fillable = ['nama', 'gambar'];

    public function properti()
    {
        return $this->hasMany(Properti::class);
    }

    protected function gambarUrl(): Attribute
    {
        return Attribute::get(fn () => $this->gambar
            ? asset('storage/' . $this->gambar)
            : asset('images/' . Str::slug($this->nama) . '.jpg'));
    }

    public static function ambilDenganJumlahProperti()
    {
        return static::withCount([
            'properti as jumlah_properti' => fn ($query) => $query->tampil(),
        ])->orderBy('id')->get();
    }

    // nama kategori => [judul hero, slogan hero]
    private const TEKS_HERO = [
        'Rumah' => ['Temukan Rumah Impian Keluarga', 'Hunian nyaman untuk tumbuh bersama orang tersayang.'],
        'Apartemen' => ['Apartemen Praktis di Pusat Kota', 'Tinggal dekat dengan tempat kerja, kampus, dan hiburan.'],
        'Ruko' => ['Ruko Strategis untuk Usaha Anda', 'Mulai dan kembangkan bisnis di lokasi yang tepat.'],
        'Tanah' => ['Tanah Siap Bangun Pilihan', 'Wujudkan rencana bangunan atau investasi jangka panjang.'],
    ];

    public function ambilTeksHero(): array
    {
        return self::TEKS_HERO[$this->nama]
            ?? ["Temukan {$this->nama} Pilihan", 'Jelajahi pilihan properti terbaru kami.'];
    }

    public function ambilPropertiTerbaru(int $jumlah)
    {
        return $this->properti()
            ->tampil()
            ->with(Properti::RELASI_KARTU)
            ->latest()
            ->latest('id')
            ->take($jumlah)
            ->get();
    }
}
