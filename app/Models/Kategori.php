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
            : asset('images/' . Str::slug($this->nama) . '.svg'));
    }

    public static function ambilDenganJumlahProperti()
    {
        return static::withCount([
            'properti as jumlah_properti' => fn ($query) => $query->tampil(),
        ])->orderBy('id')->get();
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
