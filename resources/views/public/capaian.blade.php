@extends('layouts.app')

@section('title', 'Capaian Program - CEKIDOT')

@section('styles')
<style>
    .capaian-page {
        min-height: 100vh;
        padding-bottom: 56px;
        color: #1e293b;
        background: transparent;
    }

    /* Full-width layout shell tanpa sisi kiri-kanan kosong atau box pembungkus ganda */
    .capaian-shell {
        width: 100%;
        max-width: 100%;
        padding: 0 clamp(16px, 2.6vw, 42px);
        margin: 0 auto;
    }

    /* ===== TOP INSTITUTIONAL STRIP ===== */
    .capaian-header {
        position: relative;
        z-index: 1;
        background: #0f3b5e;
        color: #ffffff;
        padding: 32px 0 28px;
        border-bottom: 3px solid #eab308;
    }
    .capaian-header-inner {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 24px;
        flex-wrap: wrap;
    }
    .capaian-header-text {
        flex: 1;
        min-width: 280px;
    }
    .capaian-header-text h1 {
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -0.45px;
        margin: 0 0 6px;
        display: flex;
        align-items: center;
        gap: 11px;
        line-height: 1.2;
    }
    .capaian-header-text h1 i {
        color: #eab308;
        font-size: 25px;
    }
    .capaian-header-text p {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.82);
        max-width: 720px;
        line-height: 1.6;
        margin: 0;
    }

    .capaian-hero-metrics {
        display: inline-flex;
        align-items: center;
        gap: 22px;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        padding: 12px 22px;
        flex-shrink: 0;
    }
    .hero-metric-item {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        font-variant-numeric: tabular-nums;
    }
    .hero-metric-val {
        font-size: 24px;
        font-weight: 800;
        color: #eab308;
        line-height: 1.15;
    }
    .hero-metric-val.high { color: #4ade80; }
    .hero-metric-val.low { color: #fca5a5; }
    .hero-metric-lbl {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.72);
        margin-top: 2px;
        font-weight: 500;
    }
    .hero-metric-divider {
        width: 1px;
        height: 34px;
        background: rgba(255, 255, 255, 0.16);
    }

    /* ===== EDGE-TO-EDGE WORKSPACE (NO OUTER BOX) ===== */
    .capaian-workspace {
        padding-top: 22px;
    }

    .capaian-controls {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px 20px;
        flex-wrap: wrap;
        margin-bottom: 18px;
        padding: 12px 16px;
        background: rgba(255, 255, 255, 0.86);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid #dbe2ea;
        border-radius: 12px;
    }

    .filter-tahun {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        flex-wrap: wrap;
    }
    .filter-label {
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        margin-right: 4px;
    }
    .btn-tahun-nav {
        width: 34px;
        height: 34px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #0f3b5e;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 12px;
        transition: all 0.16s ease;
    }
    .btn-tahun-nav:hover:not(:disabled) {
        background: #0f3b5e;
        color: #ffffff;
        border-color: #0f3b5e;
    }
    .btn-tahun-nav:disabled {
        opacity: 0.35;
        cursor: not-allowed;
    }
    .tahun-pills {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 3px;
        flex-wrap: wrap;
    }
    .tahun-item {
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 600;
        color: #475569;
        text-decoration: none;
        transition: background-color 0.15s ease, color 0.15s ease;
        white-space: nowrap;
    }
    .tahun-item:hover {
        background: #e2e8f0;
        color: #0f3b5e;
    }
    .tahun-item.active {
        background: #0f3b5e;
        color: #ffffff;
    }
    .tahun-range-tag {
        font-size: 11px;
        color: #64748b;
        font-weight: 600;
        margin-left: 6px;
        white-space: nowrap;
    }

    .capaian-tools {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        flex: 1;
        justify-content: flex-end;
    }
    .quick-predikat-group {
        display: inline-flex;
        gap: 4px;
        flex-wrap: wrap;
    }
    .btn-quick-filter {
        padding: 6px 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        border-radius: 7px;
        font-size: 11.5px;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        font-family: inherit;
        transition: 0.15s;
    }
    .btn-quick-filter:hover {
        border-color: #0f3b5e;
        color: #0f3b5e;
    }
    .btn-quick-filter.active {
        background: #0f3b5e;
        border-color: #0f3b5e;
        color: #ffffff;
    }

    .search-input-wrap {
        position: relative;
        width: 260px;
        max-width: 100%;
    }
    .search-input-wrap i {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 12px;
    }
    .search-input-wrap input {
        width: 100%;
        padding: 7px 12px 7px 31px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 12.5px;
        font-family: inherit;
        color: #0f172a;
        background: #ffffff;
    }
    .search-input-wrap input:focus {
        outline: none;
        border-color: #0f3b5e;
        box-shadow: 0 0 0 2px rgba(15, 59, 94, 0.1);
    }

    .visible-counter {
        font-size: 12px;
        font-weight: 700;
        color: #0f3b5e;
        background: #e2e8f0;
        padding: 5px 11px;
        border-radius: 999px;
        white-space: nowrap;
    }

    .btn-print {
        padding: 6px 12px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #0f3b5e;
        cursor: pointer;
        font-family: inherit;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: 0.15s;
    }
    .btn-print:hover {
        background: #f1f5f9;
        border-color: #0f3b5e;
    }

    /* ===== FULL-WIDTH LEDGER MATRIX (ZERO HORIZONTAL SCROLL) ===== */
    .capaian-ledger {
        width: 100%;
        background: #ffffff;
        border: 1px solid #dbe2ea;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(15, 59, 94, 0.05);
    }

    .ledger-head {
        display: grid;
        grid-template-columns: 44px minmax(0, 1.9fr) minmax(155px, 0.85fr) minmax(150px, 0.8fr) minmax(175px, 0.95fr) minmax(150px, 0.85fr);
        gap: 16px;
        padding: 12px 20px;
        background: #f1f5f9;
        border-bottom: 2px solid #cbd5e1;
        font-size: 11px;
        font-weight: 700;
        color: #334155;
        text-transform: uppercase;
        letter-spacing: 0.35px;
        align-items: center;
    }
    .ledger-head .head-center { text-align: center; }

    .ledger-row {
        display: grid;
        grid-template-columns: 44px minmax(0, 1.9fr) minmax(155px, 0.85fr) minmax(150px, 0.8fr) minmax(175px, 0.95fr) minmax(150px, 0.85fr);
        gap: 16px;
        padding: 15px 20px;
        border-bottom: 1px solid #e2e8f0;
        align-items: start;
        transition: background-color 0.12s ease;
    }
    .ledger-row:hover {
        background: #fafcff;
    }
    .ledger-row:last-child {
        border-bottom: none;
    }

    .col-index {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-align: center;
        font-variant-numeric: tabular-nums;
        padding-top: 2px;
    }

    .col-program {
        min-width: 0;
    }
    .program-name {
        font-size: 14px;
        font-weight: 700;
        color: #0f3b5e;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }
    .program-meta {
        margin-top: 5px;
        display: flex;
        flex-direction: column;
        gap: 3px;
        font-size: 12px;
        color: #475569;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }
    .program-meta strong {
        color: #1e293b;
        font-weight: 600;
    }

    .mobile-field-lbl {
        display: none;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        color: #0f3b5e;
        letter-spacing: 0.3px;
        margin-bottom: 4px;
    }

    .col-target-real {
        min-width: 0;
        font-variant-numeric: tabular-nums;
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    .kv-row {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 8px;
        font-size: 12px;
        color: #475569;
    }
    .kv-row strong {
        color: #0f172a;
        font-weight: 700;
        text-align: right;
    }
    .ratio-track {
        width: 100%;
        height: 5px;
        border-radius: 4px;
        background: #e2e8f0;
        overflow: hidden;
        margin-top: 2px;
    }
    .ratio-fill {
        height: 100%;
        border-radius: 4px;
    }
    .ratio-fill.high { background: #16a34a; }
    .ratio-fill.medium { background: #d97706; }
    .ratio-fill.low { background: #dc2626; }
    .ratio-fill.zero { background: #cbd5e1; }

    .col-capaian-predikat {
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        text-align: center;
    }
    .capaian-badge {
        display: inline-block;
        padding: 3px 11px;
        border-radius: 8px;
        font-weight: 800;
        font-size: 13.5px;
        font-variant-numeric: tabular-nums;
    }
    .capaian-badge.high { background: #dcfce7; color: #15803d; }
    .capaian-badge.medium { background: #fef3c7; color: #b45309; }
    .capaian-badge.low { background: #fee2e2; color: #b91c1c; }
    .capaian-badge.zero { background: #f1f5f9; color: #64748b; }

    .predikat-badge {
        display: inline-block;
        padding: 2.5px 10px;
        border-radius: 6px;
        font-weight: 700;
        font-size: 10px;
        text-align: center;
        letter-spacing: 0.25px;
        white-space: nowrap;
    }
    .predikat-istimewa { background: #dbeafe; color: #1d4ed8; border: 1px solid #bfdbfe; }
    .predikat-baik { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .predikat-butuh { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
    .predikat-kurang { background: #ffedd5; color: #9a3412; border: 1px solid #fed7aa; }
    .predikat-sangat { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    .predikat-belum { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

    .col-meta-source {
        min-width: 0;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
        font-size: 11.5px;
    }
    .frekwensi-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 2.5px 9px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
    }
    .sumber-link,
    .sumber-doc-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3.5px 9px;
        border-radius: 6px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #0f3b5e;
        text-decoration: none;
        font-weight: 600;
        font-size: 11px;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        transition: 0.15s;
    }
    .sumber-link:hover,
    .sumber-doc-link:hover {
        background: #0f3b5e;
        color: #ffffff;
        border-color: #0f3b5e;
    }
    .sumber-plain {
        color: #475569;
        font-size: 11.5px;
        overflow-wrap: anywhere;
    }

    .col-pj {
        min-width: 0;
        font-size: 12px;
        font-weight: 600;
        color: #334155;
        line-height: 1.4;
        overflow-wrap: anywhere;
        display: flex;
        align-items: flex-start;
        gap: 6px;
    }
    .col-pj i {
        color: #0f3b5e;
        opacity: 0.7;
        margin-top: 3px;
        flex-shrink: 0;
    }

    .empty-state {
        text-align: center;
        padding: 56px 20px;
        color: #64748b;
    }
    .empty-state i {
        font-size: 44px;
        color: #cbd5e1;
        display: block;
        margin-bottom: 12px;
    }
    .empty-state h3 {
        font-size: 17px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .empty-state p {
        font-size: 13px;
        margin: 0;
    }

    .legend-bar {
        margin-top: 16px;
        padding: 12px 16px;
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid #dbe2ea;
        border-radius: 10px;
        display: flex;
        flex-wrap: wrap;
        gap: 8px 16px;
        align-items: center;
        justify-content: space-between;
        font-size: 11.5px;
        color: #475569;
    }
    .legend-items {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px 14px;
    }
    .legend-title {
        font-weight: 700;
        color: #0f3b5e;
    }

    /* ===== RESPONSIVE TABLET & MOBILE (ZERO HORIZONTAL SCROLL) ===== */
    @media (max-width: 1080px) {
        .ledger-head { display: none; }
        .ledger-row {
            grid-template-columns: 1fr 1fr;
            gap: 12px 18px;
            padding: 16px;
        }
        .col-index {
            grid-column: 1 / -1;
            justify-self: start;
            text-align: left;
            background: #f1f5f9;
            color: #0f3b5e;
            padding: 2px 10px;
            border-radius: 5px;
        }
        .col-index::before { content: 'No. '; }
        .col-program {
            grid-column: 1 / -1;
            padding-bottom: 10px;
            border-bottom: 1px dashed #e2e8f0;
        }
        .mobile-field-lbl { display: block; }
        .col-target-real,
        .col-capaian-predikat {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 10px 12px;
            align-items: stretch;
            text-align: left;
        }
        .col-capaian-predikat {
            align-items: flex-start;
        }
        .col-meta-source,
        .col-pj {
            padding-top: 6px;
        }
    }

    @media (max-width: 720px) {
        .capaian-header { padding: 24px 0 22px; }
        .capaian-header-text h1 { font-size: 24px; }
        .capaian-hero-metrics {
            width: 100%;
            justify-content: space-between;
        }
        .capaian-controls {
            padding: 12px;
        }
        .capaian-tools {
            width: 100%;
            justify-content: flex-start;
        }
        .search-input-wrap {
            width: 100%;
        }
        .tahun-range-tag { display: none; }
        .ledger-row {
            grid-template-columns: 1fr;
            gap: 10px;
        }
    }

    @media print {
        header, footer, .capaian-controls, .btn-print { display: none !important; }
        body.has-fixed-header { padding-top: 0 !important; }
        .capaian-header { background: #ffffff !important; color: #0f172a !important; border-bottom: 2px solid #0f3b5e; padding: 12px 0; }
        .capaian-header-text p, .hero-metric-lbl { color: #334155 !important; }
        .hero-metric-val { color: #0f3b5e !important; }
        .capaian-ledger { box-shadow: none; }
    }
</style>
@endsection

@section('content')
@php
    if (! function_exists('getPredikatCapaian')) {
        function getPredikatCapaian($capaian)
        {
            if ($capaian > 100) {
                return ['label' => 'ISTIMEWA', 'class' => 'predikat-istimewa', 'slug' => 'istimewa'];
            } elseif ($capaian > 80) {
                return ['label' => 'BAIK', 'class' => 'predikat-baik', 'slug' => 'baik'];
            } elseif ($capaian > 60) {
                return ['label' => 'BUTUH PERBAIKAN', 'class' => 'predikat-butuh', 'slug' => 'butuh'];
            } elseif ($capaian > 20) {
                return ['label' => 'KURANG', 'class' => 'predikat-kurang', 'slug' => 'kurang'];
            } elseif ($capaian > 0) {
                return ['label' => 'SANGAT KURANG', 'class' => 'predikat-sangat', 'slug' => 'sangat'];
            }

            return ['label' => 'BELUM ADA', 'class' => 'predikat-belum', 'slug' => 'belum'];
        }
    }

    if (! function_exists('formatAngkaFlexibel')) {
        function formatAngkaFlexibel($angka)
        {
            $formatted = number_format((float) $angka, 6, ',', '.');
            $formatted = rtrim($formatted, '0');

            return rtrim($formatted, ',');
        }
    }
@endphp

<section class="capaian-page">
    <header class="capaian-header">
        <div class="capaian-shell">
            <div class="capaian-header-inner">
                <div class="capaian-header-text">
                    <h1>
                        <i class="fas fa-flag-checkered"></i>
                        Capaian Program
                    </h1>
                    <p>
                        Laporan capaian kinerja program dan kegiatan Dinas Pariwisata Provinsi Sulawesi Tengah
                        dalam pengukuran efektivitas target strategis tahun {{ $tahun_aktif }}.
                    </p>
                </div>

                <div class="capaian-hero-metrics">
                    <div class="hero-metric-item">
                        <span class="hero-metric-val">{{ $total_data }}</span>
                        <span class="hero-metric-lbl">Total Indikator</span>
                    </div>
                    <div class="hero-metric-divider"></div>
                    <div class="hero-metric-item">
                        <span class="hero-metric-val {{ $rata_capaian >= 80 ? 'high' : ($rata_capaian >= 50 ? '' : 'low') }}">
                            {{ number_format($rata_capaian, 2, ',', '.') }}%
                        </span>
                        <span class="hero-metric-lbl">Rata-rata Capaian</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="capaian-shell capaian-workspace">
        {{-- Control Strip langsung di atas kanvas tanpa pembungkus box ganda --}}
        <div class="capaian-controls">
            <div class="filter-tahun">
                <span class="filter-label">Tahun:</span>
                <button type="button"
                        class="btn-tahun-nav"
                        onclick="window.location.href='{{ route('capaian.public') }}?tahun={{ $tahun_aktif - 1 }}'"
                        {{ $tahun_aktif <= 2025 ? 'disabled' : '' }}
                        aria-label="Tahun sebelumnya">
                    <i class="fas fa-chevron-left"></i>
                </button>

                <div class="tahun-pills">
                    @foreach($tahun_list as $t)
                    <a href="{{ route('capaian.public') }}?tahun={{ $t }}" class="tahun-item {{ $t == $tahun_aktif ? 'active' : '' }}">
                        {{ $t }}
                    </a>
                    @endforeach
                </div>

                <button type="button"
                        class="btn-tahun-nav"
                        onclick="window.location.href='{{ route('capaian.public') }}?tahun={{ $tahun_aktif + 1 }}'"
                        {{ $tahun_aktif >= 2030 ? 'disabled' : '' }}
                        aria-label="Tahun berikutnya">
                    <i class="fas fa-chevron-right"></i>
                </button>

                <span class="tahun-range-tag">
                    <i class="fas fa-calendar-alt"></i> 2025 - 2030
                </span>
            </div>

            <div class="capaian-tools">
                <div class="quick-predikat-group" id="capaianQuickFilter">
                    <button type="button" class="btn-quick-filter active" data-filter="all">Semua</button>
                    <button type="button" class="btn-quick-filter" data-filter="istimewa">Istimewa</button>
                    <button type="button" class="btn-quick-filter" data-filter="baik">Baik</button>
                    <button type="button" class="btn-quick-filter" data-filter="butuh">Butuh Perbaikan</button>
                    <button type="button" class="btn-quick-filter" data-filter="kurang">Kurang</button>
                </div>

                <div class="search-input-wrap">
                    <i class="fas fa-search"></i>
                    <input type="text" id="capaianSearchInput" placeholder="Cari program, indikator, bidang...">
                </div>

                <span class="visible-counter" id="capaianVisibleCount">{{ $total_data }} data</span>

                <button type="button" class="btn-print" onclick="window.print()">
                    <i class="fas fa-print"></i> Cetak
                </button>
            </div>
        </div>

        <div class="capaian-ledger" id="capaianLedger">
            @if($capaian_data->isEmpty())
            <div class="empty-state">
                <i class="fas fa-file-alt"></i>
                <h3>Belum Ada Data</h3>
                <p>Belum ada data capaian program untuk tahun {{ $tahun_aktif }}.</p>
            </div>
            @else
            <div class="ledger-head">
                <div class="head-center">No</div>
                <div>Program, Sasaran &amp; Indikator</div>
                <div>Target &amp; Realisasi</div>
                <div class="head-center">Capaian &amp; Predikat</div>
                <div>Frekwensi &amp; Sumber Data</div>
                <div>Penanggung Jawab</div>
            </div>

            @php $no = 1; @endphp
            @foreach($capaian_data as $d)
            @php
                $capaian = (float) $d->capaian;
                $class = 'zero';
                if ($capaian >= 80) {
                    $class = 'high';
                } elseif ($capaian >= 50) {
                    $class = 'medium';
                } elseif ($capaian > 0) {
                    $class = 'low';
                }
                $predikat = getPredikatCapaian($capaian);
                $target_display = formatAngkaFlexibel($d->target);
                $realisasi_display = formatAngkaFlexibel($d->realisasi);
                $sumberRaw = trim((string) ($d->sumber_data ?? ''));
                $isSafeUrl = $sumberRaw !== '' && preg_match('#^https?://#i', $sumberRaw) === 1;
                $fileName = !empty($d->file_sumber) ? basename((string) $d->file_sumber) : '';
                $hasSumberFile = $fileName !== ''
                    && (is_file(public_path('storage/uploads/capaian/'.$fileName))
                        || is_file(storage_path('app/public/uploads/capaian/'.$fileName)));
                $pjText = trim((string) ($d->penanggung_jawab ?? ''));
            @endphp
            <div class="ledger-row"
                 data-predikat="{{ $predikat['slug'] }}"
                 data-search="{{ mb_strtolower($d->program . ' ' . $d->sasaran . ' ' . $d->indikator . ' ' . $sumberRaw . ' ' . $pjText) }}">
                <div class="col-index">{{ $no++ }}</div>

                <div class="col-program">
                    <div class="program-name">{{ $d->program }}</div>
                    <div class="program-meta">
                        <div><strong>Sasaran:</strong> {{ $d->sasaran ?: '-' }}</div>
                        <div><strong>Indikator:</strong> {{ $d->indikator ?: '-' }}</div>
                    </div>
                </div>

                <div class="col-target-real">
                    <div class="mobile-field-lbl">Target &amp; Realisasi</div>
                    <div class="kv-row">
                        <span>Target:</span>
                        <strong>{{ $target_display }}</strong>
                    </div>
                    <div class="kv-row">
                        <span>Realisasi:</span>
                        <strong>{{ $realisasi_display }}</strong>
                    </div>
                    <div class="ratio-track">
                        <div class="ratio-fill {{ $class }}" style="width: {{ min(max($capaian, 0), 100) }}%;"></div>
                    </div>
                </div>

                <div class="col-capaian-predikat">
                    <div class="mobile-field-lbl">Capaian &amp; Predikat</div>
                    <span class="capaian-badge {{ $class }}">
                        {{ number_format($capaian, 2, ',', '.') }}%
                    </span>
                    <span class="predikat-badge {{ $predikat['class'] }}">
                        {{ $predikat['label'] }}
                    </span>
                </div>

                <div class="col-meta-source">
                    <div class="mobile-field-lbl">Frekwensi &amp; Sumber Data</div>
                    <span class="frekwensi-badge">
                        <i class="fas fa-clock"></i> {{ $d->frekwensi ?: 'Tahunan' }}
                    </span>
                    @if($isSafeUrl)
                        <a href="{{ $sumberRaw }}" target="_blank" rel="noopener noreferrer" class="sumber-link" title="{{ $sumberRaw }}">
                            <i class="fas fa-external-link-alt"></i>
                            <span>{{ \Illuminate\Support\Str::limit(preg_replace('#^https?://#i', '', $sumberRaw), 28) }}</span>
                        </a>
                    @elseif($sumberRaw !== '')
                        <span class="sumber-plain">{{ $sumberRaw }}</span>
                    @elseif(!$hasSumberFile)
                        <span style="color:#94a3b8;">-</span>
                    @endif

                    @if($hasSumberFile)
                        <a href="{{ asset('storage/uploads/capaian/' . rawurlencode($fileName)) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="sumber-doc-link"
                           title="{{ $fileName }}">
                            <i class="fas fa-file-alt"></i>
                            <span>{{ \Illuminate\Support\Str::limit($fileName, 24) }}</span>
                        </a>
                    @endif
                </div>

                <div class="col-pj">
                    <i class="fas fa-building"></i>
                    <span>{{ $pjText !== '' ? $pjText : '-' }}</span>
                </div>
            </div>
            @endforeach

            <div class="empty-state" id="capaianSearchEmpty" style="display:none;">
                <i class="fas fa-search"></i>
                <h3>Data Tidak Ditemukan</h3>
                <p>Tidak ada indikator capaian program yang sesuai dengan filter atau pencarian.</p>
            </div>
            @endif
        </div>

        @if(!$capaian_data->isEmpty())
        <div class="legend-bar">
            <div class="legend-items">
                <span class="legend-title"><i class="fas fa-tag"></i> Keterangan Predikat:</span>
                <span><span class="predikat-badge predikat-istimewa">ISTIMEWA</span> &gt; 100%</span>
                <span><span class="predikat-badge predikat-baik">BAIK</span> 80–100%</span>
                <span><span class="predikat-badge predikat-butuh">BUTUH PERBAIKAN</span> 60–80%</span>
                <span><span class="predikat-badge predikat-kurang">KURANG</span> 20–60%</span>
                <span><span class="predikat-badge predikat-sangat">SANGAT KURANG</span> 0–20%</span>
            </div>
        </div>
        @endif
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var searchInput = document.getElementById('capaianSearchInput');
    var quickGroup = document.getElementById('capaianQuickFilter');
    var rows = Array.prototype.slice.call(document.querySelectorAll('#capaianLedger .ledger-row'));
    var countEl = document.getElementById('capaianVisibleCount');
    var emptyEl = document.getElementById('capaianSearchEmpty');
    var activeFilter = 'all';
    var searchQuery = '';

    function applyFilter() {
        var visible = 0;
        rows.forEach(function(row) {
            var pred = row.dataset.predikat || '';
            var hay = (row.dataset.search || '').toLowerCase();
            var matchPred = activeFilter === 'all' || pred === activeFilter;
            var matchSearch = !searchQuery || hay.indexOf(searchQuery) !== -1;

            if (matchPred && matchSearch) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }
        });

        if (countEl) {
            countEl.textContent = visible + ' data';
        }
        if (emptyEl) {
            emptyEl.style.display = (visible === 0 && rows.length > 0) ? 'block' : 'none';
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            searchQuery = this.value.trim().toLowerCase();
            applyFilter();
        });
    }

    if (quickGroup) {
        quickGroup.querySelectorAll('.btn-quick-filter').forEach(function(btn) {
            btn.addEventListener('click', function() {
                quickGroup.querySelectorAll('.btn-quick-filter').forEach(function(b) {
                    b.classList.remove('active');
                });
                this.classList.add('active');
                activeFilter = this.dataset.filter || 'all';
                applyFilter();
            });
        });
    }
});
</script>
@endsection
