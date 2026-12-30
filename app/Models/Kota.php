<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kota extends Model
{
    protected $table = 'kota';
    public $timestamps = false;
    protected $fillable = ['provinsi_id', 'nama'];

    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class);
    }

    public function kecamatan()
    {
        return $this->hasMany(Kecamatan::class);
    }

    public static function ambilYangMemilikiProperti()
    {
        return static::whereHas('kecamatan.properti', fn ($query) => $query->tampil())
            ->orderBy('nama')
            ->get();
    }
}
