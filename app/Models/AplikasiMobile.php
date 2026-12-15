<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class AplikasiMobile extends Model
{
    protected $table = 'aplikasi_mobile';

    protected $primaryKey = 'id_aplikasi';

    protected $fillable = [
        'gambar',
        'nama_aplikasi',
        'developer',
        'versi',
        'deskripsi',
    ];

    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && Storage::disk('public')->exists($this->gambar)) {
            return route('aplikasi.icon', [$this, 'v' => substr(sha1($this->gambar), 0, 12)]);
        }

        return asset('assets/images/placeholder-app.png');
    }
}
