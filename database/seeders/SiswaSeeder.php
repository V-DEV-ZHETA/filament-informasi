<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Guru;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class SiswaSeeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create('id_ID');

        // Create a dummy guru if not exists
        $guru = Guru::firstOrCreate([
            'nama' => 'Guru Dummy',
        ], [
            'nama' => 'Guru Dummy',
            'nip' => '1234567890',
            'email' => 'guru@dummy.com',
            'no_telpon' => '081234567890',
            'alamat' => 'Alamat Dummy',
        ]);

        $kelasList = [
            'X PPLG' => 10,
            'X DKV' => 10,
            'X MPLB' => 10,
            'X TJKT' => 10,
            'XI PPLG' => 10,
            'XI MPLB' => 10,
            'XI DKV' => 10,
            'XI TJKT' => 10,
            'XII TJKT' => 10,
            'XII MPLB' => 10,
            'XII DKV' => 10,
        ];

        foreach ($kelasList as $kelasName => $jumlahSiswa) {
            $kelas = Kelas::firstOrCreate(['nama_kelas' => $kelasName]);

            for ($i = 1; $i <= $jumlahSiswa; $i++) {
                $tahunLahir = $faker->numberBetween(2007, 2010);
                $nama = $faker->name;
                $nisn = $faker->unique()->numerify('##########');
                $jenisKelamin = $faker->randomElement(['L', 'P']);
                $tempatLahir = $faker->city;
                $tanggalLahir = $faker->date('Y-m-d', $tahunLahir . '-12-31');
                $agama = $faker->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu']);
                $noTelpon = $faker->phoneNumber;
                $email = '23_' . Str::slug(strtolower($nama)) . '@student.smkti.net';
                $alamat = $faker->address;

                Siswa::create([
                    'nama' => $nama,
                    'nisn' => $nisn,
                    'jenis_kelamin' => $jenisKelamin,
                    'tempat_lahir' => $tempatLahir,
                    'tanggal_lahir' => $tanggalLahir,
                    'agama' => $agama,
                    'no_telpon' => $noTelpon,
                    'email' => $email,
                    'alamat' => $alamat,
                    'kelas_id' => $kelas->id,
                ]);
            }
        }
    }
}
