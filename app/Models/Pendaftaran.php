<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Str;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran';

    protected $fillable = [
        'judul',
        'deskripsi',
        'foto',
        'link_pendaftaran',
        'batas_pendaftaran',
        'penyelenggara',
        'lokasi',
        'kategori',
        'tanggal_lomba',
    ];

    protected $casts = [
        'batas_pendaftaran' => 'date',
        'tanggal_lomba'     => 'date',
    ];

    public function getStatusAttribute(): string
    {
        return Carbon::now()->startOfDay()->lte($this->batas_pendaftaran)
            ? 'dibuka'
            : 'ditutup';
    }

    public function getIsDibukaAttribute(): bool
    {
        return $this->status === 'dibuka';
    }

    public function getSisaHariAttribute(): int
    {
        return (int) Carbon::now()->startOfDay()
            ->diffInDays($this->batas_pendaftaran->startOfDay(), false);
    }

    public function getFotoUrlAttribute(): string
    {
        if (!$this->foto) {
            return 'https://placehold.co/1200x600/0d6efd/ffffff?text=' . urlencode($this->judul);
        }

        if (Str::startsWith($this->foto, ['http://', 'https://'])) {
            return $this->foto;
        }

        return asset('storage/' . $this->foto);
    }

    public function scopeDibuka($query)
    {
        return $query->whereDate('batas_pendaftaran', '>=', now()->toDateString());
    }

    public function scopeDitutup($query)
    {
        return $query->whereDate('batas_pendaftaran', '<', now()->toDateString());
    }
}