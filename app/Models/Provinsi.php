<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Provinsi extends Model
{
    protected $table = 'provinsi';
    public $timestamps = false;
    protected $fillable = ['nama'];

    public function kota()
    {
        return $this->hasMany(Kota::class);
    }
}