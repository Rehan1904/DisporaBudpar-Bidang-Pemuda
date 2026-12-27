<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Dokumentasi;
use App\Models\Kegiatan;
use App\Models\PendaftarKegiatan;
use App\Models\Pengaturan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Halaman hub (daftar pilihan) 5 modul laporan admin.
     */
    public function index()
    {
        $daftarLaporan = [
            [
                'nomor'     => 1,
                'judul'     => 'Laporan Data Anggota',
                'deskripsi' => 'Rekap total anggota, komposisi status aktif/tidak aktif, rekap jabatan, serta daftar anggota terkini.',
                'icon'      => 'bi-people',
                'warna'     => 'primary',
                'route'     => route('admin.laporan.anggota'),
            ],
            [
                'nomor'     => 2,
                'judul'     => 'Laporan Kegiatan & Perbandingan Pendaftar',
                'deskripsi' => 'Rekap jumlah kegiatan, daftar berdasarkan tahun dan periode tanggal, jumlah pendaftar, jumlah hadir, serta proporsi pendaftar antar kegiatan.',
                'icon'      => 'bi-calendar-event',
                'warna'     => 'info',
                'route'     => route('admin.laporan.kegiatan'),
            ],
            [
                'nomor'     => 3,
                'judul'     => 'Laporan Daftar Pendaftar per Kegiatan',
                'deskripsi' => 'Rekap identitas pendaftar internal (individu maupun beregu), kontak, waktu daftar, dan status kehadiran per kegiatan.',
                'icon'      => 'bi-person-lines-fill',
                'warna'     => 'primary',
                'route'     => route('admin.laporan.pendaftar'),
            ],
            [
                'nomor'     => 4,
                'judul'     => 'Laporan Dokumentasi per Kegiatan',
                'deskripsi' => 'Rekap jumlah dokumentasi foto berdasarkan tahun dan kegiatan terkait (ID kegiatan), galeri umum, serta kegiatan tanpa dokumentasi.',
                'icon'      => 'bi-images',
                'warna'     => 'success',
                'route'     => route('admin.laporan.dokumentasi'),
            ],
            [
                'nomor'     => 5,
                'judul'     => 'Laporan Rekapitulasi Tahunan',
                'deskripsi' => 'Ringkasan lintas entitas per tahun terpilih dengan pemisahan jelas antara kondisi terkini dan data historis.',
                'icon'      => 'bi-file-earmark-bar-graph',
                'warna'     => 'secondary',
                'route'     => route('admin.laporan.tahunan'),
            ],
        ];

        return view('admin.laporan.index', compact('daftarLaporan'));
    }

    /**
     * Laporan 1 — Data Anggota (kondisi terkini).
     */
    public function anggota(Request $request)
    {
        $statusRaw = trim((string) $request->query('status', ''));
        $status = in_array($statusRaw, ['Aktif', 'Tidak Aktif'], true) ? $statusRaw : null;

        $jabatanRaw = trim((string) $request->query('jabatan', ''));
        $jabatan = $jabatanRaw !== '' ? $jabatanRaw : null;

        $daftarJabatan = Anggota::whereNotNull('jabatan')
            ->where('jabatan', '!=', '')
            ->distinct()
            ->orderBy('jabatan')
            ->pluck('jabatan');

        $adaJabatanKosong = Anggota::where(function ($q) {
            $q->whereNull('jabatan')->orWhere('jabatan', '');
        })->exists();

        $query = Anggota::query();

        if ($status !== null) {
            $query->where('status', $status);
        }

        if ($jabatan === '__kosong__') {
            $query->where(function ($q) {
                $q->whereNull('jabatan')->orWhere('jabatan', '');
            });
        } elseif ($jabatan !== null) {
            $query->where('jabatan', $jabatan);
        }

        $anggota = $query->orderBy('status')->orderBy('nama')->get();

        // Seluruh statistik dihitung dari hasil filter agar konsisten dengan tabel
        $total = $anggota->count();
        $aktif = $anggota->where('status', 'Aktif')->count();
        $tidakAktif = $anggota->where('status', 'Tidak Aktif')->count();

        $rekapJabatan = $anggota
            ->groupBy(fn ($a) => filled($a->jabatan) ? $a->jabatan : 'Belum Diisi')
            ->sortKeys()
            ->map(fn ($items, $namaJabatan) => [
                'jabatan'     => $namaJabatan,
                'aktif'       => $items->where('status', 'Aktif')->count(),
                'tidak_aktif' => $items->where('status', 'Tidak Aktif')->count(),
                'total'       => $items->count(),
            ])
            ->values();

        $bagianFilter = [];
        if ($status !== null) {
            $bagianFilter[] = 'Status: ' . $status;
        }
        if ($jabatan === '__kosong__') {
            $bagianFilter[] = 'Jabatan: Belum Diisi';
        } elseif ($jabatan !== null) {
            $bagianFilter[] = 'Jabatan: ' . $jabatan;
        }
        $filterAktif = !empty($bagianFilter) ? implode(' | ', $bagianFilter) : 'Semua Data';

        $kop = $this->dataKop();

        return view('admin.laporan.anggota', compact(
            'kop',
            'anggota',
            'status',
            'jabatan',
            'daftarJabatan',
            'adaJabatanKosong',
            'total',
            'aktif',
            'tidakAktif',
            'rekapJabatan',
            'filterAktif'
        ));
    }

    /**
     * Laporan 2 — Kegiatan dan Perbandingan Pendaftar.
     */
    public function kegiatan(Request $request)
    {
        $tahunRaw = trim((string) $request->query('tahun', ''));
        $tahun = ($tahunRaw !== '' && ctype_digit($tahunRaw)) ? (int) $tahunRaw : null;

        $tanggalDari   = $this->parseDateOrNull($request->query('tanggal_dari'));
        $tanggalSampai = $this->parseDateOrNull($request->query('tanggal_sampai'));

        $statusRaw = trim((string) $request->query('status_pendaftaran', ''));
        $statusPendaftaran = in_array($statusRaw, ['dibuka', 'ditutup', 'tidak_aktif'], true) ? $statusRaw : null;

        $penyelenggaraRaw = trim((string) $request->query('penyelenggara', ''));
        $penyelenggara = $penyelenggaraRaw !== '' ? $penyelenggaraRaw : null;

        $daftarTahun = Kegiatan::selectRaw('DISTINCT YEAR(tanggal) as thn')
            ->orderByDesc('thn')
            ->pluck('thn');

        $daftarPenyelenggara = Kegiatan::whereNotNull('penyelenggara')
            ->where('penyelenggara', '!=', '')
            ->distinct()
            ->orderBy('penyelenggara')
            ->pluck('penyelenggara');

        $query = Kegiatan::withCount([
            'dokumentasi',
            'pendaftar',
            'pendaftar as jumlah_hadir' => fn ($q) => $q->where('status_kehadiran', PendaftarKegiatan::STATUS_HADIR),
        ]);

        // Seluruh filter diterapkan sebagai kondisi AND
        if ($tahun !== null) {
            $query->whereYear('tanggal', $tahun);
        }
        if ($tanggalDari !== null) {
            $query->whereDate('tanggal', '>=', $tanggalDari);
        }
        if ($tanggalSampai !== null) {
            $query->whereDate('tanggal', '<=', $tanggalSampai);
        }
        if ($statusPendaftaran === 'dibuka') {
            $query->pendaftaranDibuka();
        } elseif ($statusPendaftaran === 'ditutup') {
            $query->pendaftaranDitutup();
        } elseif ($statusPendaftaran === 'tidak_aktif') {
            $query->where('buka_pendaftaran', false);
        }
        if ($penyelenggara !== null) {
            $query->where('penyelenggara', $penyelenggara);
        }

        $kegiatan = $query->orderBy('tanggal')->orderBy('id')->get();

        $totalKegiatan    = $kegiatan->count();
        $totalPendaftar   = (int) $kegiatan->sum('pendaftar_count');
        $totalHadir       = (int) $kegiatan->sum('jumlah_hadir');
        $totalDokumentasi = (int) $kegiatan->sum('dokumentasi_count');

        $barisPesertaLama = $kegiatan->whereNotNull('peserta');
        $totalPesertaLama = (int) $barisPesertaLama->sum('peserta');
        $rataPesertaLama  = $barisPesertaLama->isNotEmpty() ? round($barisPesertaLama->avg('peserta'), 1) : 0;

        $kegiatan->each(function ($k) use ($totalPendaftar) {
            $k->proporsi_pendaftar = $totalPendaftar > 0
                ? round(($k->pendaftar_count / $totalPendaftar) * 100, 1)
                : 0;
        });

        $rekapTahun = $kegiatan
            ->groupBy(fn ($k) => $k->tanggal->year)
            ->sortKeysDesc()
            ->map(fn ($items, $th) => [
                'tahun'            => $th,
                'jumlah_kegiatan'  => $items->count(),
                'jumlah_pendaftar' => (int) $items->sum('pendaftar_count'),
                'jumlah_hadir'     => (int) $items->sum('jumlah_hadir'),
                'dokumentasi'      => (int) $items->sum('dokumentasi_count'),
                'peserta_lama'     => (int) $items->whereNotNull('peserta')->sum('peserta'),
            ])
            ->values();

        $perbandingan = $kegiatan->sortByDesc('pendaftar_count')->values();

        $bagianFilter = [];
        if ($tahun !== null) {
            $bagianFilter[] = 'Tahun: ' . $tahun;
        }
        if ($tanggalDari !== null) {
            $bagianFilter[] = 'Dari: ' . Carbon::parse($tanggalDari)->translatedFormat('d M Y');
        }
        if ($tanggalSampai !== null) {
            $bagianFilter[] = 'Sampai: ' . Carbon::parse($tanggalSampai)->translatedFormat('d M Y');
        }
        if ($statusPendaftaran !== null) {
            $labelStatus = match ($statusPendaftaran) {
                'dibuka'      => 'Dibuka',
                'ditutup'     => 'Ditutup',
                'tidak_aktif' => 'Tidak Aktif',
            };
            $bagianFilter[] = 'Status Pendaftaran: ' . $labelStatus;
        }
        if ($penyelenggara !== null) {
            $bagianFilter[] = 'Penyelenggara: ' . $penyelenggara;
        }
        $filterAktif = !empty($bagianFilter) ? implode(' | ', $bagianFilter) : 'Semua Data';

        $kop = $this->dataKop();

        return view('admin.laporan.kegiatan', compact(
            'kop',
            'kegiatan',
            'perbandingan',
            'rekapTahun',
            'daftarTahun',
            'daftarPenyelenggara',
            'tahun',
            'tanggalDari',
            'tanggalSampai',
            'statusPendaftaran',
            'penyelenggara',
            'totalKegiatan',
            'totalPendaftar',
            'totalHadir',
            'totalDokumentasi',
            'totalPesertaLama',
            'rataPesertaLama',
            'filterAktif'
        ));
    }

    /**
     * Laporan 3 — Daftar Pendaftar per Kegiatan (khusus admin).
     */
    public function pendaftar(Request $request)
    {
        $kegiatanIdRaw = trim((string) $request->query('kegiatan_id', ''));
        $kegiatanId    = ($kegiatanIdRaw !== '' && ctype_digit($kegiatanIdRaw)) ? (int) $kegiatanIdRaw : null;

        $statusRaw = trim((string) $request->query('status_kehadiran', ''));
        $statusKehadiran = in_array($statusRaw, PendaftarKegiatan::STATUS_KEHADIRAN_LIST, true) ? $statusRaw : null;

        $tanggalDari   = $this->parseDateOrNull($request->query('tanggal_dari'));
        $tanggalSampai = $this->parseDateOrNull($request->query('tanggal_sampai'));
        $search        = trim((string) $request->query('q', ''));

        $daftarKegiatan = Kegiatan::withCount('pendaftar')
            ->orderByDesc('tanggal')
            ->get(['id', 'nama', 'tanggal']);

        $query = PendaftarKegiatan::with('kegiatan');

        if ($kegiatanId !== null) {
            $query->where('kegiatan_id', $kegiatanId);
        }
        if ($statusKehadiran !== null) {
            $query->where('status_kehadiran', $statusKehadiran);
        }
        if ($tanggalDari !== null) {
            $query->whereDate('created_at', '>=', $tanggalDari);
        }
        if ($tanggalSampai !== null) {
            $query->whereDate('created_at', '<=', $tanggalSampai);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%')
                    ->orWhere('no_hp', 'like', '%' . $search . '%')
                    ->orWhere('nama_tim', 'like', '%' . $search . '%')
                    ->orWhere('asal_instansi', 'like', '%' . $search . '%');
            });
        }

        $pendaftar = $query->orderBy('kegiatan_id')
            ->orderBy('nama_tim')
            ->orderBy('nama')
            ->get();

        $totalPendaftar = $pendaftar->count();
        $jumlahHadir    = $pendaftar->where('status_kehadiran', PendaftarKegiatan::STATUS_HADIR)->count();
        $tidakHadir     = $pendaftar->where('status_kehadiran', PendaftarKegiatan::STATUS_TIDAK_HADIR)->count();
        $belumDicatat   = $pendaftar->where('status_kehadiran', PendaftarKegiatan::STATUS_BELUM_DICATAT)->count();
        $jumlahBeregu   = $pendaftar->filter(fn ($p) => filled($p->nama_tim))->count();
        $jumlahIndividu = $totalPendaftar - $jumlahBeregu;

        $kegiatanTerpilih = $kegiatanId !== null
            ? $daftarKegiatan->firstWhere('id', $kegiatanId)
            : null;

        $bagianFilter = [];
        if ($kegiatanTerpilih) {
            $bagianFilter[] = 'Kegiatan: ' . $kegiatanTerpilih->nama;
        }
        if ($statusKehadiran !== null) {
            $bagianFilter[] = 'Kehadiran: ' . $statusKehadiran;
        }
        if ($tanggalDari !== null) {
            $bagianFilter[] = 'Daftar Dari: ' . Carbon::parse($tanggalDari)->translatedFormat('d M Y');
        }
        if ($tanggalSampai !== null) {
            $bagianFilter[] = 'Daftar Sampai: ' . Carbon::parse($tanggalSampai)->translatedFormat('d M Y');
        }
        if ($search !== '') {
            $bagianFilter[] = 'Cari: "' . $search . '"';
        }
        $filterAktif = !empty($bagianFilter) ? implode(' | ', $bagianFilter) : 'Semua Data';

        $kop = $this->dataKop();

        return view('admin.laporan.pendaftar', compact(
            'kop',
            'pendaftar',
            'daftarKegiatan',
            'kegiatanId',
            'kegiatanTerpilih',
            'statusKehadiran',
            'tanggalDari',
            'tanggalSampai',
            'search',
            'totalPendaftar',
            'jumlahHadir',
            'tidakHadir',
            'belumDicatat',
            'jumlahBeregu',
            'jumlahIndividu',
            'filterAktif'
        ));
    }

    /**
     * Laporan 4 — Dokumentasi per Kegiatan.
     * Aturan tahun: prioritaskan dokumentasi.tahun -> fallback YEAR(tanggal) -> "Tanpa Tahun".
     * Rekap kegiatan dikelompokkan berdasarkan kegiatan_id.
     */
    public function dokumentasi(Request $request)
    {
        $tahunRaw = trim((string) $request->query('tahun', ''));
        $tahun = ($tahunRaw === 'tanpa_tahun')
            ? 'tanpa_tahun'
            : (($tahunRaw !== '' && ctype_digit($tahunRaw)) ? (int) $tahunRaw : null);

        $kegiatanIdRaw = trim((string) $request->query('kegiatan_id', ''));
        $kegiatanId = ($kegiatanIdRaw === 'umum')
            ? 'umum'
            : (($kegiatanIdRaw !== '' && ctype_digit($kegiatanIdRaw)) ? (int) $kegiatanIdRaw : null);

        $daftarKegiatan = Kegiatan::withCount('dokumentasi')
            ->orderBy('nama')
            ->get(['id', 'nama', 'tanggal']);

        $semuaDok = Dokumentasi::with('kegiatan')->get();
        $daftarTahun = $semuaDok
            ->map(fn ($d) => $this->resolveTahunDokumentasi($d))
            ->filter(fn ($t) => is_int($t))
            ->unique()
            ->sortDesc()
            ->values();
        $adaTanpaTahun = $semuaDok->contains(fn ($d) => $this->resolveTahunDokumentasi($d) === null);

        $query = Dokumentasi::with('kegiatan');

        if ($tahun === 'tanpa_tahun') {
            $query->whereNull('tahun')->whereNull('tanggal');
        } elseif (is_int($tahun)) {
            $query->where(function ($q) use ($tahun) {
                $q->where('tahun', $tahun)
                    ->orWhere(function ($q2) use ($tahun) {
                        $q2->whereNull('tahun')->whereYear('tanggal', $tahun);
                    });
            });
        }

        if ($kegiatanId === 'umum') {
            $query->whereNull('kegiatan_id');
        } elseif (is_int($kegiatanId)) {
            $query->where('kegiatan_id', $kegiatanId);
        }

        $dokumentasi = $query->orderByDesc('tanggal')->orderByDesc('id')->get();

        $totalDokumentasi = $dokumentasi->count();
        $terkaitKegiatan  = $dokumentasi->whereNotNull('kegiatan_id')->count();
        $galeriUmum       = $totalDokumentasi - $terkaitKegiatan;

        $rekapTahun = $dokumentasi
            ->groupBy(function ($d) {
                $th = $this->resolveTahunDokumentasi($d);
                return $th !== null ? (string) $th : 'Tanpa Tahun';
            })
            ->sortKeysDesc()
            ->map(fn ($items, $labelTahun) => [
                'tahun'   => $labelTahun,
                'terkait' => $items->whereNotNull('kegiatan_id')->count(),
                'umum'    => $items->whereNull('kegiatan_id')->count(),
                'total'   => $items->count(),
            ])
            ->values();

        // Pengelompokan memakai kegiatan_id (bukan hanya nama) agar kegiatan bernama sama tidak tergabung
        $rekapKegiatan = $dokumentasi
            ->groupBy(fn ($d) => $d->kegiatan_id !== null ? 'keg_' . $d->kegiatan_id : 'umum')
            ->map(function ($items, $groupKey) {
                $first = $items->first();
                return [
                    'group_key'     => $groupKey,
                    'kegiatan_id'   => $first->kegiatan_id,
                    'nama_kegiatan' => $first->kegiatan?->nama ?? 'Galeri Umum (Tanpa Kegiatan)',
                    'tanggal'       => $first->kegiatan?->tanggal?->translatedFormat('d M Y'),
                    'total'         => $items->count(),
                ];
            })
            ->sortByDesc('total')
            ->values();

        $kegiatanTanpaDokumentasi = $daftarKegiatan->where('dokumentasi_count', 0)->values();

        $bagianFilter = [];
        if ($tahun === 'tanpa_tahun') {
            $bagianFilter[] = 'Tahun: Tanpa Tahun';
        } elseif (is_int($tahun)) {
            $bagianFilter[] = 'Tahun: ' . $tahun;
        }
        if ($kegiatanId === 'umum') {
            $bagianFilter[] = 'Kegiatan: Galeri Umum';
        } elseif (is_int($kegiatanId)) {
            $kegObj = $daftarKegiatan->firstWhere('id', $kegiatanId);
            $bagianFilter[] = 'Kegiatan: ' . ($kegObj?->nama ?? '#' . $kegiatanId);
        }
        $filterAktif = !empty($bagianFilter) ? implode(' | ', $bagianFilter) : 'Semua Data';

        $kop = $this->dataKop();

        return view('admin.laporan.dokumentasi', compact(
            'kop',
            'dokumentasi',
            'daftarTahun',
            'adaTanpaTahun',
            'daftarKegiatan',
            'tahun',
            'kegiatanId',
            'totalDokumentasi',
            'terkaitKegiatan',
            'galeriUmum',
            'rekapTahun',
            'rekapKegiatan',
            'kegiatanTanpaDokumentasi',
            'filterAktif'
        ));
    }

    /**
     * Laporan 5 — Rekapitulasi Tahunan (pisahkan Kondisi Terkini vs Data Historis).
     */
    public function tahunan(Request $request)
    {
        $tahunKegiatan = Kegiatan::selectRaw('DISTINCT YEAR(tanggal) as thn')->pluck('thn');
        $tahunDok = Dokumentasi::all()
            ->map(fn ($d) => $this->resolveTahunDokumentasi($d))
            ->filter(fn ($t) => is_int($t));
        $tahunPendaftar = PendaftarKegiatan::selectRaw('DISTINCT YEAR(created_at) as thn')->pluck('thn');

        $daftarTahun = $tahunKegiatan
            ->merge($tahunDok)
            ->merge($tahunPendaftar)
            ->push((int) now()->year)
            ->map(fn ($t) => (int) $t)
            ->unique()
            ->sortDesc()
            ->values();

        $tahunRaw = trim((string) $request->query('tahun', ''));
        $tahun = ($tahunRaw !== '' && ctype_digit($tahunRaw))
            ? (int) $tahunRaw
            : (int) $daftarTahun->first();

        // A. Kondisi Terkini (snapshot per tanggal cetak)
        $anggotaTotal         = Anggota::count();
        $anggotaAktif         = Anggota::where('status', 'Aktif')->count();
        $anggotaTidakAktif    = Anggota::where('status', 'Tidak Aktif')->count();
        $pendaftaranDibukaNow = Kegiatan::pendaftaranDibuka()->count();

        // B. Data Historis Tahun Terpilih
        $kegiatanTahun = Kegiatan::withCount([
            'dokumentasi',
            'pendaftar',
            'pendaftar as jumlah_hadir' => fn ($q) => $q->where('status_kehadiran', PendaftarKegiatan::STATUS_HADIR),
        ])
            ->whereYear('tanggal', $tahun)
            ->orderBy('tanggal')
            ->get();

        $totalKegiatanTahun    = $kegiatanTahun->count();
        $totalPendaftarTahun   = (int) $kegiatanTahun->sum('pendaftar_count');
        $totalHadirTahun       = (int) $kegiatanTahun->sum('jumlah_hadir');
        $totalPesertaLamaTahun = (int) $kegiatanTahun->whereNotNull('peserta')->sum('peserta');

        $kegiatanTahun->each(function ($k) use ($totalPendaftarTahun) {
            $k->proporsi_pendaftar = $totalPendaftarTahun > 0
                ? round(($k->pendaftar_count / $totalPendaftarTahun) * 100, 1)
                : 0;
        });

        $dokTahunQuery = Dokumentasi::where(function ($q) use ($tahun) {
            $q->where('tahun', $tahun)
                ->orWhere(function ($q2) use ($tahun) {
                    $q2->whereNull('tahun')->whereYear('tanggal', $tahun);
                });
        });
        $dokTahunTotal   = (clone $dokTahunQuery)->count();
        $dokTahunTerkait = (clone $dokTahunQuery)->whereNotNull('kegiatan_id')->count();
        $dokTahunUmum    = $dokTahunTotal - $dokTahunTerkait;

        $filterAktif = 'Tahun: ' . $tahun;
        $kop = $this->dataKop();

        return view('admin.laporan.tahunan', compact(
            'kop',
            'daftarTahun',
            'tahun',
            'anggotaTotal',
            'anggotaAktif',
            'anggotaTidakAktif',
            'pendaftaranDibukaNow',
            'kegiatanTahun',
            'totalKegiatanTahun',
            'totalPendaftarTahun',
            'totalHadirTahun',
            'totalPesertaLamaTahun',
            'dokTahunTotal',
            'dokTahunTerkait',
            'dokTahunUmum',
            'filterAktif'
        ));
    }

    /**
     * Prioritaskan kolom dokumentasi.tahun, fallback ke YEAR(tanggal), selain itu null.
     */
    protected function resolveTahunDokumentasi(Dokumentasi $dok): ?int
    {
        if ($dok->tahun !== null) {
            return (int) $dok->tahun;
        }
        if ($dok->tanggal !== null) {
            return (int) $dok->tanggal->year;
        }
        return null;
    }

    protected function parseDateOrNull(mixed $value): ?string
    {
        $raw = trim((string) ($value ?? ''));
        if ($raw === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) {
            return null;
        }
        try {
            return Carbon::createFromFormat('Y-m-d', $raw)->toDateString();
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Data kop resmi instansi yang diambil dari tabel pengaturan.
     */
    protected function dataKop(): array
    {
        $pengaturan = Pengaturan::whereIn('key', [
            'logo',
            'alamat',
            'telepon',
            'email',
        ])->pluck('value', 'key')->toArray();

        return [
            'logo'    => $pengaturan['logo'] ?? null,
            'alamat'  => $pengaturan['alamat'] ?? null,
            'telepon' => $pengaturan['telepon'] ?? null,
            'email'   => $pengaturan['email'] ?? null,
        ];
    }
}
