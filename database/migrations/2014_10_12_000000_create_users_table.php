<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique(); // Kunci Login
            $table->string('name');
            $table->string('nik')->nullable();
            $table->text('alamat')->nullable();
            $table->foreignId('golongan_id')->nullable()->constrained('ref_golongans')->nullOnDelete();
            $table->foreignId('jabatan_id')->nullable()->constrained('ref_jabatans')->nullOnDelete();
            $table->string('password');
            $table->enum('role', ['admin', 'pegawai'])->default('pegawai');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
