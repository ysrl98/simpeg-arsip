<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CleanupPegawaiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ambil 5 ID Pegawai yang ingin DIPERTAHANKAN (Disimpan)
        // Kita urutkan berdasarkan ID (asc) agar pegawai yang pertama dibuat yang bertahan
        $idsToKeep = User::where('role', 'pegawai')
                         ->orderBy('id', 'asc') // Ganti 'desc' jika ingin menyisakan yang terbaru
                         ->limit(5)
                         ->pluck('id');

        // Jika jumlah pegawai kurang dari 5, tidak perlu ada yang dihapus
        if ($idsToKeep->count() < 5) {
            $this->command->info('Jumlah pegawai saat ini kurang dari atau sama dengan 5. Tidak ada yang dihapus.');
            return;
        }

        // 2. Hapus Pegawai yang ID-nya TIDAK ADA di dalam daftar $idsToKeep
        // Pastikan filter role 'pegawai' tetap ada untuk keamanan ganda
        $deletedCount = User::where('role', 'pegawai')
                            ->whereNotIn('id', $idsToKeep)
                            ->delete();

        // Opsional: Hapus data terkait jika tidak menggunakan CASCADE di database
        // (Biasanya Laravel sudah handle ini via on delete cascade di migrasi, tapi jika belum:)
        // DB::table('archives')->whereNotIn('user_id', $idsToKeep)->whereIn('user_id', function($q){ $q->select('id')->from('users')->where('role','pegawai'); })->delete();
        // DB::table('kinerja_harians')->whereNotIn('user_id', $idsToKeep)->whereIn('user_id', function($q){ $q->select('id')->from('users')->where('role','pegawai'); })->delete();

        $this->command->info("Berhasil menghapus {$deletedCount} pegawai. Sekarang tersisa 5 Pegawai + Administrator.");
    }
}