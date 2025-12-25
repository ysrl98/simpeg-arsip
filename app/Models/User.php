<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\KinerjaHarian;
use App\Models\Archive;
use App\Models\Kepangkatan;
use App\Models\RefGolongan;
use App\Models\RefJabatan;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    
    public function archives() {
    return $this->hasMany(Archive::class);
    }

    protected $fillable = [
        'nip', 'name', 'nik', 'alamat', 
        'golongan_id', // Ganti golongan jadi ID
        'jabatan_id',  // Ganti jabatan jadi ID
        'role', 'status_pegawai', 'password'
    ];

    // Relasi ke Master Data
    public function golongan()
    {
        return $this->belongsTo(RefGolongan::class, 'golongan_id');
    }

    public function jabatan()
    {
        return $this->belongsTo(RefJabatan::class, 'jabatan_id');
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

        // Ambil SEMUA riwayat pangkat (diurutkan dari yg terbaru)
    public function kepangkatans()
    {
        return $this->hasMany(Kepangkatan::class)->orderBy('tmt_pangkat', 'desc');
    }

    // Ambil HANYA pangkat yang sedang AKTIF sekarang
    public function pangkatAktif()
    {
        return $this->hasOne(Kepangkatan::class)->where('status', 'aktif');
    }

    // Relasi ke Laporan Kinerja Harian
    public function kinerjaHarian()
    {
        return $this->hasMany(KinerjaHarian::class);
    }
}
