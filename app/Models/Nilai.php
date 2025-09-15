<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nilai extends Model
{
    protected $fillable = ['siswa_id', 'mapel_id', 'nilai', 'nilai_harian', 'nilai_uts', 'nilai_uas', 'nilai_akhir', 'grade'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function calculateNilaiAkhir()
    {
        // Weighted average: Harian 40%, UTS 30%, UAS 30%
        $harian = $this->nilai_harian ?? 0;
        $uts = $this->nilai_uts ?? 0;
        $uas = $this->nilai_uas ?? 0;

        $nilaiAkhir = ($harian * 0.4) + ($uts * 0.3) + ($uas * 0.3);
        return round($nilaiAkhir, 2);
    }

    public function calculateGrade()
    {
        $nilaiAkhir = $this->calculateNilaiAkhir();

        if ($nilaiAkhir >= 90) {
            return 'A';
        } elseif ($nilaiAkhir >= 80) {
            return 'B';
        } elseif ($nilaiAkhir >= 70) {
            return 'C';
        } elseif ($nilaiAkhir >= 60) {
            return 'D';
        } else {
            return 'E';
        }
    }

    protected static function booted()
    {
        static::saving(function ($nilai) {
            $nilai->nilai_akhir = $nilai->calculateNilaiAkhir();
            $nilai->grade = $nilai->calculateGrade();
            $nilai->nilai = $nilai->nilai_akhir; // Set nilai to the calculated nilai_akhir
        });
    }
}
