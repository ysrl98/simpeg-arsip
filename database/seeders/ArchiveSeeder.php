<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Archive;
use Carbon\Carbon;

class ArchiveSeeder extends Seeder
{
    public function run()
    {
        // 1. Ambil semua pegawai (kecuali admin jika admin tidak butuh)
        $pegawaiList = User::where('role', 'pegawai')->get();

        foreach ($pegawaiList as $pegawai) {
            
            // --- ARSIP 1: SK CPNS (Map 1) ---
            Archive::create([
                'user_id' => $pegawai->id,
                'kategori' => 1, // Map Pengakuan
                'judul' => 'Pengakuan Pertama',
                'keterangan' => 'Pengakuan Pertama Pegawai.',
                'file_path' => 'dummy_file.pdf', // File pura-pura
                'retensi' => 10,
                'expired_at' => Carbon::now()->addYears(10),
                'created_at' => Carbon::now()->subMonths(5), // Diupload 5 bulan lalu
            ]);

            // --- ARSIP 2: SK Kenaikan Pangkat (Map 2) ---
            Archive::create([
                'user_id' => $pegawai->id,
                'kategori' => 2, // Map Kepangkatan
                'judul' => 'SK Kenaikan Pangkat Terakhir',
                'keterangan' => 'Kenaikan pangkat reguler.',
                'file_path' => 'dummy_file.pdf',
                'retensi' => 5,
                'expired_at' => Carbon::now()->addYears(5),
                'created_at' => Carbon::now()->subMonths(2),
            ]);

            Archive::create([
                'user_id' => $pegawai->id,
                'kategori' => 3, // Map Kenaikan Gaji
                'judul' => 'SK Kenaikan Gaji Berkala Terakhir',
                'keterangan' => 'Kenaikan gaji berkala.',
                'file_path' => 'dummy_file.pdf',
                'retensi' => 5,
                'expired_at' => Carbon::now()->addYears(5),
                'created_at' => Carbon::now()->subMonths(2),
            ]);

            Archive::create([
                'user_id' => $pegawai->id,
                'kategori' => 4,
                'judul' => 'Mutasi Terakhir',
                'keterangan' => 'Mutasi jabatan atau unit kerja terakhir.',
                'file_path' => 'dummy_file.pdf',
                'retensi' => 10,
                'expired_at' => Carbon::now()->addYears(10),
                'created_at' => Carbon::now()->subMonths(3),
            ]);

            archive::create([
                'user_id' => $pegawai->id,
                'kategori' => 5, 
                'judul' => 'Hukuman Disiplin Terakhir',
                'keterangan' => 'Jika ada riwayat hukuman disiplin.',
                'file_path' => 'dummy_file.pdf',
                'retensi' => 5,
                'expired_at' => Carbon::now()->addYears(5),
                'created_at' => Carbon::now()->subMonths(4),
            ]);

            // --- ARSIP 3: Ijazah Terakhir (Map 6) ---
            Archive::create([
                'user_id' => $pegawai->id,
                'kategori' => 6, // Map Lain-lain
                'judul' => 'Ijazah Pendidikan Terakhir',
                'keterangan' => 'Ijazah S1/S2.',
                'file_path' => 'dummy_file.pdf',
                'retensi' => 50,
                'expired_at' => Carbon::now()->addYears(50),
                'created_at' => Carbon::now()->subYears(1),
            ]);
        }
    }
}