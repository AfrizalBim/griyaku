<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    protected $table = 'kecamatan';
    public $timestamps = false;
    protected $fillable = ['kota_id', 'nama'];

    public function kota()
    {
        return $this->belongsTo(Kota::class);
    }

    public function properti()
    {
        return $this->hasMany(Properti::class);
    }
}