<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    protected $fillable = ['nama_mapel', 'guru_id', 'kkm'];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function nilais()
    {
        return $this->hasMany(Nilai::class);
    }

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }
}
