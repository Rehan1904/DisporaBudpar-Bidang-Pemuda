<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Dokumentasi extends Model
{
    use HasFactory;

    protected $table = 'dokumentasi';

    protected $fillable = [
        'kegiatan_id',
        'gambar',
        'nama',
        'tanggal',
        'tahun',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    public function getGambarUrlAttribute(): string
    {
        if (!$this->gambar) {
            return 'https://placehold.co/600x400/e2e8f0/1e3a8a?text=Dokumentasi';
        }

        if (Str::startsWith($this->gambar, ['http://', 'https://'])) {
            return $this->gambar;
        }

        return asset('storage/' . $this->gambar);
    }
}