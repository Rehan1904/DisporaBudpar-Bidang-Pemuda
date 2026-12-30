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
        'kode_kelompok',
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

    /**
     * Normalisasi nomor HP agar konsisten saat simpan & cek pendaftaran (+62 -> 08).
     */
    public static function normalisasiNoHp(string $raw): string
    {
        $digits = (string) preg_replace('/[^0-9]/', '', $raw);
        if (str_starts_with($digits, '62') && strlen($digits) >= 10) {
            $digits = '0' . substr($digits, 2);
        }
        return $digits;
    }

    /**
     * Ekstrak ID numerik dari format kode registrasi (REG-0001 / REG-1).
     */
    public static function parseIdDariKode(string $kode): ?int
    {
        $clean = strtoupper(trim($kode));
        if (!preg_match('/^REG-?(\d+)$/', $clean, $matches)) {
            return null;
        }
        $id = (int) ltrim($matches[1], '0');
        return $id > 0 ? $id : null;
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
