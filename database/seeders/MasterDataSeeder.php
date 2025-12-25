<?php

namespace Database\Seeders;

use App\Models\RefGolongan;
use App\Models\RefJabatan;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. DATA GOLONGAN (I/a s.d IV/e)
        $golongans = [
            ['kode' => 'I/a', 'nama' => 'Juru Muda', 'level' => 1],
            ['kode' => 'I/b', 'nama' => 'Juru Muda Tingkat I', 'level' => 2],
            ['kode' => 'I/c', 'nama' => 'Juru', 'level' => 3],
            ['kode' => 'I/d', 'nama' => 'Juru Tingkat I', 'level' => 4],

            ['kode' => 'II/a', 'nama' => 'Pengatur Muda', 'level' => 5],
            ['kode' => 'II/b', 'nama' => 'Pengatur Muda Tingkat I', 'level' => 6],
            ['kode' => 'II/c', 'nama' => 'Pengatur', 'level' => 7],
            ['kode' => 'II/d', 'nama' => 'Pengatur Tingkat I', 'level' => 8],

            ['kode' => 'III/a', 'nama' => 'Penata Muda', 'level' => 9],
            ['kode' => 'III/b', 'nama' => 'Penata Muda Tingkat I', 'level' => 10],
            ['kode' => 'III/c', 'nama' => 'Penata', 'level' => 11],
            ['kode' => 'III/d', 'nama' => 'Penata Tingkat I', 'level' => 12],

            ['kode' => 'IV/a', 'nama' => 'Pembina', 'level' => 13],
            ['kode' => 'IV/b', 'nama' => 'Pembina Tingkat I', 'level' => 14],
            ['kode' => 'IV/c', 'nama' => 'Pembina Utama Muda', 'level' => 15],
            ['kode' => 'IV/d', 'nama' => 'Pembina Utama Madya', 'level' => 16],
            ['kode' => 'IV/e', 'nama' => 'Pembina Utama', 'level' => 17],
        ];

        foreach ($golongans as $gol) {
            RefGolongan::create([
                'kode' => $gol['kode'], 
                'nama_pangkat' => $gol['nama'], 
                'level' => $gol['level']
            ]);
        }

        // 2. DATA JABATAN (Contoh Kejaksaan)
        $jabatans = [
            'Kepala Kejaksaan Negeri',
            'Kepala Sub Bagian Pembinaan',
            'Kepala Seksi Intelijen',
            'Kepala Seksi Pidana Umum',
            'Kepala Seksi Pidana Khusus',
            'Kepala Seksi Perdata dan TUN',
            'Jaksa Utama Pratama',
            'Jaksa Madya',
            'Jaksa Muda',
            'Jaksa Pratama',
            'Ajun Jaksa',
            'Ajun Jaksa Madya',
            'Pengolah Data Perkara',
            'Pengawal Tahanan',
            'Petugas Barang Bukti',
            'Arsiparis'
        ];

        foreach ($jabatans as $jab) {
            RefJabatan::create(['nama_jabatan' => $jab, 'jenis' => 'Umum']);
        }
    }
}