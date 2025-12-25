<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kepangkatans', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke tabel Users
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // 1. ENUM GOLONGAN (Standar PNS)
            // Kita kunci nilainya agar tidak bisa diinput sembarangan
            // Hapus: $table->enum('golongan', [...]);
// Hapus: $table->string('pangkat');

// Ganti dengan:
            $table->foreignId('golongan_id')->constrained('ref_golongans');

            // Data SK
            $table->string('nomor_sk');
            $table->date('tanggal_sk');
            $table->date('tmt_pangkat'); // Terhitung Mulai Tanggal
            
            // Masa Kerja Golongan (MKG)
            $table->integer('mk_tahun')->default(0);
            $table->integer('mk_bulan')->default(0);

            // 2. ENUM JENIS KENAIKAN PANGKAT
            $table->enum('jenis_kenaikan', [
                'reguler',              // Kenaikan biasa 4 tahunan
                'pilihan_struktural',   // Karena jabatan struktural
                'pilihan_fungsional',   // Karena jabatan fungsional
                'penyesuaian_ijazah',   // Karena lulus kuliah
                'istimewa',             // Prestasi luar biasa
                'pengabdian',           // Menjelang pensiun
                'lainnya'
            ])->default('reguler');

            // 3. ENUM STATUS
            // Untuk menandai mana pangkat yang SEDANG DIPEGANG saat ini
            $table->enum('status', ['aktif', 'riwayat'])->default('riwayat');

            // File Upload SK (Opsional, jika ingin dipisah dari modul Arsip)
            $table->string('file_sk')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kepangkatans');
    }
};