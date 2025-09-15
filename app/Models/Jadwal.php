<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $fillable = ['kelas_id', 'mapel_id', 'hari', 'jam_mulai', 'jam_selesai'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function guru()
    {
        return $this->hasOneThrough(Guru::class, Mapel::class, 'id', 'id', 'mapel_id', 'guru_id');
    }
}
