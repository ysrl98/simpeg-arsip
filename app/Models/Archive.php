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
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }   
}
