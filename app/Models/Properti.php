<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Properti extends Model
{
    use SoftDeletes;

    protected $table = 'properti';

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
}