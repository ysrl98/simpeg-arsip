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
        Schema::create('ref_golongans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 10); // Contoh: III/a
            $table->string('nama_pangkat'); // Contoh: Penata Muda
            $table->integer('level')->default(0); // Untuk urutan (sorting)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ref_golongans');
    }
};
