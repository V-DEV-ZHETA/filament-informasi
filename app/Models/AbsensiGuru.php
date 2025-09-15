<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsensiGuru extends Model
{
    protected $fillable = ['guru_id', 'tanggal', 'jam_masuk', 'jam_keluar', 'status', 'keterangan'];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}
