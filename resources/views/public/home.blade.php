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

    .layanan-section {
        padding: 80px 0 90px;
        position: relative;
        min-height: 100vh;
        display: flex;
        align-items: center;
        background: linear-gradient(160deg, #eef2f7 0%, #dce3ed 30%, #e8edf5 60%, #d5dee8 100%);
    }
    .layanan-section::after {
        content: '';
        position: absolute; top: 0; left: 0; right: 0; bottom: 0;
        background-image: 
            radial-gradient(circle at 10% 20%, rgba(15,59,94,0.06) 0%, transparent 40%),
            radial-gradient(circle at 90% 80%, rgba(234,179,8,0.08) 0%, transparent 35%),
            radial-gradient(circle at 50% 50%, rgba(15,59,94,0.03) 0%, transparent 50%),
            repeating-linear-gradient(45deg, transparent, transparent 30px, rgba(15,59,94,0.035) 30px, rgba(15,59,94,0.035) 31px),
            repeating-linear-gradient(-45deg, transparent, transparent 30px, rgba(234,179,8,0.025) 30px, rgba(234,179,8,0.025) 31px);
        background-size: auto, auto, auto, 60px 60px, 60px 60px;
        pointer-events: none; z-index: 0;
    }
    .layanan-section::before {
        content: '';
        position: absolute; top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(1px);
        -webkit-backdrop-filter: blur(1px);
        z-index: 0;
    }
    .layanan-section .container { position: relative; z-index: 1; width: 100%; }
    .section-header { text-align: center; margin-bottom: 50px; position: relative; }
    .section-header .header-line {
        width: 80px; height: 4px;
        background: linear-gradient(90deg, #eab308, #f59e0b);
        border-radius: 4px; margin: 0 auto 18px; position: relative;
    }
    .section-header .header-line::after {
        content: '';
        position: absolute; top: -3px; left: 50%; transform: translateX(-50%);
        width: 20px; height: 10px; background: rgba(234,179,8,0.2);
        border-radius: 50%; filter: blur(6px);
    }
    .section-header .header-icon {
        display: inline-flex; align-items: center; justify-content: center;
        width: 70px; height: 70px;
        background: linear-gradient(135deg, #0f3b5e, #1a5a7a);
        border-radius: 50%; margin-bottom: 12px;
        box-shadow: 0 8px 30px rgba(15,59,94,0.2);
        position: relative;
    }
    .section-header .header-icon i { font-size: 30px; color: #eab308; }
    .section-header .header-icon::after {
        content: '';
        position: absolute; top: -4px; left: -4px; right: -4px; bottom: -4px;
        border-radius: 50%; border: 2px solid rgba(234,179,8,0.15);
        animation: pulse-ring 2s ease-in-out infinite;
    }
    @keyframes pulse-ring {
        0% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.08); opacity: 0.5; }
        100% { transform: scale(1); opacity: 1; }
    }
    .section-header h2 { font-size: 36px; font-weight: 800; color: #0f3b5e; letter-spacing: -0.5px; margin-bottom: 4px; }
    .section-header h2 span { color: #eab308; }
    .section-header .subtitle { font-size: 16px; color: #64748b; font-weight: 400; letter-spacing: 0.3px; }

    .layanan-grid {
        display: grid; grid-template-columns: repeat(3, 1fr);
        gap: 24px; max-width: 1100px; margin: 0 auto;
    }
    .layanan-card {
        background: rgba(255,255,255,0.88);
        backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
        border-radius: 16px; padding: 30px 24px 24px;
        text-align: center;
        box-shadow: 0 4px 25px rgba(0,0,0,0.06);
        border: 1px solid rgba(255,255,255,0.6);
        transition: all 0.4s cubic-bezier(0.34,1.56,0.64,1);
        cursor: pointer; position: relative; overflow: hidden;
        display: flex; flex-direction: column; align-items: center;
        min-height: 260px;
    }
    .layanan-card::after {
        content: '';
        position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
        background: radial-gradient(circle at center, rgba(234,179,8,0.08), transparent 60%);
        opacity: 0; transition: opacity 0.6s ease; pointer-events: none;
    }
    .layanan-card:hover::after { opacity: 1; }
    .layanan-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 45px rgba(15,59,94,0.12);
        border-color: rgba(15,59,94,0.15);
        background: rgba(255,255,255,0.95);
    }
    .layanan-card .layanan-icon {
        width: 64px; height: 64px; border-radius: 50%;
        background: linear-gradient(135deg, #0f3b5e, #1a5a7a);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 14px; font-size: 26px; color: #fff;
        transition: all 0.4s ease; flex-shrink: 0;
        box-shadow: 0 4px 15px rgba(15,59,94,0.15);
    }
    .layanan-card:hover .layanan-icon {
        background: #eab308; transform: scale(1.05) rotate(-5deg);
        box-shadow: 0 6px 25px rgba(234,179,8,0.3);
    }
    .layanan-card h3 { font-size: 17px; font-weight: 700; color: #0f3b5e; margin-bottom: 2px; }
    .layanan-card .layanan-sub { font-size: 11px; color: #94a3b8; font-weight: 500; margin-bottom: 6px; letter-spacing: 0.5px; text-transform: uppercase; }
    .layanan-card .layanan-desc { font-size: 13px; color: #64748b; line-height: 1.5; margin-bottom: 16px; flex: 1; }
    .btn-layanan {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 8px 22px; background: #0f3b5e; color: #fff;
        border-radius: 8px; font-weight: 600; font-size: 13px;
        text-decoration: none; transition: all 0.3s; margin-top: auto;
    }
    .btn-layanan:hover { background: #eab308; color: #0f3b5e; transform: scale(1.02); }

    @media (max-width: 992px) {
        .layanan-section { padding: 60px 0 70px; min-height: auto; }
        .section-header h2 { font-size: 30px; }
        .layanan-grid { grid-template-columns: repeat(2, 1fr); gap: 18px; padding: 0 16px; }
        .layanan-card { min-height: 230px; padding: 24px 18px 20px; }
    }
    @media (max-width: 768px) {
        .slider-btn { padding: 12px 16px; font-size: 16px; }
        .slider-btn.prev { left: 12px; }
        .slider-btn.next { right: 12px; }
        .slider-dots .dot { width: 10px; height: 10px; }
        .slider-dots { bottom: 20px; gap: 8px; }
        .layanan-section { padding: 50px 0 60px; min-height: auto; }
        .section-header { margin-bottom: 36px; }
        .section-header .header-icon { width: 56px; height: 56px; }
        .section-header .header-icon i { font-size: 24px; }
        .section-header h2 { font-size: 26px; }
        .section-header .subtitle { font-size: 14px; }
        .layanan-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; padding: 0 12px; }
        .layanan-card { min-height: 200px; padding: 20px 14px 16px; }
        .layanan-card .layanan-icon { width: 52px; height: 52px; font-size: 20px; margin-bottom: 10px; }
        .layanan-card h3 { font-size: 15px; }
        .layanan-card .layanan-desc { font-size: 12px; min-height: 30px; margin-bottom: 12px; }
        .btn-layanan { font-size: 12px; padding: 6px 16px; }
    }
    @media (max-width: 480px) {
        .slider-btn { padding: 8px 12px; font-size: 14px; }
        .slider-dots .dot { width: 8px; height: 8px; }
        .slider-dots { bottom: 15px; gap: 6px; }
        .layanan-section { padding: 40px 0 50px; min-height: auto; }
        .section-header { margin-bottom: 28px; }
        .section-header .header-icon { width: 48px; height: 48px; }
        .section-header .header-icon i { font-size: 20px; }
        .section-header .header-line { width: 60px; height: 3px; }
        .section-header h2 { font-size: 22px; }
        .section-header .subtitle { font-size: 13px; }
        .layanan-grid { grid-template-columns: 1fr; gap: 12px; padding: 0 4px; }
        .layanan-card { min-height: auto; padding: 20px 16px; border-radius: 14px; }
        .layanan-card .layanan-icon { width: 48px; height: 48px; font-size: 20px; margin-bottom: 10px; }
        .layanan-card h3 { font-size: 16px; }
        .layanan-card .layanan-sub { font-size: 10px; margin-bottom: 6px; }
        .layanan-card .layanan-desc { font-size: 12.5px; min-height: auto; margin-bottom: 14px; }
        .btn-layanan { font-size: 12px; padding: 7px 18px; gap: 6px; }
        .dokumen-section .container, .stats-section .container { padding: 0 14px; }
    }

    /* ===== DOKUMEN TERBARU ===== */
    .dokumen-section {
        padding: 60px 0 70px;
        background-color: transparent;
        background-image:
            linear-gradient(180deg, rgba(238, 242, 247, 0.88) 0%, rgba(220, 227, 237, 0.88) 100%),
            radial-gradient(circle, rgba(15, 59, 94, 0.065) 1px, transparent 1px);
        background-size: 100% 100%, 24px 24px;
    }
    .dokumen-section .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
    .dokumen-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 28px; }
    .dokumen-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }
    .dokumen-card-header {
        padding: 16px 20px;
        display: flex; align-items: center; gap: 12px;
        border-bottom: 1px solid #f1f5f9;
    }
    .dokumen-card-header .dh-icon {
        width: 40px; height: 40px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px; flex-shrink: 0;
    }
    .dokumen-card-header .dh-icon.iki { background: #dbeafe; color: #1d4ed8; }
    .dokumen-card-header .dh-icon.akip { background: #d1fae5; color: #065f46; }
    .dokumen-card-header h3 { font-size: 15px; font-weight: 700; color: #0f3b5e; margin: 0; }
    .dokumen-card-header .dh-sub { font-size: 12px; color: #94a3b8; }
    .dokumen-list { list-style: none; padding: 0; margin: 0; }
    .dokumen-list li {
        display: flex; align-items: center; gap: 12px;
        padding: 12px 20px; border-bottom: 1px solid #f8fafc;
        font-size: 13px; transition: background 0.15s;
    }
    .dokumen-list li:last-child { border-bottom: none; }
    .dokumen-list li:hover { background: #f8fafc; }
    .dokumen-list li .dl-icon { color: #94a3b8; flex-shrink: 0; }
    .dokumen-list li .dl-info { flex: 1; }
    .dokumen-list li .dl-info .dl-title { font-weight: 600; color: #1e293b; }
    .dokumen-list li .dl-info .dl-meta { font-size: 11px; color: #94a3b8; margin-top: 2px; }
    .dokumen-list li .dl-folder { font-size: 11px; background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 8px; white-space: nowrap; }
    .dokumen-empty { padding: 30px 20px; text-align: center; color: #94a3b8; font-size: 13px; }
    @media (max-width: 768px) { .dokumen-grid { grid-template-columns: 1fr; } }

    .stats-section {
        padding: 70px 0 20px;
        background-color: transparent;
        background-image:
            linear-gradient(180deg, rgba(220, 227, 237, 0.88) 0%, rgba(238, 242, 247, 0.88) 100%),
            repeating-linear-gradient(45deg, transparent 0 30px, rgba(15, 59, 94, 0.025) 30px 31px),
            radial-gradient(circle, rgba(15, 59, 94, 0.06) 1px, transparent 1px);
        background-size: 100% 100%, 60px 60px, 24px 24px;
        position: relative;
    }
    .stats-section .container { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
    .stats-header { text-align: center; margin-bottom: 40px; }
    .stats-header h2 { font-size: 28px; color: #0f3b5e; margin-bottom: 8px; font-weight: 800; }
    .stats-header h2 span { color: #eab308; }
    .stats-header .stats-sub { color: #64748b; font-size: 14px; }
    .dev-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
    }
    .dev-item {
        background: linear-gradient(160deg, #ffffff 0%, #f4f7fb 100%);
        border-radius: 18px;
        padding: 30px 20px 24px;
        text-align: center;
        border: 1px solid #e2e8f0;
        box-shadow: 0 6px 24px rgba(15,59,94,0.07);
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .dev-item:hover { transform: translateY(-5px); box-shadow: 0 12px 36px rgba(15,59,94,0.13); }
    .dev-item .dev-icon {
        width: 66px; height: 66px;
        margin: 0 auto 16px;
        border-radius: 22px;
        display: flex; align-items: center; justify-content: center;
        font-size: 26px;
        color: #ffffff;
        background: linear-gradient(135deg, #0f3b5e, #1a5a7a);
        box-shadow: 0 6px 18px rgba(15,59,94,0.25);
        transform: rotate(-4deg);
    }
    .dev-item:nth-child(2) .dev-icon { background: linear-gradient(135deg, #1a7a8a, #26a0b5); }
    .dev-item:nth-child(3) .dev-icon { background: linear-gradient(135deg, #b48b08, #eab308); }
    .dev-item:nth-child(4) .dev-icon { background: linear-gradient(135deg, #2f7d4f, #3fa66a); }
    .dev-item .dev-value {
        font-size: 34px;
        font-weight: 900;
        color: #0f3b5e;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
    }
    .dev-item .dev-label {
        margin-top: 8px;
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
    }
    @media (max-width: 768px) {
        .dev-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
        .dev-item { padding: 22px 14px 18px; }
        .dev-item .dev-value { font-size: 26px; }
    }
    @media (max-width: 480px) {
        .stats-section { padding: 40px 0 10px; }
        .stats-header h2 { font-size: 22px; }
        .dev-item .dev-icon { width: 52px; height: 52px; font-size: 20px; border-radius: 16px; }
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

<!-- STATISTIK PERKEMBANGAN -->
<section class="stats-section">
    <div class="container">
        <div class="stats-header">
            <h2>Perkembangan <span>Kinerja</span> Dinas Pariwisata</h2>
            <div class="stats-sub">Pantau perkembangan dan capaian kinerja secara transparan</div>
        </div>
        <div class="dev-grid">
            <div class="dev-item">
                <div class="dev-icon"><i class="fas fa-envelope-open-text"></i></div>
                <div class="dev-value">{{ number_format($total_surat) }}</div>
                <div class="dev-label">Surat Masuk</div>
            </div>
            <div class="dev-item">
                <div class="dev-icon"><i class="fas fa-clipboard-check"></i></div>
                <div class="dev-value">{{ number_format($total_akip) }}</div>
                <div class="dev-label">Dokumen AKIP</div>
            </div>
            <div class="dev-item">
                <div class="dev-icon"><i class="fas fa-user-check"></i></div>
                <div class="dev-value">{{ number_format($total_iki) }}</div>
                <div class="dev-label">Dokumen IKI</div>
            </div>
            <div class="dev-item">
                <div class="dev-icon"><i class="fas fa-chart-pie"></i></div>
                <div class="dev-value">{{ number_format($total_monev) }}</div>
                <div class="dev-label">Monev Bulanan</div>
            </div>
        </div>
    </div>
</section>

<!-- LAYANAN -->
<section class="layanan-section">
    <div class="container">
        <div class="section-header">
            <div class="header-icon">
                <i class="fas fa-th-large"></i>
            </div>
            <div class="header-line"></div>
            <h2>Layanan <span>Kami</span></h2>
            <p class="subtitle">Akses cepat berbagai layanan informasi dan monitoring kinerja</p>
        </div>

        <div class="layanan-grid">
            <div class="layanan-card" onclick="window.location.href='{{ route('surat.create') }}'">
                <div class="layanan-icon"><i class="fas fa-envelope"></i></div>
                <h3>Persuratan WFH</h3>
                <p class="layanan-sub">Work From Home</p>
                <p class="layanan-desc">Kirim surat dan masukan secara digital</p>
                <a href="{{ route('surat.create') }}" class="btn-layanan"><i class="fas fa-paper-plane"></i> Kirim</a>
            </div>

            <div class="layanan-card" onclick="window.location.href='{{ route('iku.public') }}'">
                <div class="layanan-icon"><i class="fas fa-chart-line"></i></div>
                <h3>IKU</h3>
                <p class="layanan-sub">Indikator Kinerja Utama</p>
                <p class="layanan-desc">Monitoring capaian kinerja utama dinas</p>
                <a href="{{ route('iku.public') }}" class="btn-layanan"><i class="fas fa-eye"></i> Lihat</a>
            </div>

            <div class="layanan-card" onclick="window.location.href='{{ route('akip.public') }}'">
                <div class="layanan-icon"><i class="fas fa-clipboard-check"></i></div>
                <h3>AKIP</h3>
                <p class="layanan-sub">Akuntabilitas Kinerja</p>
                <p class="layanan-desc">Laporan akuntabilitas kinerja instansi</p>
                <a href="{{ route('akip.public') }}" class="btn-layanan"><i class="fas fa-eye"></i> Lihat</a>
            </div>

            <div class="layanan-card" onclick="window.location.href='{{ route('iki.public') }}'">
                <div class="layanan-icon"><i class="fas fa-user-check"></i></div>
                <h3>IKI</h3>
                <p class="layanan-sub">Indikator Kinerja Individu</p>
                <p class="layanan-desc">Penilaian kinerja pegawai individu</p>
                <a href="{{ route('iki.public') }}" class="btn-layanan"><i class="fas fa-eye"></i> Lihat</a>
            </div>

            <div class="layanan-card" onclick="window.location.href='{{ route('capaian.public') }}'">
                <div class="layanan-icon"><i class="fas fa-flag-checkered"></i></div>
                <h3>Capaian Program</h3>
                <p class="layanan-sub">Evaluasi Program</p>
                <p class="layanan-desc">Laporan capaian kinerja program dinas</p>
                <a href="{{ route('capaian.public') }}" class="btn-layanan"><i class="fas fa-eye"></i> Lihat</a>
            </div>

            <div class="layanan-card" onclick="window.location.href='{{ route('monev.public') }}'">
                <div class="layanan-icon"><i class="fas fa-chart-pie"></i></div>
                <h3>Monev</h3>
                <p class="layanan-sub">Monitoring & Evaluasi</p>
                <p class="layanan-desc">Monitoring dan evaluasi kinerja program</p>
                <a href="{{ route('monev.public') }}" class="btn-layanan"><i class="fas fa-eye"></i> Lihat</a>
            </div>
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

    if (totalSlides === 0) return;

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
});
</script>
@endsection
