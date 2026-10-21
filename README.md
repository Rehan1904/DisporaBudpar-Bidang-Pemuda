# Project Structure & Setup Guide
**Portal Pemuda Banjarbaru - DisporaBudpar**

Dokumen ini berisi informasi lengkap mengenai perintah terminal (Terminal Commands) yang digunakan selama pengembangan, serta struktur direktori (Project Structure) dari aplikasi Laravel ini.

---

## 1. Terminal Commands (Perintah yang Digunakan)

Berikut adalah daftar perintah terminal yang dijalankan selama proses pengembangan, mulai dari persiapan database hingga menjalankan aplikasi.

### A. Instalasi & Persiapan Awal
*(Jalankan perintah ini sekali saja saat pertama kali melakukan *clone* atau *setup* project)*

```bash
# 1. Masuk ke direktori project
cd C:\laragon\www\DisporaBudpar

# 2. Salin file environment (jika belum ada file .env)
cp .env.example .env

# 3. Generate application key
php artisan key:generate

# 4. Pastikan database `disporabudpar` sudah dibuat di HeidiSQL/phpMyAdmin.
#    Sesuaikan DB_DATABASE, DB_USERNAME, dan DB_PASSWORD di file .env.

======================================================================================
# 5. Buat tabel database (Migration)
php artisan migrate

# 6. Isi database dengan data awal/dummy (Seeder)
php artisan db:seed

# 7. Buat symlink untuk folder storage (Agar foto hasil upload bisa diakses publik)
php artisan storage:link

# Menjalankan server bawaan Laravel
php artisan serve

# Atau jika menggunakan Virtual Host Laragon, cukup akses:
# http://disporabudpar.test

======================================================================================
# Membersihkan cache route (wajib jika ada perubahan di routes/web.php)
php artisan route:clear

# Membersihkan cache view/tampilan (wajib jika ada perubahan file .blade.php)
php artisan view:clear

# Membersihkan cache config
php artisan config:clear

# Membuat file class baru (Contoh: Controller, Model, Seeder)
php artisan make:controller NamaController
php artisan make:model NamaModel
php artisan make:seeder NamaSeeder
============================================================================================
DisporaBudpar/
│
├── app/
│   ├── Data/
│   │   └── DummyData.php              # Data statis sementara (sebelum pakai database)
│   │
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Admin/                 # --- CONTROLLER KHUSUS ADMIN ---
│   │       │   ├── AnggotaController.php
│   │       │   ├── AuthController.php
│   │       │   ├── DashboardController.php
│   │       │   ├── DokumentasiController.php
│   │       │   ├── KegiatanController.php
│   │       │   ├── PendaftaranController.php
│   │       │   └── ProfilController.php
│   │       │
│   │       ├── Controller.php         # Base Controller Laravel
│   │       ├── HomeController.php     # --- CONTROLLER PUBLIK ---
│   │       ├── AnggotaController.php
│   │       ├── DokumentasiController.php
│   │       ├── KegiatanController.php
│   │       ├── PendaftaranController.php
│   │       └── TentangController.php
│   │
│   ├── Models/                        # --- MODEL DATABASE ---
│   │   ├── Anggota.php
│   │   ├── Dokumentasi.php
│   │   ├── Kegiatan.php
│   │   ├── Pendaftaran.php
│   │   └── User.php                   # Model bawaan Laravel (untuk Admin)
│   │
│   └── Providers/
│       └── AppServiceProvider.php     # Konfigurasi locale bahasa Indonesia (Carbon)
│
├── bootstrap/
│   └── app.php                        # Konfigurasi middleware & redirect (Laravel 11+)
│
├── config/
│   └── app.php                        # Konfigurasi aplikasi (locale, timezone, dll)
│
├── database/
│   ├── migrations/                    # --- STRUKTUR TABEL DATABASE ---
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   ├── 2026_10_13_024745_create_anggota_table.php
│   │   ├── 2026_10_13_024746_create_kegiatan_table.php
│   │   ├── 2026_10_13_024747_create_dokumentasi_table.php
│   │   └── 2026_10_13_024748_create_pendaftaran_table.php
│   │
│   └── seeders/                       # --- PENGISIAN DATA AWAL ---
│       ├── DatabaseSeeder.php         # Pemanggil semua seeder
│       ├── AdminSeeder.php
│       ├── AnggotaSeeder.php
│       ├── DokumentasiSeeder.php
│       ├── KegiatanSeeder.php
│       └── PendaftaranSeeder.php
│
├── public/
│   ├── css/
│   │   ├── admin.css                  # Custom CSS untuk halaman Admin
│   │   └── public.css                 # Custom CSS untuk halaman Publik
│   ├── index.php                      # Entry point aplikasi
│   └── storage/                       # (Symlink) Akses publik ke file upload
│
├── resources/
│   └── views/                         # --- TAMPILAN (BLADE) ---
│       ├── admin/
│       │   ├── layouts/
│       │   │   └── app.blade.php      # Layout utama admin (Sidebar & Topbar)
│       │   ├── partials/
│       │   │   └── sidebar-menu.blade.php
│       │   ├── auth/
│       │   │   └── login.blade.php
│       │   ├── profil/
│       │   │   └── index.blade.php
│       │   ├── dashboard.blade.php
│       │   ├── anggota/               # Folder view CRUD Anggota
│       │   ├── kegiatan/              # Folder view CRUD Kegiatan
│       │   ├── dokumentasi/           # Folder view CRUD Dokumentasi
│       │   └── pendaftaran/           # Folder view CRUD Pendaftaran
│       │
│       ├── layouts/
│       │   └── app.blade.php          # Layout utama publik (Navbar & Footer)
│       ├── partials/
│       │   ├── footer.blade.php
│       │   └── navbar.blade.php
│       ├── public/                    # --- TAMPILAN PUBLIK ---
│       │   ├── anggota/index.blade.php
│       │   ├── dokumentasi/index.blade.php
│       │   ├── kegiatan/
│       │   │   ├── index.blade.php
│       │   │   └── show.blade.php
│       │   ├── pendaftaran/
│       │   │   ├── index.blade.php
│       │   │   └── show.blade.php
│       │   ├── home.blade.php         # Beranda
│       │   └── tentang.blade.php
│       │
│       └── welcome.blade.php          # Bawaan Laravel (Tidak dipakai)
│
├── routes/
│   ├── console.php
│   └── web.php                        # --- SEMUA RUTE URL ---
│
├── storage/
│   └── app/
│       └── public/                    # --- TEMPAT PENYIMPANAN FILE UPLOAD ---
│           ├── anggota/               # Foto anggota
│           ├── dokumentasi/           # Foto dokumentasi
│           ├── kegiatan/              # Foto kegiatan
│           └── pendaftaran/           # Foto poster pendaftaran
│
├── .env                               # (Rahasia) Konfigurasi database & environment
├── artisan                            # File command line Laravel
├── composer.json                      # Daftar dependency PHP
├── package.json                       # Daftar dependency Node/NPM
├── README.md                          # Dokumentasi utama
└── vite.config.js                     # Konfigurasi Vite (build aset)