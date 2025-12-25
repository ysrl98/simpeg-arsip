<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kepangkatan extends Model
{
    use HasFactory;

    protected $table = 'kepangkatans';

    protected $fillable = [
        'user_id', 
        'golongan_id', // Ganti
        'nomor_sk', 'tanggal_sk', 'tmt_pangkat', 
        'mk_tahun', 'mk_bulan', 'jenis_kenaikan', 
        'status', 'file_sk'
    ];

    public function golonganRef()
    {
        return $this->belongsTo(RefGolongan::class, 'golongan_id');
    }

    // Casting agar format tanggal otomatis jadi Carbon (bisa diformat d-m-Y)
    protected $casts = [
        'tanggal_sk' => 'date',
        'tmt_pangkat' => 'date',
    ];

    /**
     * Relasi ke User (Pegawai)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * HELPER: Mapping Golongan ke Nama Pangkat Resmi
     * Berguna untuk mengisi kolom 'pangkat' secara otomatis di Controller
     */
    public static function getNamaPangkat($golongan)
    {
        $map = [
            'I/a' => 'Juru Muda',
            'I/b' => 'Juru Muda Tingkat I',
            'I/c' => 'Juru',
            'I/d' => 'Juru Tingkat I',
            
            'II/a' => 'Pengatur Muda',
            'II/b' => 'Pengatur Muda Tingkat I',
            'II/c' => 'Pengatur',
            'II/d' => 'Pengatur Tingkat I',
            
            'III/a' => 'Penata Muda',
            'III/b' => 'Penata Muda Tingkat I',
            'III/c' => 'Penata',
            'III/d' => 'Penata Tingkat I',
            
            'IV/a' => 'Pembina',
            'IV/b' => 'Pembina Tingkat I',
            'IV/c' => 'Pembina Utama Muda',
            'IV/d' => 'Pembina Utama Madya',
            'IV/e' => 'Pembina Utama',
        ];

        return $map[$golongan] ?? 'Tidak Diketahui';
    }
}