<?php

namespace Database\Seeders;

use App\Models\Anggota;
use Illuminate\Database\Seeder;

class AnggotaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Ahmad Fauzi',    'jabatan' => 'Ketua',             'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=AF'],
            ['nama' => 'Budi Santoso',   'jabatan' => 'Wakil Ketua',       'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=BS'],
            ['nama' => 'Citra Dewi',     'jabatan' => 'Sekretaris',        'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=CD'],
            ['nama' => 'Dedi Kurniawan', 'jabatan' => 'Bendahara',         'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=DK'],
            ['nama' => 'Eka Putri',      'jabatan' => 'Koordinator Acara', 'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=EP'],
            ['nama' => 'Fajar Ramadhan', 'jabatan' => 'Anggota',           'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=FR'],
            ['nama' => 'Gita Sari',      'jabatan' => 'Anggota',           'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=GS'],
            ['nama' => 'Hendra Wijaya',  'jabatan' => 'Anggota',           'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=HW'],
            ['nama' => 'Indah Permata',  'jabatan' => 'Anggota',           'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=IP'],
            ['nama' => 'Joko Prasetyo',  'jabatan' => 'Anggota',           'status' => 'Aktif', 'foto' => 'https://placehold.co/200x200/0d6efd/ffffff?text=JP'],
        ];

        foreach ($data as $row) {
            Anggota::create($row);
        }
    }
}