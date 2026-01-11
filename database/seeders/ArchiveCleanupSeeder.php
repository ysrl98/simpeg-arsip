<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Archive;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ArchiveCleanupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ambil semua data arsip
        $archives = Archive::all();
        $count = 0;

        $this->command->info('Memulai pembersihan arsip...');

        foreach ($archives as $archive) {
            // 2. HAPUS FILE FISIK
            // Cek apakah kolom file_path ada isinya
            if (!empty($archive->file_path)) {
                
                // Cek keberadaan file di Storage (public/arsip/...)
                if (Storage::exists($archive->file_path)) {
                    Storage::delete($archive->file_path);
                }
                
                // OPSI TAMBAHAN: Cek file jika tersimpan di folder public/uploads (Legacy code)
                $legacyPath = public_path('uploads/' . basename($archive->file_path));
                if (file_exists($legacyPath)) {
                    unlink($legacyPath); // Hapus file dari folder public biasa
                }
            }

            // 3. HAPUS DATA DARI DATABASE
            $archive->delete();
            $count++;
        }

        // 4. RESET ID (AUTO INCREMENT) JADI 1 LAGI
        // Agar upload-an berikutnya mulai dari ID 1, bukan lanjut ID 100
        Schema::disableForeignKeyConstraints();
        Archive::truncate(); 
        Schema::enableForeignKeyConstraints();

        $this->command->info("SELESAI: Berhasil menghapus {$count} arsip dan membersihkan file fisiknya.");
    }
}