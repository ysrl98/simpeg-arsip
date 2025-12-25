<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('kinerja_harians', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Siapa yang lapor
        $table->date('tanggal'); // Tanggal kegiatan
        $table->text('kegiatan'); // Isi kegiatan
        $table->string('hasil')->nullable(); // Output (Misal: 1 Dokumen)

        // Bukti Dukung
        $table->string('file_bukti')->nullable(); 

        // Verifikasi Atasan
        $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
        $table->string('catatan_atasan')->nullable(); // Alasan jika ditolak

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kinerja_harians');
    }
};
