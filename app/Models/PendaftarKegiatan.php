<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendaftarKegiatan extends Model
{
    use HasFactory;

    public const STATUS_BELUM_DICATAT = 'Belum Dicatat';
    public const STATUS_HADIR         = 'Hadir';
    public const STATUS_TIDAK_HADIR   = 'Tidak Hadir';

    public const STATUS_KEHADIRAN_LIST = [
        self::STATUS_BELUM_DICATAT,
        self::STATUS_HADIR,
        self::STATUS_TIDAK_HADIR,
    ];

    protected $table = 'pendaftar_kegiatan';

    protected $attributes = [
        'status_kehadiran' => self::STATUS_BELUM_DICATAT,
    ];

    protected $fillable = [
        'kegiatan_id',
        'nama',
        'email',
        'no_hp',
        'nama_tim',
        'asal_instansi',
        'catatan',
        'status_kehadiran',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'kegiatan_id');
    }

    public function getKodeRegistrasiAttribute(): string
    {
        return 'REG-' . str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function scopeHadir($query)
    {
        return $query->where('status_kehadiran', self::STATUS_HADIR);
    }

    public function scopeTidakHadir($query)
    {
        return $query->where('status_kehadiran', self::STATUS_TIDAK_HADIR);
    }

    public function scopeBelumDicatat($query)
    {
        return $query->where('status_kehadiran', self::STATUS_BELUM_DICATAT);
    }
}
