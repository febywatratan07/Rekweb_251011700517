<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::create([
            'nim'     => '251011700517',
            'nama'    => 'Febronia Th Watratan',
            'jurusan' => 'Sistem Informasi',
        ]);

        Mahasiswa::create([
            'nim'     => '251011700518',
            'nama'    => 'Tira Mutiar',
            'jurusan' => 'Teknik Informatika',
        ]);
    }
}
