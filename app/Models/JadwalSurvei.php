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

    // Jadwal yang masih berjalan: menunggu atau sudah disetujui
    public static function ambilJadwalAktif(int $idUser, int $idProperti): ?self
    {
        return static::where('user_id', $idUser)
            ->where('properti_id', $idProperti)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->latest()
            ->first();
    }
}
