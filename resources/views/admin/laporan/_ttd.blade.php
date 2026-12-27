@php
    $tanggalCetak = now()->translatedFormat('d F Y');
    $namaAdmin = auth()->check() ? auth()->user()->name : null;
@endphp

<div class="report-signature">
    <div class="row align-items-end">
        <div class="col-6 small text-muted">
            @if ($namaAdmin)
                <div>Dicetak oleh: {{ $namaAdmin }}</div>
            @endif
        </div>
        <div class="col-6 col-md-5 ms-auto text-center">
            <div class="small mb-1">Banjarbaru, {{ $tanggalCetak }}</div>
            <div class="small mb-1">Mengetahui,</div>
            <div class="report-signature-space"></div>
            <div class="report-signature-line mx-auto" style="max-width: 240px;"></div>
            <div class="small text-muted mt-1">Jabatan / Nama Pejabat</div>
        </div>
    </div>
</div>
