<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['nama', 'email', 'no_telp', 'password', 'foto'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    public function properti()
    {
        return $this->hasMany(Properti::class);
    }

    public function favorit()
    {
        return $this->belongsToMany(Properti::class, 'favorit', 'user_id', 'properti_id')
            ->withPivot('created_at');
    }

    public function jadwalSurvei()
    {
        return $this->hasMany(JadwalSurvei::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function ambilIdPropertiFavorit(): array
    {
        return $this->favorit()->pluck('properti.id')->all();
    }
}
