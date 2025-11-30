<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Mahasiswa::create([
            'nim_mhs' => '5520124026',
            'nm_mhs' => 'Faiz',
            'prodi' => 'Teknik Informatika',
            'semester' => '5',
            'email' => 'faizganteng@gmail.com',
            'no_hp' => '08524252372'
        ]);
    }
}
