<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nim' => '202402001',
                'nama' => 'Pradita',
                'email' => '202402001.if@student.ac.id',
                'jenis_kelamin' => 'L',
                'tanggal_lahir' => '2005-03-15',
                'alamat' => 'Jl. Merdeka No. 10, Surabaya',
                'no_hp' => '081234567001',
                'prodi' => 'Informatika',
                'angkatan' => 2024,
                'ipk' => 3.75,
                'status' => 'aktif',
            ],
            [
                'nim' => '202401001',
                'nama' => 'Hafidz',
                'email' => '202401001.si@student.ac.id',
                'jenis_kelamin' => 'P',
                'tanggal_lahir' => '2005-07-22',
                'alamat' => 'Jl. Cihampelas No. 25, Mojokerto',
                'no_hp' => '081234567002',
                'prodi' => 'Sistem Informasi',
                'angkatan' => 2024,
                'ipk' => 3.85,
                'status' => 'aktif',
            ],
            // tambahkan data lain sesuai modul (bisa 5 data)
        ];

        foreach ($data as $row) {
            Mahasiswa::create($row);
        }
    }
}