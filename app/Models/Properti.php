<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Properti extends Model
{
    use SoftDeletes;

    protected $table = 'properti';

    // Relasi yang dibutuhkan kartu properti
    public const RELASI_KARTU = ['kategori', 'kecamatan.kota.provinsi', 'foto', 'user'];

    protected $fillable = [
        'kategori_id', 'kecamatan_id', 'judul', 'deskripsi', 'alamat', 'harga',
        'luas_tanah', 'luas_bangunan', 'kamar_tidur', 'kamar_mandi',
        'jumlah_lantai', 'daya_listrik', 'garasi', 'sertifikat', 'status_jual',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class);
    }

    public function foto()
    {
        return $this->hasMany(PropertiFoto::class)->orderBy('urutan');
    }

    public function fotoUtama()
    {
        return $this->hasOne(PropertiFoto::class)->where('urutan', 1);
    }

    public function difavoritkanOleh()
    {
        return $this->belongsToMany(User::class, 'favorit', 'properti_id', 'user_id');
    }

    public function jadwalSurvei()
    {
        return $this->hasMany(JadwalSurvei::class);
    }

    // Iklan yang boleh dilihat pengunjung
    public function scopeTampil($query)
    {
        return $query->where('status_verifikasi', 'aktif')
            ->where('status_jual', 'tersedia');
    }

    public const ATURAN_PENCARIAN = [
        'kategori' => ['nullable', 'integer'],
        'kota' => ['nullable', 'integer'],
        'kata_kunci' => ['nullable', 'string', 'max:100'],
    ];

    public static function ambilHasilPencarian(array $filterPencarian, int $jumlahPerHalaman)
    {
        return static::tampil()
            ->sesuaiPencarian($filterPencarian)
            ->with(self::RELASI_KARTU)
            ->latest()
            ->latest('id')
            ->paginate($jumlahPerHalaman)
            ->withQueryString();
    }

    // Filter dari form pencarian beranda
    public function scopeSesuaiPencarian($query, array $filterPencarian)
    {
        return $query
            ->when($filterPencarian['kategori'] ?? null, fn ($query, $idKategori) => $query->where('kategori_id', $idKategori))
            ->when($filterPencarian['kota'] ?? null, fn ($query, $idKota) => $query->whereRelation('kecamatan', 'kota_id', $idKota))
            ->when($filterPencarian['kata_kunci'] ?? null, fn ($query, $kataKunci) => $query->where(
                fn ($query) => $query
                    ->where('judul', 'like', "%{$kataKunci}%")
                    ->orWhere('deskripsi', 'like', "%{$kataKunci}%")
                    ->orWhere('alamat', 'like', "%{$kataKunci}%")
            ));
    }

    // Contoh hasil: "Rp 450 Juta", "Rp 1,25 Miliar"
    protected function hargaSingkat(): Attribute
    {
        return Attribute::get(function () {
            [$pembagi, $satuan] = match (true) {
                $this->harga >= 1_000_000_000 => [1_000_000_000, ' Miliar'],
                $this->harga >= 1_000_000 => [1_000_000, ' Juta'],
                default => [1, ''],
            };

            $angka = number_format($this->harga / $pembagi, 2, ',', '.');

            return 'Rp. ' . preg_replace('/,?0+$/', '', $angka) . $satuan;
        });
    }
}
