<footer class="bg-dark text-white pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row">
            {{-- Kolom 1: Identitas --}}
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Portal Pemuda Banjarbaru</h5>
                <p class="text-white-50">Bidang Pemuda Disporabudpar Kota Banjarbaru</p>
            </div>
            
            {{-- Kolom 2: Menu Navigasi --}}
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Menu</h5>
                <ul class="list-unstyled">
                    <li class="mb-1"><a href="{{ url('/') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                    <li class="mb-1"><a href="{{ route('anggota.index') }}" class="text-white-50 text-decoration-none">Daftar Anggota</a></li>
                    <li class="mb-1"><a href="{{ route('kegiatan.index') }}" class="text-white-50 text-decoration-none">Kegiatan</a></li>
                    <li class="mb-1"><a href="{{ route('pendaftaran.index') }}" class="text-white-50 text-decoration-none">Pendaftaran</a></li>
                    <li class="mb-1"><a href="{{ route('dokumentasi.index') }}" class="text-white-50 text-decoration-none">Dokumentasi</a></li>
                    <li class="mb-1"><a href="{{ route('tentang.index') }}" class="text-white-50 text-decoration-none">Tentang</a></li>
                </ul>
            </div>
            
            {{-- Kolom 3: Kontak --}}
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Kontak</h5>
                <ul class="list-unstyled text-white-50">
                    <li class="mb-2">
                        <i class="bi bi-geo-alt me-2"></i>Jl. Pangeran Antasari No. 4, Banjarbaru, Kalsel 70712
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-telephone me-2"></i>
                        <a href="https://wa.me/6282254153789" target="_blank" class="text-white-50 text-decoration-none">
                            +62 822-5415-3789 (Fauzi Mutaqin, SH)
                        </a>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-envelope me-2"></i>
                        <a href="mailto:galeribidangpemuda@gmail.com" class="text-white-50 text-decoration-none">
                            galeribidangpemuda@gmail.com
                        </a>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-instagram me-2"></i>
                        <a href="https://instagram.com/galeri.pemuda" target="_blank" class="text-white-50 text-decoration-none">
                            @galeri.pemuda
                        </a>
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-clock me-2"></i>Jam Kerja: 08.00 - 16.30 WITA
                    </li>
                </ul>
            </div>
        </div>
        
        <hr class="border-secondary mt-4 mb-3">
        
        {{-- Copyright --}}
        <div class="text-center text-white-50 small">
            &copy; {{ date('Y') }} Bidang Pemuda Disporabudpar Kota Banjarbaru. All rights reserved.
        </div>
    </div>
</footer>