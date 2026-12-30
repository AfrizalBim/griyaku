<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalSurvei extends Model
{
    protected $table = 'jadwal_survei';
    protected $fillable = ['properti_id', 'waktu_survei', 'catatan'];

    protected function casts(): array
    {
        return ['waktu_survei' => 'datetime'];
    }

    public function properti()
    {
        return $this->belongsTo(Properti::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}