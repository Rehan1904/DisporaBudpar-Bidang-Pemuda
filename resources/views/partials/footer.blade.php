<footer class="bg-dark text-white pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Portal Pemuda Banjarbaru</h5>
                <p class="text-white-50">Bidang Pemuda Disporabudpar Kota Banjarbaru</p>
            </div>
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Menu</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ url('/') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                    <li><a href="{{ route('anggota.index') }}" class="text-white-50 text-decoration-none">Daftar Anggota</a></li>
                    <li><a href="{{ route('kegiatan.index') }}" class="text-white-50 text-decoration-none">Kegiatan</a></li>
                    <li><a href="{{ route('pendaftaran.index') }}" class="text-white-50 text-decoration-none">Pendaftaran</a></li>
                    <li><a href="{{ route('dokumentasi.index') }}" class="text-white-50 text-decoration-none">Dokumentasi</a></li>
                    <li><a href="{{ route('tentang.index') }}" class="text-white-50 text-decoration-none">Tentang</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Kontak</h5>
                <p class="text-white-50 mb-1"><i class="bi bi-geo-alt me-2"></i>Alamat: [Alamat placeholder]</p>
                <p class="text-white-50 mb-1"><i class="bi bi-telephone me-2"></i>Telepon: [Nomor placeholder]</p>
                <p class="text-white-50 mb-1"><i class="bi bi-envelope me-2"></i>Email: [Email placeholder]</p>
            </div>
        </div>
        <hr class="border-secondary">
        <div class="text-center text-white-50 small">
            &copy; {{ date('Y') }} Bidang Pemuda Disporabudpar Kota Banjarbaru. All rights reserved.
        </div>
    </div>
</footer>