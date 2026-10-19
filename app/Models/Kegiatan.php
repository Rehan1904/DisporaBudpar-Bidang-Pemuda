<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';

    protected $fillable = [
        'nama',
        'tanggal',
        'lokasi',
        'penyelenggara',
        'peserta',
        'deskripsi',
        'deskripsi_lengkap',
        'gambar',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function dokumentasi()
    {
        return $this->hasMany(Dokumentasi::class, 'kegiatan_id');
    }

    public function getGambarUrlAttribute(): string
    {
        if (!$this->gambar) {
            return 'https://placehold.co/600x400/1e3a8a/ffffff?text=' . urlencode($this->nama ?? 'Kegiatan');
        }

        if (Str::startsWith($this->gambar, ['http://', 'https://'])) {
            return $this->gambar;
        }

        return asset('storage/' . $this->gambar);
    }
}