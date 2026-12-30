<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class PropertiFoto extends Model
{
    protected $table = 'properti_foto';
    public $timestamps = false;
    protected $fillable = ['path', 'urutan'];

    public function properti()
    {
        return $this->belongsTo(Properti::class);
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn () => asset('storage/' . $this->path));
    }
}
