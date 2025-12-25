<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kepangkatan; // Pastikan Model ini di-import
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat User (Pegawai Aida)
        $pegawai = User::create([
            'nip'            => '114545',
            'name'           => 'Aida',
            'nik'            => '6301050480500001', // Contoh NIK KTP
            'alamat'         => 'Jl. Pangeran Hidayatullah No. 20, Kel. Benua Anyar, Banjarmasin',
            'golongan_id'    => 10, // II/d
            'jabatan_id'     => 11, // Ajun Jaksa
            'role'           => 'pegawai', // Login sebagai pegawai biasa
            'status_pegawai' => 'aktif',
            'password'       => Hash::make('password'), // Password default: password
        ]);

        // 2. Buat Data Pangkat Terakhir (Agar muncul di Menu Kepangkatan)
        Kepangkatan::create([
            'user_id'        => $pegawai->id,
            'golongan_id'    => 10, // II/d
            'nomor_sk'       => 'SK-2023/KEJARI/001',
            'tanggal_sk'     => '2023-09-01',
            'tmt_pangkat'    => '2023-10-01', // Terhitung Mulai Tanggal
            'mk_tahun'       => 6,
            'mk_bulan'       => 0,
            'jenis_kenaikan' => 'reguler',
            'status'         => 'aktif', // Status Aktif
        ]);
        
        // (Opsional) Tambahkan akun Admin jika belum ada, untuk mengetes login admin
        User::create([
            'nip' => '123123',
            'name' => 'Administrator',
            'role' => 'admin',
            'password' => Hash::make('password'),
            'nik' => '0000000000000000',
            'golongan_id' => 13, // IV/a
            'jabatan_id' => 1, // Kepala Urusan Kepegawaian
        ]);
    }
}