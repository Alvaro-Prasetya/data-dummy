<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        // Buat 5 kelas
        $kelas = Kelas::factory()->count(5)->create();

        // Buat 20 siswa (4 siswa per kelas)
        foreach ($kelas as $k) {
            Siswa::factory()->count(4)->create([
                'kelas_id' => $k->id,
            ]);
        }
    }
}