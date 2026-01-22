<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $prodis = ['Teknik Informatika', 'Sistem Informasi', 'Teknik Elektro', 'Teknik Mesin'];
        $statuses = ['aktif', 'cuti', 'lulus', 'dropout'];

        for ($i = 1; $i <= 50; $i++) {
            Mahasiswa::create([
                'nim' => 'NIM' . str_pad($i, 6, '0', STR_PAD_LEFT),
                'nama' => 'Mahasiswa ' . $i,
                'email' => 'mahasiswa' . $i . '@kampus.ac.id',
                'prodi' => $prodis[array_rand($prodis)],
                'angkatan' => rand(2020, 2024),
                'status' => $statuses[array_rand($statuses)],
            ]);
        }
    }
}