<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Archive extends Model
{
    use HasFactory;
    protected $guarded = []; // Agar mass assignment lancar
    protected $fillable = [
        'user_id',
        'kategori',
        'judul',
        'keterangan',
        'file_path',
        'retensi',      // <-- Baru
        'expired_at',   // <-- Baru
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }   

    protected $casts = [
    'expired_at' => 'date', // Agar jadi objek Carbon
    ];

// Helper untuk cek status
    public function isExpired()
    {
        // Jika tanggal expired kurang dari hari ini, berarti kadaluarsa
        return $this->expired_at < now();
    }
    }
