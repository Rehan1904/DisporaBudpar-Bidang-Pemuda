@php
    $kopLogo = $kop['logo'] ?? null;
    $kopLogoAda = $kopLogo && \Illuminate\Support\Facades\Storage::disk('public')->exists($kopLogo);
    $waktuCetak = now()->translatedFormat('d F Y, H:i') . ' WITA';
@endphp

<div class="report-kop">
    <div class="d-flex align-items-center justify-content-center gap-3 text-center">
        @if ($kopLogoAda)
            <img src="{{ asset('storage/' . $kopLogo) }}"
                 alt="Logo Instansi"
                 class="report-kop-logo flex-shrink-0">
        @endif
        <div>
            <div class="fw-semibold text-uppercase small">Pemerintah Kota Banjarbaru</div>
            <div class="fw-bold text-uppercase" style="font-size: 1.05rem;">
                Dinas Pemuda, Olahraga, Kebudayaan, dan Pariwisata
            </div>
            <div class="fw-bold text-uppercase small">Bidang Pemuda</div>
            @if (!empty($kop['alamat']))
                <div class="text-muted small mt-1">{{ $kop['alamat'] }}</div>
            @endif
            @if (!empty($kop['telepon']) || !empty($kop['email']))
                <div class="text-muted small">
                    @if (!empty($kop['telepon']))
                        Telp/WA: {{ $kop['telepon'] }}
                    @endif
                    @if (!empty($kop['telepon']) && !empty($kop['email']))
                        &nbsp;|&nbsp;
                    @endif
                    @if (!empty($kop['email']))
                        Email: {{ $kop['email'] }}
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>

@if (!empty($judulLaporan))
    <div class="text-center mb-4">
        <h2 class="h5 fw-bold text-uppercase mb-1">{{ $judulLaporan }}</h2>
        @if (!empty($subjudul))
            <p class="text-muted small mb-1">{{ $subjudul }}</p>
        @endif
        <p class="text-muted small mb-0">
            Dicetak pada: {{ $waktuCetak }}
        </p>
        @if (!empty($filterAktif))
            <div class="small mt-2">
                <strong>Filter aktif:</strong> {{ $filterAktif }}
            </div>
        @endif
    </div>
@endif
