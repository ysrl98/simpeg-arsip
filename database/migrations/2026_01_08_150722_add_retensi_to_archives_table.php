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
    Schema::table('archives', function (Blueprint $table) {
        // Berapa tahun disimpan (Contoh: 5, 10)
        $table->integer('retensi')->default(5)->after('keterangan'); 

        // Tanggal otomatis dihitung sistem (Tgl Upload + Retensi)
        $table->date('expired_at')->nullable()->after('retensi'); 
    });
}

public function down()
{
    Schema::table('archives', function (Blueprint $table) {
        $table->dropColumn(['retensi', 'expired_at']);
    });
}
};
