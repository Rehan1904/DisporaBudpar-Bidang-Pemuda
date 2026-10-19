<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggota';

    protected $fillable = [
        'nama',
        'jabatan',
        'status',
        'foto',
    ];

    /**
     * URL foto siap pakai:
     * - Jika kosong → placeholder berdasarkan inisial nama
     * - Jika berupa URL absolut (http/https) → pakai apa adanya
     * - Jika berupa path relatif (hasil upload) → prepend /storage/
     */
    public function getFotoUrlAttribute(): string
    {
        if (!$this->foto) {
            $inisial = strtoupper(substr($this->nama ?? 'A', 0, 2));
            return 'https://placehold.co/200x200/0d6efd/ffffff?text=' . urlencode($inisial);
        }

        if (Str::startsWith($this->foto, ['http://', 'https://'])) {
            return $this->foto;
        }

        return asset('storage/' . $this->foto);
    }
}