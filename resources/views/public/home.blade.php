@extends('layouts.app')

@section('title', 'Home - CEKIDOT')

@section('styles')
<style>
    html, body { margin: 0; padding: 0; width: 100%; overflow-x: hidden; }
    .slider-section {
        position: relative;
        width: 100%;
        height: auto;
        overflow: hidden;
        background: #0b2d49;
        margin: 0;
        padding: 0;
    }
    .slider-container {
        width: 100%;
        height: auto;
        position: relative;
        overflow: hidden;
        transition: height 0.55s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .slide {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: auto;
        display: flex;
        align-items: flex-start;
        justify-content: center;
        background: #0b2d49;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: scale(1.015);
        transition: opacity 0.72s cubic-bezier(0.22, 1, 0.36, 1),
                    transform 0.82s cubic-bezier(0.22, 1, 0.36, 1),
                    visibility 0.72s;
        z-index: 1;
        will-change: opacity, transform;
    }
    .slide.is-entering-next {
        visibility: visible;
        opacity: 0;
        transform: translateX(3.5%) scale(1.015);
        z-index: 3;
        transition: none;
    }
    .slide.is-entering-prev {
        visibility: visible;
        opacity: 0;
        transform: translateX(-3.5%) scale(1.015);
        z-index: 3;
        transition: none;
    }
    .slide.is-leaving {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        opacity: 0;
        visibility: visible;
        pointer-events: none;
        z-index: 2;
    }
    .slide.is-leaving-next {
        transform: translateX(-3%) scale(0.99);
    }
    .slide.is-leaving-prev {
        transform: translateX(3%) scale(0.99);
    }
    .slide.active {
        position: relative;
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateX(0) scale(1);
        z-index: 3;
    }
    .slide-main {
        width: 100%; height: auto; max-width: 100%; max-height: none;
        object-fit: contain; display: block;
    }

    /* Tombol kiri kanan slider disembunyikan saat kursor tidak berada di atas slider */
    .slider-btn {
        position: absolute;
        top: 50%;
        width: 46px;
        height: 46px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(9, 36, 59, 0.62);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.28);
        cursor: pointer;
        font-size: 17px;
        border-radius: 50%;
        z-index: 10;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.24s ease,
                    transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                    background-color 0.2s ease,
                    border-color 0.2s ease,
                    color 0.2s ease,
                    visibility 0.24s;
    }
    .slider-btn.prev {
        left: 22px;
        transform: translateY(-50%) translateX(-14px);
    }
    .slider-btn.next {
        right: 22px;
        transform: translateY(-50%) translateX(14px);
    }
    .slider-section:hover .slider-btn,
    .slider-section:focus-within .slider-btn {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transform: translateY(-50%) translateX(0);
    }
    .slider-btn:hover {
        background: #eab308;
        color: #0b2c47;
        border-color: #fde047;
        transform: translateY(-50%) scale(1.08);
    }

    @media (hover: none) {
        .slider-btn {
            display: none !important;
        }
    }

    .slider-dots {
        position: absolute; bottom: 26px; left: 50%; transform: translateX(-50%);
        display: flex; align-items: center; gap: 8px; z-index: 10;
        padding: 6px 12px;
        border-radius: 999px;
        background: rgba(9, 36, 59, 0.42);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
    }
    .slider-dots .dot {
        width: 9px; height: 9px; border-radius: 999px;
        background: rgba(255,255,255,0.48); cursor: pointer;
        transition: width 0.32s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.25s ease;
    }
    .slider-dots .dot.active {
        width: 26px;
        background: #eab308;
    }
    .slider-dots .dot:hover { background: rgba(255,255,255,0.88); }

    .slider-progress-track {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 3px;
        background: rgba(255, 255, 255, 0.14);
        z-index: 10;
        pointer-events: none;
    }
    .slider-progress-fill {
        height: 100%;
        width: 0%;
        background: linear-gradient(90deg, #eab308, #fde047);
        transition: width 0.1s linear;
    }

    @media (prefers-reduced-motion: reduce) {
        .slide,
        .slider-btn,
        .slider-dots .dot {
            transition: none !important;
        }
    }

    /* ===== LAYANAN PORTAL — EDITORIAL INSTITUTIONAL LEDGER ===== */
    .services-section {
        position: relative;
        padding: 58px 0 70px;
        background-color: #f4f7fb;
        background-image:
            radial-gradient(ellipse 70% 50% at 10% 0%, rgba(15, 59, 94, 0.045), transparent 65%),
            radial-gradient(ellipse 60% 45% at 92% 95%, rgba(234, 179, 8, 0.055), transparent 60%),
            radial-gradient(circle, rgba(15, 59, 94, 0.05) 0.9px, transparent 1px);
        background-size: 100% 100%, 100% 100%, 24px 24px;
        border-top: 1px solid #dbe2ea;
    }
    .home-shell {
        max-width: 1220px;
        margin: 0 auto;
        padding: 0 24px;
    }

    .home-reveal {
        opacity: 1;
        transform: translateY(0);
        transition: opacity 0.52s cubic-bezier(0.22, 1, 0.36, 1), transform 0.52s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .js-ready .home-reveal {
        opacity: 0;
        transform: translateY(16px);
    }
    .js-ready .home-reveal.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    .services-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 30px;
        padding-left: 16px;
        border-left: 4px solid #eab308;
    }
    .services-header h2 {
        font-size: clamp(24px, 2.8vw, 31px);
        font-weight: 800;
        color: #0f3b5e;
        letter-spacing: -0.025em;
        line-height: 1.18;
        margin: 0 0 6px;
    }
    .services-header p {
        font-size: 14.5px;
        color: #475569;
        margin: 0;
        max-width: 660px;
        line-height: 1.58;
    }
    .services-agency-note {
        font-size: 12.5px;
        font-weight: 600;
        color: #0f3b5e;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 7px 14px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }
    .services-agency-note i { color: #ca8a04; }

    /* Baris 1: 2 Panel Utama Asimetris */
    .services-featured-row {
        display: grid;
        grid-template-columns: 1.18fr 1fr;
        gap: 18px;
        margin-bottom: 18px;
    }
    .svc-feature {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 28px 30px;
        border-radius: 14px;
        text-decoration: none;
        position: relative;
        overflow: hidden;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                    box-shadow 0.28s ease,
                    border-color 0.24s ease;
    }
    .svc-feature:hover {
        transform: translateY(-4px);
    }
    .svc-feature-light {
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-top: 4px solid #0f3b5e;
        color: #1e293b;
        box-shadow: 0 4px 16px rgba(15, 59, 94, 0.04);
    }
    .svc-feature-light:hover {
        border-color: #0f3b5e;
        box-shadow: 0 14px 32px rgba(15, 59, 94, 0.10);
    }
    .svc-feature-navy {
        background: linear-gradient(150deg, #0f3b5e 0%, #09253d 100%);
        border: 1px solid #0f3b5e;
        color: #ffffff;
        box-shadow: 0 10px 26px rgba(15, 59, 94, 0.18);
    }
    .svc-feature-navy::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #eab308 0%, #fde047 60%, transparent 100%);
    }
    .svc-feature-navy:hover {
        box-shadow: 0 16px 36px rgba(15, 59, 94, 0.28);
    }

    .svc-feature-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }
    .svc-icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
        transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.24s ease;
    }
    .svc-feature:hover .svc-icon-box,
    .svc-ledger-item:hover .svc-icon-soft {
        transform: translateY(-2px) scale(1.06);
    }
    .svc-icon-navy {
        background: #eef4f8;
        color: #0f3b5e;
        border: 1px solid #cbd5e1;
    }
    .svc-feature-light:hover .svc-icon-navy {
        background: #0f3b5e;
        color: #eab308;
        border-color: #0f3b5e;
    }
    .svc-icon-gold {
        background: #eab308;
        color: #0a2a44;
    }
    .svc-feature-navy:hover .svc-icon-gold {
        background: #fde047;
    }

    .svc-scope-chip {
        font-size: 12px;
        font-weight: 600;
        padding: 4px 11px;
        border-radius: 7px;
    }
    .svc-scope-chip.light {
        background: #f1f5f9;
        color: #1e293b;
        border: 1px solid #e2e8f0;
    }
    .svc-scope-chip.dark {
        background: rgba(255, 255, 255, 0.12);
        color: #fef08a;
        border: 1px solid rgba(254, 240, 138, 0.28);
    }

    .svc-feature h3 {
        font-size: 20.5px;
        font-weight: 800;
        margin: 0 0 8px;
        letter-spacing: -0.015em;
    }
    .svc-feature-light h3 { color: #0f3b5e; }
    .svc-feature-navy h3 { color: #ffffff; }
    .svc-feature p {
        font-size: 14px;
        line-height: 1.62;
        margin: 0 0 20px;
    }
    .svc-feature-light p { color: #475569; }
    .svc-feature-navy p { color: #e2e8f0; }

    .svc-action-pill {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        font-size: 13.5px;
        font-weight: 700;
        padding: 10px 18px;
        border-radius: 8px;
        width: fit-content;
        transition: background-color 0.22s ease, transform 0.22s ease;
    }
    .svc-action-pill i {
        font-size: 12px;
        transition: transform 0.22s ease;
    }
    .svc-feature:hover .svc-action-pill i {
        transform: translateX(3px);
    }
    .svc-action-pill.navy {
        background: #0f3b5e;
        color: #ffffff;
    }
    .svc-feature-light:hover .svc-action-pill.navy {
        background: #0a2a44;
    }
    .svc-action-pill.gold {
        background: #eab308;
        color: #0a2a44;
    }
    .svc-feature-navy:hover .svc-action-pill.gold {
        background: #fde047;
    }

    /* Baris 2: 4-Column Architectural Ledger Directory */
    .services-ledger-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        border: 1px solid #cbd5e1;
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
        box-shadow: 0 4px 18px rgba(15, 59, 94, 0.04);
    }
    .svc-ledger-item {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 24px 22px 22px;
        text-decoration: none;
        color: inherit;
        border-right: 1px solid #e2e8f0;
        position: relative;
        transition: background-color 0.22s ease;
    }
    .svc-ledger-item:last-child { border-right: none; }
    .svc-ledger-item::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 3.5px;
        background: #eab308;
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .svc-ledger-item:hover {
        background: #f8fafc;
    }
    .svc-ledger-item:hover::after,
    .svc-ledger-item:focus-visible::after {
        transform: scaleX(1);
    }

    .svc-ledger-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 16px;
    }
    .svc-icon-soft {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #eef4f8;
        color: #0f3b5e;
        border: 1px solid #dbe2ea;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.22s ease, color 0.22s ease;
    }
    .svc-ledger-item:hover .svc-icon-soft {
        background: #0f3b5e;
        color: #eab308;
        border-color: #0f3b5e;
    }
    .svc-period-tag {
        font-size: 11.5px;
        font-weight: 600;
        color: #334155;
        background: #f1f5f9;
        padding: 3px 9px;
        border-radius: 6px;
    }
    .svc-ledger-item h3 {
        font-size: 17px;
        font-weight: 800;
        color: #0f3b5e;
        margin: 0 0 6px;
        letter-spacing: -0.01em;
    }
    .svc-ledger-sub {
        font-size: 12px;
        font-weight: 700;
        color: #854d0e;
        background: #fef9c3;
        display: inline-block;
        padding: 2px 9px;
        border-radius: 5px;
        margin-bottom: 11px;
    }
    .svc-ledger-item p {
        font-size: 13.5px;
        color: #475569;
        line-height: 1.56;
        margin: 0 0 18px;
        flex: 1;
    }
    .svc-ledger-cta {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f3b5e;
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }
    .svc-ledger-cta i {
        font-size: 12px;
        transition: transform 0.22s ease;
    }
    .svc-ledger-item:hover .svc-ledger-cta i {
        transform: translateX(4px);
    }

    .home-shell a:focus-visible {
        outline: 2px solid #0f3b5e;
        outline-offset: 2px;
    }
    .svc-feature-navy:focus-visible {
        outline-color: #eab308;
    }

    @media (max-width: 1024px) {
        .services-featured-row { grid-template-columns: 1fr; }
        .services-ledger-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        .svc-ledger-item:nth-child(2) { border-right: none; }
        .svc-ledger-item:nth-child(1),
        .svc-ledger-item:nth-child(2) { border-bottom: 1px solid #e2e8f0; }
    }

    @media (max-width: 768px) {
        .slider-btn { padding: 12px 16px; font-size: 16px; }
        .slider-btn.prev { left: 12px; }
        .slider-btn.next { right: 12px; }
        .slider-dots .dot { width: 10px; height: 10px; }
        .slider-dots { bottom: 20px; gap: 8px; }
        .services-section { padding: 42px 0 54px; }
    }

    @media (max-width: 640px) {
        .home-shell { padding: 0 16px; }
        .slider-btn { padding: 8px 12px; font-size: 14px; }
        .slider-dots .dot { width: 8px; height: 8px; }
        .slider-dots { bottom: 15px; gap: 6px; }
        .services-ledger-grid { grid-template-columns: 1fr; }
        .svc-ledger-item { border-right: none; border-bottom: 1px solid #e2e8f0; }
        .svc-ledger-item:last-child { border-bottom: none; }
        .svc-feature { padding: 22px 20px; }
    }

    @media (prefers-reduced-motion: reduce) {
        .home-reveal,
        .svc-feature,
        .svc-icon-box,
        .svc-icon-soft,
        .svc-ledger-item::after,
        .svc-action-pill i,
        .svc-ledger-cta i {
            transition: none !important;
            transform: none !important;
            opacity: 1 !important;
        }
    }
</style>
@endsection

@section('content')
@php
    $resolvedSlides = $slides->map(fn ($slide) => [
        'url' => $slide->resolveImageUrl(),
        'judul' => $slide->judul,
    ])->filter(fn ($item) => ! empty($item['url']))->values();

    if ($resolvedSlides->isEmpty()) {
        $resolvedSlides = collect([
            ['url' => asset('assets/img/slide-1.jpg'), 'judul' => 'Slide Utama CEKIDOT'],
            ['url' => asset('assets/img/slide-2.jpg'), 'judul' => 'Slide Informasi 2'],
            ['url' => asset('assets/img/slide-3.jpg'), 'judul' => 'Slide Informasi 3'],
        ]);
    }
@endphp
<!-- SLIDER -->
<section class="slider-section" id="homeSlider">
    <div class="slider-container" id="sliderContainer">
        @foreach($resolvedSlides as $index => $slide)
        <div class="slide {{ $index === 0 ? 'active' : '' }}" data-index="{{ $index }}">
            <img class="slide-main" src="{{ $slide['url'] }}" alt="{{ $slide['judul'] }}" onerror="this.onerror=null;this.src='{{ asset('assets/img/slide-1.jpg') }}';">
        </div>
        @endforeach
    </div>

    @if($resolvedSlides->count() > 1)
    <button class="slider-btn prev" id="prevBtn" aria-label="Slide sebelumnya"><i class="fas fa-chevron-left"></i></button>
    <button class="slider-btn next" id="nextBtn" aria-label="Slide berikutnya"><i class="fas fa-chevron-right"></i></button>

    <div class="slider-dots" id="sliderDots">
        @for($i = 0; $i < $resolvedSlides->count(); $i++)
        <span class="dot {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}"></span>
        @endfor
    </div>
    <div class="slider-progress-track" aria-hidden="true">
        <div class="slider-progress-fill" id="sliderProgressFill"></div>
    </div>
    @endif
</section>

<!-- LAYANAN PUBLIK & MONITORING KINERJA -->
<section class="services-section" id="homeServices">
    <div class="home-shell">
        <div class="services-header home-reveal">
            <div>
                <h2>Layanan Publik &amp; Monitoring Kinerja</h2>
                <p>Akses langsung layanan persuratan resmi, indikator kinerja dinas, serta dokumen akuntabilitas kinerja Provinsi Sulawesi Tengah.</p>
            </div>
            <span class="services-agency-note">
                <i class="fas fa-landmark" aria-hidden="true"></i>
                Dinas Pariwisata Prov. Sulawesi Tengah
            </span>
        </div>

        <div class="services-featured-row">
            <a href="{{ route('iku.public', [], false) }}" class="svc-feature svc-feature-light home-reveal">
                <div>
                    <div class="svc-feature-top">
                        <span class="svc-icon-box svc-icon-navy"><i class="fas fa-chart-line" aria-hidden="true"></i></span>
                        <span class="svc-scope-chip light">Makan Minum, Wisatawan, Ekraf</span>
                    </div>
                    <h3>Indikator Kinerja Utama (IKU)</h3>
                    <p>Pantau rasio PDRB penyediaan akomodasi makan minum, pergerakan wisatawan per kabupaten/kota, dan kontribusi ekonomi kreatif daerah.</p>
                </div>
                <span class="svc-action-pill navy">
                    <span>Lihat Data IKU</span>
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </span>
            </a>

            <a href="{{ route('surat.create', [], false) }}" class="svc-feature svc-feature-navy home-reveal">
                <div>
                    <div class="svc-feature-top">
                        <span class="svc-icon-box svc-icon-gold"><i class="fas fa-paper-plane" aria-hidden="true"></i></span>
                        <span class="svc-scope-chip dark">Layanan Tamu &amp; Instansi</span>
                    </div>
                    <h3>Persuratan Digital</h3>
                    <p>Kirim surat resmi, permohonan informasi, atau lampiran berkas secara daring langsung ke Dinas Pariwisata Provinsi Sulawesi Tengah.</p>
                </div>
                <span class="svc-action-pill gold">
                    <span>Kirim Surat</span>
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </span>
            </a>
        </div>

        <div class="services-ledger-grid home-reveal">
            <a href="{{ route('akip.public', [], false) }}" class="svc-ledger-item">
                <div>
                    <div class="svc-ledger-head">
                        <span class="svc-icon-soft"><i class="fas fa-clipboard-check" aria-hidden="true"></i></span>
                        <span class="svc-period-tag">Dokumen Tahunan</span>
                    </div>
                    <h3>AKIP</h3>
                    <span class="svc-ledger-sub">Akuntabilitas Kinerja</span>
                    <p>Laporan dan dokumen akuntabilitas kinerja instansi pemerintah per tahun.</p>
                </div>
                <span class="svc-ledger-cta">Lihat <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
            </a>

            <a href="{{ route('iki.public', [], false) }}" class="svc-ledger-item">
                <div>
                    <div class="svc-ledger-head">
                        <span class="svc-icon-soft"><i class="fas fa-user-check" aria-hidden="true"></i></span>
                        <span class="svc-period-tag">Dokumen Tahunan</span>
                    </div>
                    <h3>IKI</h3>
                    <span class="svc-ledger-sub">Kinerja Individu</span>
                    <p>Penilaian dan indikator kinerja pegawai individu per bidang dan tahun.</p>
                </div>
                <span class="svc-ledger-cta">Lihat <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
            </a>

            <a href="{{ route('capaian.public', [], false) }}" class="svc-ledger-item">
                <div>
                    <div class="svc-ledger-head">
                        <span class="svc-icon-soft"><i class="fas fa-flag-checkered" aria-hidden="true"></i></span>
                        <span class="svc-period-tag">Evaluasi Program</span>
                    </div>
                    <h3>Capaian Program</h3>
                    <span class="svc-ledger-sub">Realisasi Target</span>
                    <p>Laporan capaian target, sasaran, dan indikator program strategis dinas.</p>
                </div>
                <span class="svc-ledger-cta">Lihat <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
            </a>

            <a href="{{ route('monev.public', [], false) }}" class="svc-ledger-item">
                <div>
                    <div class="svc-ledger-head">
                        <span class="svc-icon-soft"><i class="fas fa-chart-pie" aria-hidden="true"></i></span>
                        <span class="svc-period-tag">Bulanan &amp; Akumulasi</span>
                    </div>
                    <h3>Monev</h3>
                    <span class="svc-ledger-sub">Monitoring &amp; Evaluasi</span>
                    <p>Pemantauan realisasi kinerja fisik dan serapan keuangan rencana aksi.</p>
                </div>
                <span class="svc-ledger-cta">Lihat <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
            </a>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var sliderSection = document.getElementById('homeSlider');
    var slides = Array.prototype.slice.call(document.querySelectorAll('.slide'));
    var dots = Array.prototype.slice.call(document.querySelectorAll('.dot'));
    var prevBtn = document.getElementById('prevBtn');
    var nextBtn = document.getElementById('nextBtn');
    var progressFill = document.getElementById('sliderProgressFill');
    var currentIndex = 0;
    var totalSlides = slides.length;
    var intervalTime = 8000;
    var animTimer = null;
    var progressRaf = null;
    var cycleStart = 0;
    var isPaused = false;
    var isTransitioning = false;

    if (totalSlides > 0) {
        function resetProgressBar() {
            if (progressFill) {
                progressFill.style.width = '0%';
            }
            cycleStart = performance.now();
        }

        function tickProgress(now) {
            if (totalSlides <= 1) return;
            if (document.hidden || isPaused) {
                cycleStart = now - ((parseFloat(progressFill ? progressFill.style.width : '0') || 0) / 100) * intervalTime;
            } else {
                var elapsed = now - cycleStart;
                var pct = Math.min(100, (elapsed / intervalTime) * 100);
                if (progressFill) {
                    progressFill.style.width = pct + '%';
                }
                if (elapsed >= intervalTime) {
                    nextSlide();
                }
            }
            progressRaf = window.requestAnimationFrame(tickProgress);
        }

        function goToSlide(index, direction) {
            if (!slides[index] || index === currentIndex || isTransitioning) return;
            isTransitioning = true;

            var outgoing = slides[currentIndex];
            var incoming = slides[index];
            var dir = direction || (index > currentIndex ? 'next' : 'prev');
            var fromHeight = outgoing.getBoundingClientRect().height;

            if (sliderContainer && fromHeight > 0) {
                sliderContainer.style.height = fromHeight + 'px';
            }

            slides.forEach(function(slide) {
                slide.classList.remove('is-leaving', 'is-leaving-next', 'is-leaving-prev', 'is-entering-next', 'is-entering-prev');
            });

            incoming.classList.add(dir === 'prev' ? 'is-entering-prev' : 'is-entering-next');
            void incoming.offsetWidth;

            outgoing.classList.remove('active');
            outgoing.classList.add('is-leaving', dir === 'prev' ? 'is-leaving-prev' : 'is-leaving-next');

            incoming.classList.add('active');
            incoming.classList.remove('is-entering-next', 'is-entering-prev');

            if (sliderContainer && fromHeight > 0) {
                var targetHeight = incoming.getBoundingClientRect().height;
                if (targetHeight > 0) {
                    sliderContainer.style.height = targetHeight + 'px';
                }
            }

            dots.forEach(function(dot) {
                dot.classList.remove('active');
            });
            if (dots[index]) {
                dots[index].classList.add('active');
            }

            currentIndex = index;
            resetProgressBar();

            if (animTimer) clearTimeout(animTimer);
            animTimer = setTimeout(function() {
                outgoing.classList.remove('is-leaving', 'is-leaving-next', 'is-leaving-prev');
                if (sliderContainer) {
                    sliderContainer.style.height = '';
                }
                isTransitioning = false;
            }, 760);
        }

        function nextSlide() {
            var nextIndex = (currentIndex + 1) % totalSlides;
            goToSlide(nextIndex, 'next');
        }

        function prevSlide() {
            var prevIndex = (currentIndex - 1 + totalSlides) % totalSlides;
            goToSlide(prevIndex, 'prev');
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function() {
                nextSlide();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', function() {
                prevSlide();
            });
        }

        dots.forEach(function(dot, index) {
            dot.addEventListener('click', function() {
                var dir = index > currentIndex ? 'next' : 'prev';
                goToSlide(index, dir);
            });
        });

        if (sliderSection && totalSlides > 1) {
            sliderSection.addEventListener('mouseenter', function() {
                isPaused = true;
            });
            sliderSection.addEventListener('mouseleave', function() {
                isPaused = false;
            });
        }

        var sliderContainer = document.getElementById('sliderContainer');
        var touchStartX = null;
        if (sliderContainer) {
            sliderContainer.addEventListener('touchstart', function(e) {
                touchStartX = e.touches[0].clientX;
            }, { passive: true });
            sliderContainer.addEventListener('touchend', function(e) {
                if (touchStartX === null) return;
                var diff = e.changedTouches[0].clientX - touchStartX;
                touchStartX = null;
                if (Math.abs(diff) < 40) return;
                if (diff < 0) nextSlide(); else prevSlide();
            }, { passive: true });
        }

        if (totalSlides > 1) {
            resetProgressBar();
            progressRaf = window.requestAnimationFrame(tickProgress);
        }
    }

    // Animasi scroll-reveal halus (menghormati prefers-reduced-motion)
    var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!prefersReduced && 'IntersectionObserver' in window) {
        document.documentElement.classList.add('js-ready');
        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.05 });

        document.querySelectorAll('.home-reveal').forEach(function(el) {
            observer.observe(el);
        });
    }
});
</script>
@endsection
