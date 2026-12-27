<?php

namespace App\Models;

use Carbon\Carbon;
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
        'buka_pendaftaran',
        'batas_pendaftaran',
    ];

    protected $casts = [
        'tanggal'           => 'date',
        'buka_pendaftaran'  => 'boolean',
        'batas_pendaftaran' => 'date',
    ];

    public function dokumentasi()
    {
        return $this->hasMany(Dokumentasi::class, 'kegiatan_id');
    }

    public function pendaftar()
    {
        return $this->hasMany(PendaftarKegiatan::class, 'kegiatan_id');
    }

    public function getIsPendaftaranDibukaAttribute(): bool
    {
        if (!$this->buka_pendaftaran || !$this->batas_pendaftaran) {
            return false;
        }

        return Carbon::now()->startOfDay()->lte($this->batas_pendaftaran->copy()->startOfDay());
    }

    public function getStatusPendaftaranAttribute(): string
    {
        if (!$this->buka_pendaftaran) {
            return 'tidak_aktif';
        }

        return $this->is_pendaftaran_dibuka ? 'dibuka' : 'ditutup';
    }

    public function getSisaHariPendaftaranAttribute(): ?int
    {
        if (!$this->batas_pendaftaran) {
            return null;
        }

        return (int) Carbon::now()->startOfDay()
            ->diffInDays($this->batas_pendaftaran->copy()->startOfDay(), false);
    }

    public function scopePendaftaranAktif($query)
    {
        return $query->where('buka_pendaftaran', true);
    }

    public function scopePendaftaranDibuka($query)
    {
        return $query->where('buka_pendaftaran', true)
            ->whereNotNull('batas_pendaftaran')
            ->whereDate('batas_pendaftaran', '>=', now()->toDateString());
    }

    public function scopePendaftaranDitutup($query)
    {
        return $query->where('buka_pendaftaran', true)
            ->where(function ($q) {
                $q->whereNull('batas_pendaftaran')
                    ->orWhereDate('batas_pendaftaran', '<', now()->toDateString());
            });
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