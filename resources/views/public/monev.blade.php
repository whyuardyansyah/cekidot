@extends('layouts.app')

@section('title', 'Monitoring & Evaluasi - CEKIDOT')

@section('styles')
<style>
    .monev-page {
        background: transparent;
        min-height: 100vh;
        padding-bottom: 56px;
        color: #1e293b;
    }

    /* ===== TOP INSTITUTIONAL HEADER ===== */
    .monev-header {
        position: relative;
        z-index: 1;
        background: #0f3b5e;
        color: #ffffff;
        padding: 34px 0 30px;
        border-bottom: 3px solid #eab308;
    }
    .monev-header-inner {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 24px;
        flex-wrap: wrap;
    }
    .monev-header-text {
        flex: 1;
        min-width: 280px;
    }
    .monev-header-text h1 {
        font-size: 28px;
        font-weight: 800;
        letter-spacing: -0.4px;
        margin: 0 0 6px;
        display: flex;
        align-items: center;
        gap: 10px;
        line-height: 1.2;
    }
    .monev-header-text h1 i {
        color: #eab308;
        font-size: 24px;
    }
    .monev-header-text p {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.8);
        max-width: 640px;
        line-height: 1.55;
        margin: 0;
    }
    .period-summary-box {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 10px;
        padding: 12px 18px;
        min-width: 220px;
    }
    .period-summary-label {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.68);
        margin-bottom: 2px;
    }
    .period-summary-value {
        font-size: 18px;
        font-weight: 700;
        color: #ffffff;
        line-height: 1.3;
    }
    .period-summary-meta {
        font-size: 12px;
        color: #fde68a;
        margin-top: 2px;
        font-weight: 500;
    }

    /* ===== MAIN WORKSPACE ===== */
    .monev-workspace {
        margin-top: 24px;
    }

    /* ===== CONTROL BAR (RENTANG WAKTU + MODE) ===== */
    .control-bar {
        background: #ffffff;
        border: 1px solid #dbe2ea;
        border-radius: 12px;
        padding: 14px 18px;
        margin-bottom: 18px;
        box-shadow: 0 1px 3px rgba(15, 59, 94, 0.05);
    }
    .control-row-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }
    .control-group {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .control-label {
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        margin-right: 4px;
        white-space: nowrap;
    }
    .filter-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
    }
    .btn-filter {
        padding: 5px 12px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 500;
        color: #475569;
        text-decoration: none;
        transition: background-color 0.15s, color 0.15s;
        white-space: nowrap;
    }
    .btn-filter:hover {
        background: #e2e8f0;
        color: #0f3b5e;
    }
    .btn-filter.active {
        background: #0f3b5e;
        color: #ffffff;
        font-weight: 600;
    }

    .mode-switch {
        display: inline-flex;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        gap: 4px;
    }
    .tab-btn {
        padding: 6px 16px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 600;
        color: #475569;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: background-color 0.15s, color 0.15s;
        white-space: nowrap;
    }
    .tab-btn:hover {
        color: #0f3b5e;
        background: #e2e8f0;
    }
    .tab-btn.active {
        background: #ffffff;
        color: #0f3b5e;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
    }

    .control-row-months {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #edf2f7;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .month-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        flex: 1;
    }
    .month-pills .btn-filter {
        padding: 5px 11px;
        font-size: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
    }
    .month-pills .btn-filter.active {
        background: #0f3b5e;
        border-color: #0f3b5e;
        color: #ffffff;
    }

    /* ===== EXECUTIVE KPI STRIP ===== */
    .kpi-ledger {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        background: #ffffff;
        border: 1px solid #dbe2ea;
        border-radius: 12px;
        margin-bottom: 18px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(15, 59, 94, 0.05);
    }
    .kpi-cell {
        padding: 16px 20px;
        border-right: 1px solid #edf2f7;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-width: 0;
    }
    .kpi-cell:last-child { border-right: none; }
    .kpi-title {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .kpi-title i {
        color: #0f3b5e;
        font-size: 13px;
    }
    .kpi-value {
        font-size: 22px;
        font-weight: 800;
        color: #0f172a;
        font-variant-numeric: tabular-nums;
        line-height: 1.2;
    }
    .kpi-sub {
        font-size: 11.5px;
        color: #64748b;
        margin-top: 5px;
        font-variant-numeric: tabular-nums;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .kpi-bar-track {
        width: 100%;
        height: 4px;
        background: #e2e8f0;
        border-radius: 4px;
        margin-top: 8px;
        overflow: hidden;
    }
    .kpi-bar-fill {
        height: 100%;
        background: #0f3b5e;
        border-radius: 4px;
    }
    .kpi-bar-fill.gold { background: #eab308; }
    .kpi-bar-fill.green { background: #16a34a; }

    /* ===== MAIN REPORT SHEET ===== */
    .report-sheet {
        background: #ffffff;
        border: 1px solid #dbe2ea;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 1px 4px rgba(15, 59, 94, 0.06);
    }
    .sheet-toolbar {
        padding: 14px 20px;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }
    .sheet-heading {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .sheet-heading h2 {
        font-size: 15px;
        font-weight: 700;
        color: #0f3b5e;
        margin: 0;
    }
    .sheet-count {
        font-size: 12px;
        font-weight: 600;
        color: #475569;
        background: #e2e8f0;
        padding: 2px 10px;
        border-radius: 999px;
    }
    .sheet-tools {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        flex: 1;
        justify-content: flex-end;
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
        border-radius: 7px;
        font-size: 12.5px;
        font-family: inherit;
        color: #1e293b;
        background: #ffffff;
    }
    .search-input-wrap input:focus {
        outline: none;
        border-color: #0f3b5e;
        box-shadow: 0 0 0 2px rgba(15, 59, 94, 0.1);
    }
    .quick-status-group {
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
    }
    .btn-quick-filter.active {
        background: #0f3b5e;
        border-color: #0f3b5e;
        color: #ffffff;
    }
    .btn-print {
        padding: 6px 12px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 600;
        color: #0f3b5e;
        cursor: pointer;
        font-family: inherit;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-print:hover {
        background: #f1f5f9;
        border-color: #0f3b5e;
    }

    /* ===== PERFORMANCE LEDGER ROWS ===== */
    .monev-ledger {
        width: 100%;
    }
    .ledger-head {
        display: grid;
        grid-template-columns: 44px minmax(0, 1.45fr) 210px 220px 190px;
        gap: 16px;
        padding: 12px 20px;
        background: #f1f5f9;
        border-bottom: 1px solid #cbd5e1;
        font-size: 11px;
        font-weight: 700;
        color: #334155;
        text-transform: uppercase;
        letter-spacing: 0.35px;
        align-items: center;
    }
    .ledger-head.akumulasi-head {
        grid-template-columns: 44px minmax(0, 1.45fr) 210px 220px 215px;
    }
    .ledger-head .head-center { text-align: center; }

    .ledger-row {
        border-bottom: 1px solid #e2e8f0;
        padding: 15px 20px;
        transition: background-color 0.12s;
    }
    .ledger-row:hover {
        background: #fafcff;
    }
    .ledger-row:last-child {
        border-bottom: none;
    }

    .ledger-main {
        display: grid;
        grid-template-columns: 44px minmax(0, 1.45fr) 210px 220px 190px;
        gap: 16px;
        align-items: start;
    }
    .ledger-main.akumulasi-main {
        grid-template-columns: 44px minmax(0, 1.45fr) 210px 220px 215px;
    }

    .col-index {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        font-variant-numeric: tabular-nums;
        text-align: center;
        padding-top: 2px;
    }
    .col-program {
        min-width: 0;
    }
    .program-name {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }
    .program-indikator {
        margin-top: 4px;
        font-size: 12px;
        color: #475569;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }
    .program-indikator.empty {
        color: #94a3b8;
        font-style: italic;
    }
    .program-indikator strong {
        font-weight: 600;
        color: #334155;
        font-style: normal;
    }

    .metric-box {
        min-width: 0;
        font-variant-numeric: tabular-nums;
    }
    .metric-mobile-lbl {
        display: none;
        font-size: 11px;
        font-weight: 700;
        color: #0f3b5e;
        margin-bottom: 4px;
    }
    .metric-top {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 8px;
        margin-bottom: 5px;
    }
    .metric-pct {
        font-size: 14px;
        font-weight: 800;
    }
    .metric-tag {
        font-size: 10px;
        font-weight: 700;
        padding: 1px 7px;
        border-radius: 4px;
    }
    .metric-progress {
        width: 100%;
        height: 5px;
        background: #e2e8f0;
        border-radius: 3px;
        overflow: hidden;
        margin-bottom: 6px;
    }
    .metric-progress-bar {
        height: 100%;
        border-radius: 3px;
    }
    .metric-numbers {
        display: flex;
        flex-direction: column;
        gap: 3px;
        font-size: 11.5px;
        color: #475569;
    }
    .metric-kv {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 8px;
    }
    .metric-kv strong {
        color: #0f172a;
        font-weight: 600;
        text-align: right;
    }

    /* Warna semantik data */
    .tone-istimewa { color: #1d4ed8; }
    .tone-baik { color: #15803d; }
    .tone-butuh { color: #b45309; }
    .tone-kurang { color: #c2410c; }
    .tone-sangat { color: #b91c1c; }
    .tone-belum { color: #94a3b8; }

    .bar-istimewa { background: #2563eb; }
    .bar-baik { background: #16a34a; }
    .bar-butuh { background: #d97706; }
    .bar-kurang { background: #ea580c; }
    .bar-sangat { background: #dc2626; }
    .bar-belum { background: #cbd5e1; }

    .predikat-badge {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 4px;
        font-weight: 700;
        font-size: 10px;
        white-space: nowrap;
        letter-spacing: 0.2px;
    }
    .predikat-istimewa { background: #dbeafe; color: #1e40af; }
    .predikat-baik { background: #dcfce7; color: #166534; }
    .predikat-butuh { background: #fef3c7; color: #92400e; }
    .predikat-kurang { background: #ffedd5; color: #9a3412; }
    .predikat-sangat { background: #fee2e2; color: #991b1b; }
    .predikat-belum { background: #f1f5f9; color: #64748b; }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }
    .status-badge.efisien { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .status-badge.tidak-efisien { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    .status-badge.belum-ada { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

    .col-source {
        font-size: 11.5px;
        min-width: 0;
        padding-top: 2px;
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }
    .sumber-link {
        color: #0f3b5e;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 9px;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .sumber-link:hover {
        background: #0f3b5e;
        border-color: #0f3b5e;
        color: #ffffff;
    }
    .sumber-doc-chip {
        color: #0f172a;
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 9px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        max-width: 100%;
        font-size: 11px;
        transition: 0.15s;
    }
    .sumber-doc-chip span {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .sumber-doc-chip.doc-pdf i { color: #dc2626; }
    .sumber-doc-chip.doc-word i { color: #2563eb; }
    .sumber-doc-chip.doc-excel i { color: #16a34a; }
    .sumber-doc-chip:hover {
        border-color: #0f3b5e;
        background: #eff6ff;
        color: #0f3b5e;
    }
    .sumber-plain {
        color: #475569;
        font-size: 11.5px;
        overflow-wrap: anywhere;
        display: inline-block;
    }

    .col-eval-status {
        display: flex;
        flex-direction: column;
        gap: 6px;
        align-items: flex-end;
    }
    .eval-pred-pair {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 6px;
        font-size: 11px;
        color: #64748b;
    }

    /* Keterangan faktor penghambat & pendukung selalu ditampilkan rapi pada setiap sub kegiatan */
    .ledger-factors {
        margin-top: 10px;
        margin-left: 60px;
        padding: 9px 13px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 3px solid #94a3b8;
        border-radius: 0 7px 7px 0;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px 20px;
        font-size: 12px;
        color: #334155;
    }
    .factor-entry {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        min-width: 0;
        overflow-wrap: anywhere;
    }
    .factor-entry i { margin-top: 3px; font-size: 11px; flex-shrink: 0; }
    .factor-entry.inhibitor i { color: #d97706; }
    .factor-entry.supporter i { color: #16a34a; }
    .factor-entry strong { color: #0f172a; font-weight: 600; }
    .factor-muted { color: #94a3b8; }

    /* Footer total sheet */
    .ledger-total-bar {
        display: grid;
        grid-template-columns: 44px minmax(0, 1.45fr) 210px 220px 190px;
        gap: 16px;
        padding: 13px 20px;
        background: #f8fafc;
        border-top: 2px solid #cbd5e1;
        font-size: 12.5px;
        align-items: center;
    }
    .ledger-total-bar.akumulasi-total {
        grid-template-columns: 44px minmax(0, 1.45fr) 210px 220px 215px;
    }
    .total-label {
        font-weight: 700;
        color: #0f3b5e;
        grid-column: 1 / 3;
    }

    .legend-bar {
        margin-top: 16px;
        padding: 12px 16px;
        background: #ffffff;
        border: 1px solid #dbe2ea;
        border-radius: 10px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 10px 20px;
        font-size: 11.5px;
        color: #475569;
    }
    .legend-group {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px 12px;
    }
    .legend-group-title {
        font-weight: 700;
        color: #0f3b5e;
    }

    .empty-state {
        text-align: center;
        padding: 52px 20px;
        color: #64748b;
    }
    .empty-state i {
        font-size: 40px;
        color: #cbd5e1;
        display: block;
        margin-bottom: 12px;
    }
    .empty-state h3 {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 4px;
    }
    .empty-state p {
        font-size: 13px;
        margin: 0;
    }

    .tab-content { display: none; }
    .tab-content.active { display: block; }

    /* ===== RESPONSIVE TABLET & MOBILE ===== */
    @media (max-width: 1040px) {
        .kpi-ledger {
            grid-template-columns: repeat(2, 1fr);
        }
        .kpi-cell {
            border-bottom: 1px solid #edf2f7;
        }
        .kpi-cell:nth-child(2n) {
            border-right: none;
        }
        .kpi-cell:nth-last-child(-n+2) {
            border-bottom: none;
        }

        .ledger-head { display: none; }
        .ledger-main,
        .ledger-main.akumulasi-main {
            grid-template-columns: 1fr 1fr;
            gap: 12px 16px;
        }
        .col-index {
            grid-column: 1 / -1;
            text-align: left;
            display: inline-block;
            background: #f1f5f9;
            color: #0f3b5e;
            padding: 2px 10px;
            border-radius: 4px;
            justify-self: start;
        }
        .col-index::before { content: 'No. '; }
        .col-program {
            grid-column: 1 / -1;
            padding-bottom: 8px;
            border-bottom: 1px dashed #e2e8f0;
        }
        .metric-mobile-lbl { display: block; }
        .col-ik, .col-keu {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 12px;
        }
        .col-source {
            grid-column: 1 / -1;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .col-eval-status {
            grid-column: 1 / -1;
            flex-direction: row;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            padding-top: 8px;
            border-top: 1px dashed #e2e8f0;
        }
        .ledger-factors {
            margin-left: 0;
        }
        .ledger-total-bar,
        .ledger-total-bar.akumulasi-total {
            grid-template-columns: 1fr 1fr;
            gap: 10px 16px;
        }
        .total-label {
            grid-column: 1 / -1;
        }
    }

    @media (max-width: 640px) {
        .monev-header { padding: 26px 0 22px; }
        .monev-header-text h1 { font-size: 22px; }
        .period-summary-box { width: 100%; }

        .control-bar { padding: 12px 14px; }
        .mode-switch { width: 100%; }
        .tab-btn { flex: 1; justify-content: center; padding: 7px 10px; }

        .kpi-ledger { grid-template-columns: 1fr; }
        .kpi-cell { border-right: none; border-bottom: 1px solid #edf2f7; padding: 13px 16px; }
        .kpi-cell:last-child { border-bottom: none; }

        .sheet-toolbar { padding: 12px 14px; }
        .sheet-tools { width: 100%; justify-content: flex-start; }
        .search-input-wrap { width: 100%; }

        .ledger-row { padding: 14px; }
        .ledger-main,
        .ledger-main.akumulasi-main,
        .ledger-factors,
        .ledger-total-bar,
        .ledger-total-bar.akumulasi-total {
            grid-template-columns: 1fr;
        }
    }

    @media print {
        header, footer, .control-bar, .sheet-tools, .btn-print { display: none !important; }
        body.has-fixed-header { padding-top: 0 !important; }
        .monev-page { background: #ffffff !important; padding: 0; }
        .monev-header { background: #ffffff !important; color: #0f172a !important; border-bottom: 2px solid #0f3b5e; padding: 12px 0; }
        .monev-header-text p, .period-summary-label, .period-summary-meta { color: #334155 !important; }
        .period-summary-value { color: #0f3b5e !important; }
        .report-sheet, .kpi-ledger { box-shadow: none; }
    }
</style>
@endsection

@section('content')
@php
    if (! function_exists('getPredikatPublicMonev')) {
        function getPredikatPublicMonev($capaian): array
        {
            if ($capaian === null || $capaian === '') {
                return ['label' => 'BELUM ADA', 'class' => 'predikat-belum', 'tone' => 'tone-belum', 'bar' => 'bar-belum'];
            }
            $capaian = (float) str_replace(',', '.', str_replace('.', '', (string) $capaian));
            if ($capaian > 100) {
                return ['label' => 'ISTIMEWA', 'class' => 'predikat-istimewa', 'tone' => 'tone-istimewa', 'bar' => 'bar-istimewa'];
            } elseif ($capaian >= 80) {
                return ['label' => 'BAIK', 'class' => 'predikat-baik', 'tone' => 'tone-baik', 'bar' => 'bar-baik'];
            } elseif ($capaian >= 60) {
                return ['label' => 'BUTUH PERBAIKAN', 'class' => 'predikat-butuh', 'tone' => 'tone-butuh', 'bar' => 'bar-butuh'];
            } elseif ($capaian >= 20) {
                return ['label' => 'KURANG', 'class' => 'predikat-kurang', 'tone' => 'tone-kurang', 'bar' => 'bar-kurang'];
            } elseif ($capaian > 0) {
                return ['label' => 'SANGAT KURANG', 'class' => 'predikat-sangat', 'tone' => 'tone-sangat', 'bar' => 'bar-sangat'];
            }

            return ['label' => 'BELUM ADA', 'class' => 'predikat-belum', 'tone' => 'tone-belum', 'bar' => 'bar-belum'];
        }
    }

    // Ringkasan KPI untuk Data Bulanan
    $bulananTotal = $data_bulanan->count();
    $bulananTargetIk = (float) $data_bulanan->sum('target_ik');
    $bulananRealIk = (float) $data_bulanan->sum('realisasi_ik');
    $bulananAvgCapaianIk = $bulananTotal > 0 ? round((float) $data_bulanan->avg('capaian_ik'), 2) : 0;
    $bulananTargetKeu = (float) $data_bulanan->sum('target_keu');
    $bulananRealKeu = (float) $data_bulanan->sum('realisasi_keu');
    $bulananSerapanKeu = $bulananTargetKeu > 0 ? round(($bulananRealKeu / $bulananTargetKeu) * 100, 2) : 0;
    $bulananTerisi = $data_bulanan->filter(fn ($r) => (float) $r->target_ik > 0 || (float) $r->target_keu > 0 || (float) $r->realisasi_ik > 0 || (float) $r->realisasi_keu > 0)->count();

    // Ringkasan KPI untuk Akumulasi Tahunan
    $akumTotal = $data_akumulasi->count();
    $akumTargetIk = (float) $data_akumulasi->sum('target_ik');
    $akumRealIk = (float) $data_akumulasi->sum('realisasi_ik');
    $akumAvgCapaianIk = $akumTotal > 0 ? round((float) $data_akumulasi->avg('capaian_ik'), 2) : 0;
    $akumTargetKeu = (float) $data_akumulasi->sum('target_keu');
    $akumRealKeu = (float) $data_akumulasi->sum('realisasi_keu');
    $akumSerapanKeu = $akumTargetKeu > 0 ? round(($akumRealKeu / $akumTargetKeu) * 100, 2) : 0;
    $akumEfisienCount = $data_akumulasi->where('status', 'Efisien')->count();
    $akumTidakEfisienCount = $data_akumulasi->where('status', 'Tidak Efisien')->count();
    $akumBelumCount = $data_akumulasi->filter(fn ($r) => ($r->status ?? 'Belum Ada') === 'Belum Ada')->count();
@endphp

<section class="monev-page">
    <header class="monev-header">
        <div class="container">
            <div class="monev-header-inner">
                <div class="monev-header-text">
                    <h1><i class="fas fa-chart-pie"></i> Monitoring &amp; Evaluasi Renaksi</h1>
                    <p>
                        Laporan capaian indikator kinerja dan realisasi anggaran per sub kegiatan
                        Dinas Pariwisata Provinsi Sulawesi Tengah.
                    </p>
                </div>
                <div class="period-summary-box">
                    <div class="period-summary-label">Periode Laporan Aktif</div>
                    <div class="period-summary-value">
                        {{ $tab_aktif === 'akumulasi' ? 'Tahun ' . $tahun_aktif : $bulan_aktif . ' ' . $tahun_aktif }}
                    </div>
                    <div class="period-summary-meta">
                        {{ $tab_aktif === 'akumulasi' ? $akumTotal . ' Sub Kegiatan (Akumulasi)' : $bulananTotal . ' Sub Kegiatan (Bulanan)' }}
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="container monev-workspace">
        {{-- Filter Periode (Rentang Waktu 2025-2030 & Januari-Desember dipertahankan) --}}
        <div class="control-bar">
            <div class="control-row-top">
                <div class="control-group">
                    <span class="control-label">Tahun:</span>
                    <div class="filter-pills">
                        @foreach($tahun_list as $t)
                        <a href="{{ route('monev.public', ['tahun' => $t, 'bulan' => $bulan_aktif, 'tab' => $tab_aktif]) }}"
                           class="btn-filter {{ $tahun_aktif == $t ? 'active' : '' }}">
                            {{ $t }}
                        </a>
                        @endforeach
                    </div>
                </div>

                <div class="mode-switch" role="tablist">
                    <a href="{{ route('monev.public', ['tahun' => $tahun_aktif, 'bulan' => $bulan_aktif, 'tab' => 'bulanan']) }}"
                       class="tab-btn {{ $tab_aktif == 'bulanan' ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt"></i> Data Bulanan
                    </a>
                    <a href="{{ route('monev.public', ['tahun' => $tahun_aktif, 'bulan' => $bulan_aktif, 'tab' => 'akumulasi']) }}"
                       class="tab-btn {{ $tab_aktif == 'akumulasi' ? 'active' : '' }}">
                        <i class="fas fa-layer-group"></i> Akumulasi Tahunan
                    </a>
                </div>
            </div>

            @if($tab_aktif == 'bulanan')
            <div class="control-row-months">
                <span class="control-label">Bulan:</span>
                <div class="month-pills">
                    @foreach($bulan_list as $idx => $b)
                    <a href="{{ route('monev.public', ['tahun' => $tahun_aktif, 'bulan' => $b, 'tab' => $tab_aktif]) }}"
                       class="btn-filter {{ $bulan_aktif == $b ? 'active' : '' }}"
                       title="{{ $b }}">
                        {{ $bulan_singkat[$idx] }}
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- TAB: DATA BULANAN --}}
        <div class="tab-content {{ $tab_aktif == 'bulanan' ? 'active' : '' }}">
            <div class="kpi-ledger">
                <div class="kpi-cell">
                    <div class="kpi-title"><i class="fas fa-tasks"></i> Sub Kegiatan</div>
                    <div class="kpi-value">{{ $bulananTotal }}</div>
                    <div class="kpi-sub">{{ $bulananTerisi }} telah memiliki target/realisasi</div>
                </div>
                <div class="kpi-cell">
                    <div class="kpi-title"><i class="fas fa-chart-line"></i> Rata-Rata Capaian IK</div>
                    <div class="kpi-value">{{ number_format($bulananAvgCapaianIk, 2, ',', '.') }}%</div>
                    <div class="kpi-bar-track"><div class="kpi-bar-fill" style="width: {{ min($bulananAvgCapaianIk, 100) }}%;"></div></div>
                </div>
                <div class="kpi-cell">
                    <div class="kpi-title"><i class="fas fa-wallet"></i> Serapan Keuangan</div>
                    <div class="kpi-value">{{ number_format($bulananSerapanKeu, 2, ',', '.') }}%</div>
                    <div class="kpi-sub">Realisasi {{ number_format($bulananRealKeu, 0, ',', '.') }} / Target {{ number_format($bulananTargetKeu, 0, ',', '.') }}</div>
                    <div class="kpi-bar-track"><div class="kpi-bar-fill green" style="width: {{ min($bulananSerapanKeu, 100) }}%;"></div></div>
                </div>
                <div class="kpi-cell">
                    <div class="kpi-title"><i class="fas fa-check-circle"></i> Progres Pelaporan</div>
                    <div class="kpi-value">{{ $bulananTotal > 0 ? round(($bulananTerisi / $bulananTotal) * 100) : 0 }}%</div>
                    <div class="kpi-sub">{{ $bulananTerisi }} dari {{ $bulananTotal }} sub kegiatan terisi</div>
                    <div class="kpi-bar-track"><div class="kpi-bar-fill gold" style="width: {{ $bulananTotal > 0 ? min(($bulananTerisi / $bulananTotal) * 100, 100) : 0 }}%;"></div></div>
                </div>
            </div>

            <div class="report-sheet">
                <div class="sheet-toolbar">
                    <div class="sheet-heading">
                        <h2>Rincian Kinerja {{ $bulan_aktif }} {{ $tahun_aktif }}</h2>
                        <span class="sheet-count" id="bulananVisibleCount">{{ $bulananTotal }} data</span>
                    </div>
                    <div class="sheet-tools">
                        <div class="quick-status-group" data-target="bulanan">
                            <button type="button" class="btn-quick-filter active" data-filter="all">Semua</button>
                            <button type="button" class="btn-quick-filter" data-filter="filled">Terisi</button>
                            <button type="button" class="btn-quick-filter" data-filter="empty">Belum Terisi</button>
                        </div>
                        <div class="search-input-wrap">
                            <i class="fas fa-search"></i>
                            <input type="text" class="monev-search" data-target="bulanan" placeholder="Cari sub kegiatan atau indikator...">
                        </div>
                        <button type="button" class="btn-print" onclick="window.print()">
                            <i class="fas fa-print"></i> Cetak
                        </button>
                    </div>
                </div>

                @if($data_bulanan->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-folder-open"></i>
                    <h3>Belum Ada Data Monev</h3>
                    <p>Belum ada data untuk periode {{ $bulan_aktif }} {{ $tahun_aktif }}.</p>
                </div>
                @else
                <div class="monev-ledger" id="bulananLedger">
                    <div class="ledger-head">
                        <div class="head-center">No</div>
                        <div>Sub Kegiatan &amp; Indikator</div>
                        <div>Kinerja (IK)</div>
                        <div>Keuangan (KEU)</div>
                        <div>Sumber Data (Link &amp; Dokumen)</div>
                    </div>

                    @php $no = 1; @endphp
                    @foreach($data_bulanan as $row)
                    @php
                        $pred_ik = getPredikatPublicMonev($row->capaian_ik);
                        $pred_keu = getPredikatPublicMonev($row->capaian_keu);
                        $indikatorText = trim((string) ($row->indikator ?? ''));
                        $hasIndikator = $indikatorText !== '' && $indikatorText !== '-';
                        $penghambatText = trim((string) ($row->faktor_penghambat ?? ''));
                        $pendukungText = trim((string) ($row->faktor_pendukung ?? ''));
                        $hasPenghambat = $penghambatText !== '' && $penghambatText !== '-';
                        $hasPendukung = $pendukungText !== '' && $pendukungText !== '-';
                        $isFilled = (float) $row->target_ik > 0 || (float) $row->target_keu > 0 || (float) $row->realisasi_ik > 0 || (float) $row->realisasi_keu > 0;
                        $sumberUrl = trim((string) ($row->sumber_data ?? ''));
                        $isSafeSumberUrl = $sumberUrl !== '' && preg_match('#^https?://#i', $sumberUrl) === 1;
                        $fileSumberName = !empty($row->file_sumber) ? basename((string) $row->file_sumber) : '';
                        $fileSumberExt = $fileSumberName !== '' ? strtolower(pathinfo($fileSumberName, PATHINFO_EXTENSION)) : '';
                        $fileSumberFa = match (true) {
                            $fileSumberExt === 'pdf' => 'fa-file-pdf',
                            in_array($fileSumberExt, ['doc', 'docx'], true) => 'fa-file-word',
                            in_array($fileSumberExt, ['xls', 'xlsx'], true) => 'fa-file-excel',
                            default => 'fa-file-alt',
                        };
                        $fileSumberChipClass = match (true) {
                            $fileSumberExt === 'pdf' => 'doc-pdf',
                            in_array($fileSumberExt, ['doc', 'docx'], true) => 'doc-word',
                            in_array($fileSumberExt, ['xls', 'xlsx'], true) => 'doc-excel',
                            default => '',
                        };
                    @endphp
                    <div class="ledger-row"
                         data-search="{{ mb_strtolower($row->sub_kegiatan . ' ' . $indikatorText . ' ' . $penghambatText . ' ' . $pendukungText . ' ' . $sumberUrl . ' ' . $fileSumberName) }}"
                         data-state="{{ $isFilled ? 'filled' : 'empty' }}">
                        <div class="ledger-main">
                            <div class="col-index">{{ $no++ }}</div>
                            <div class="col-program">
                                <div class="program-name">{{ $row->sub_kegiatan }}</div>
                                @if($hasIndikator)
                                <div class="program-indikator"><strong>Indikator:</strong> {{ $indikatorText }}</div>
                                @else
                                <div class="program-indikator empty"><strong>Indikator:</strong> -</div>
                                @endif
                            </div>

                            <div class="metric-box col-ik">
                                <div class="metric-mobile-lbl">Kinerja (IK)</div>
                                <div class="metric-top">
                                    <span class="metric-pct {{ $pred_ik['tone'] }}">{{ number_format($row->capaian_ik, 2, ',', '.') }}%</span>
                                    <span class="metric-tag {{ $pred_ik['class'] }}">{{ $pred_ik['label'] }}</span>
                                </div>
                                <div class="metric-progress">
                                    <div class="metric-progress-bar {{ $pred_ik['bar'] }}" style="width: {{ min(max((float) $row->capaian_ik, 0), 100) }}%;"></div>
                                </div>
                                <div class="metric-numbers">
                                    <div class="metric-kv"><span>Target:</span><strong>{{ number_format($row->target_ik, 0, ',', '.') }}</strong></div>
                                    <div class="metric-kv"><span>Realisasi:</span><strong>{{ number_format($row->realisasi_ik, 0, ',', '.') }}</strong></div>
                                </div>
                            </div>

                            <div class="metric-box col-keu">
                                <div class="metric-mobile-lbl">Keuangan (KEU)</div>
                                <div class="metric-top">
                                    <span class="metric-pct {{ $pred_keu['tone'] }}">{{ number_format($row->capaian_keu, 2, ',', '.') }}%</span>
                                    <span class="metric-tag {{ $pred_keu['class'] }}">{{ $pred_keu['label'] }}</span>
                                </div>
                                <div class="metric-progress">
                                    <div class="metric-progress-bar {{ $pred_keu['bar'] }}" style="width: {{ min(max((float) $row->capaian_keu, 0), 100) }}%;"></div>
                                </div>
                                <div class="metric-numbers">
                                    <div class="metric-kv"><span>Target:</span><strong>{{ number_format($row->target_keu, 0, ',', '.') }}</strong></div>
                                    <div class="metric-kv"><span>Realisasi:</span><strong>{{ number_format($row->realisasi_keu, 0, ',', '.') }}</strong></div>
                                </div>
                            </div>

                            <div class="col-source">
                                <div class="metric-mobile-lbl">Sumber Data</div>
                                @if($isSafeSumberUrl)
                                    <a href="{{ $sumberUrl }}" target="_blank" rel="noopener noreferrer" class="sumber-link" title="{{ $sumberUrl }}">
                                        <i class="fas fa-external-link-alt"></i>
                                        <span>{{ \Illuminate\Support\Str::limit(preg_replace('#^https?://#i', '', $sumberUrl), 28) }}</span>
                                    </a>
                                @elseif($sumberUrl !== '')
                                    <span class="sumber-plain">{{ \Illuminate\Support\Str::limit($sumberUrl, 60) }}</span>
                                @endif

                                @if($fileSumberName !== '')
                                    <a href="{{ asset('storage/uploads/monev/' . $fileSumberName) }}" target="_blank" rel="noopener noreferrer" class="sumber-doc-chip {{ $fileSumberChipClass }}" title="{{ $fileSumberName }}">
                                        <i class="fas {{ $fileSumberFa }}"></i>
                                        <span>{{ \Illuminate\Support\Str::limit($fileSumberName, 26) }}</span>
                                    </a>
                                @endif

                                @if($sumberUrl === '' && $fileSumberName === '')
                                    <span style="color:#94a3b8;">-</span>
                                @endif
                            </div>
                        </div>

                        <div class="ledger-factors">
                            <div class="factor-entry inhibitor">
                                <i class="fas fa-exclamation-triangle"></i>
                                <div>
                                    <strong>Faktor Penghambat:</strong>
                                    @if($hasPenghambat)
                                        {{ $penghambatText }}
                                    @else
                                        <span class="factor-muted">-</span>
                                    @endif
                                </div>
                            </div>
                            <div class="factor-entry supporter">
                                <i class="fas fa-check-circle"></i>
                                <div>
                                    <strong>Faktor Pendukung:</strong>
                                    @if($hasPendukung)
                                        {{ $pendukungText }}
                                    @else
                                        <span class="factor-muted">-</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <div class="empty-state search-empty-msg" style="display:none;">
                        <i class="fas fa-search"></i>
                        <h3>Data Tidak Ditemukan</h3>
                        <p>Tidak ada sub kegiatan yang sesuai dengan filter atau kata kunci pencarian.</p>
                    </div>

                    <div class="ledger-total-bar">
                        <div class="total-label">Total Periode {{ $bulan_aktif }} {{ $tahun_aktif }}</div>
                        <div class="metric-numbers">
                            <div class="metric-kv"><span>Target IK:</span><strong>{{ number_format($bulananTargetIk, 0, ',', '.') }}</strong></div>
                            <div class="metric-kv"><span>Realisasi IK:</span><strong>{{ number_format($bulananRealIk, 0, ',', '.') }}</strong></div>
                        </div>
                        <div class="metric-numbers">
                            <div class="metric-kv"><span>Target KEU:</span><strong>{{ number_format($bulananTargetKeu, 0, ',', '.') }}</strong></div>
                            <div class="metric-kv"><span>Realisasi KEU:</span><strong>{{ number_format($bulananRealKeu, 0, ',', '.') }}</strong></div>
                        </div>
                        <div style="font-size:12px; font-weight:700; color:#0f3b5e;">
                            Serapan: {{ number_format($bulananSerapanKeu, 2, ',', '.') }}%
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- TAB: AKUMULASI TAHUNAN --}}
        <div class="tab-content {{ $tab_aktif == 'akumulasi' ? 'active' : '' }}">
            <div class="kpi-ledger">
                <div class="kpi-cell">
                    <div class="kpi-title"><i class="fas fa-list-alt"></i> Total Sub Kegiatan</div>
                    <div class="kpi-value">{{ $akumTotal }}</div>
                    <div class="kpi-sub">Rekapitulasi 12 bulan tahun {{ $tahun_aktif }}</div>
                </div>
                <div class="kpi-cell">
                    <div class="kpi-title"><i class="fas fa-bullseye"></i> Rata-Rata Capaian IK</div>
                    <div class="kpi-value">{{ number_format($akumAvgCapaianIk, 2, ',', '.') }}%</div>
                    <div class="kpi-bar-track"><div class="kpi-bar-fill" style="width: {{ min($akumAvgCapaianIk, 100) }}%;"></div></div>
                </div>
                <div class="kpi-cell">
                    <div class="kpi-title"><i class="fas fa-coins"></i> Serapan KEU Tahunan</div>
                    <div class="kpi-value">{{ number_format($akumSerapanKeu, 2, ',', '.') }}%</div>
                    <div class="kpi-sub">Realisasi {{ number_format($akumRealKeu, 0, ',', '.') }} / Target {{ number_format($akumTargetKeu, 0, ',', '.') }}</div>
                    <div class="kpi-bar-track"><div class="kpi-bar-fill green" style="width: {{ min($akumSerapanKeu, 100) }}%;"></div></div>
                </div>
                <div class="kpi-cell">
                    <div class="kpi-title"><i class="fas fa-balance-scale"></i> Status Efisiensi</div>
                    <div class="kpi-value">{{ $akumEfisienCount }} Efisien</div>
                    <div class="kpi-sub">{{ $akumTidakEfisienCount }} Tidak Efisien &bull; {{ $akumBelumCount }} Belum Ada</div>
                </div>
            </div>

            <div class="report-sheet">
                <div class="sheet-toolbar">
                    <div class="sheet-heading">
                        <h2>Akumulasi Kinerja Tahunan {{ $tahun_aktif }}</h2>
                        <span class="sheet-count" id="akumulasiVisibleCount">{{ $akumTotal }} data</span>
                    </div>
                    <div class="sheet-tools">
                        <div class="quick-status-group" data-target="akumulasi">
                            <button type="button" class="btn-quick-filter active" data-filter="all">Semua</button>
                            <button type="button" class="btn-quick-filter" data-filter="efisien">Efisien</button>
                            <button type="button" class="btn-quick-filter" data-filter="tidak-efisien">Tidak Efisien</button>
                            <button type="button" class="btn-quick-filter" data-filter="belum-ada">Belum Ada</button>
                        </div>
                        <div class="search-input-wrap">
                            <i class="fas fa-search"></i>
                            <input type="text" class="monev-search" data-target="akumulasi" placeholder="Cari sub kegiatan atau indikator...">
                        </div>
                        <button type="button" class="btn-print" onclick="window.print()">
                            <i class="fas fa-print"></i> Cetak
                        </button>
                    </div>
                </div>

                @if($data_akumulasi->isEmpty())
                <div class="empty-state">
                    <i class="fas fa-calculator"></i>
                    <h3>Belum Ada Data Akumulasi</h3>
                    <p>Belum ada data akumulasi untuk tahun {{ $tahun_aktif }}.</p>
                </div>
                @else
                <div class="monev-ledger" id="akumulasiLedger">
                    <div class="ledger-head akumulasi-head">
                        <div class="head-center">No</div>
                        <div>Sub Kegiatan &amp; Indikator</div>
                        <div>Kinerja Tahunan (IK)</div>
                        <div>Keuangan Tahunan (KEU)</div>
                        <div class="head-center">Predikat &amp; Status</div>
                    </div>

                    @php $no = 1; @endphp
                    @foreach($data_akumulasi as $row)
                    @php
                        $pred_ik = getPredikatPublicMonev($row->capaian_ik);
                        $pred_keu = getPredikatPublicMonev($row->capaian_keu);
                        $indikatorAkumText = trim((string) ($row->indikator ?? ''));
                        $hasAkumIndikator = $indikatorAkumText !== '' && $indikatorAkumText !== '-';
                        $statusText = $row->status ?: 'Belum Ada';
                        $statusClass = strtolower(str_replace(' ', '-', $statusText));
                    @endphp
                    <div class="ledger-row"
                         data-search="{{ mb_strtolower($row->sub_kegiatan . ' ' . $indikatorAkumText) }}"
                         data-state="{{ $statusClass }}">
                        <div class="ledger-main akumulasi-main">
                            <div class="col-index">{{ $no++ }}</div>
                            <div class="col-program">
                                <div class="program-name">{{ $row->sub_kegiatan }}</div>
                                @if($hasAkumIndikator)
                                <div class="program-indikator"><strong>Indikator:</strong> {{ $indikatorAkumText }}</div>
                                @else
                                <div class="program-indikator empty"><strong>Indikator:</strong> -</div>
                                @endif
                            </div>

                            <div class="metric-box col-ik">
                                <div class="metric-mobile-lbl">Kinerja Tahunan (IK)</div>
                                <div class="metric-top">
                                    <span class="metric-pct {{ $pred_ik['tone'] }}">{{ number_format($row->capaian_ik, 2, ',', '.') }}%</span>
                                </div>
                                <div class="metric-progress">
                                    <div class="metric-progress-bar {{ $pred_ik['bar'] }}" style="width: {{ min(max((float) $row->capaian_ik, 0), 100) }}%;"></div>
                                </div>
                                <div class="metric-numbers">
                                    <div class="metric-kv"><span>Target:</span><strong>{{ number_format($row->target_ik, 0, ',', '.') }}</strong></div>
                                    <div class="metric-kv"><span>Realisasi:</span><strong>{{ number_format($row->realisasi_ik, 0, ',', '.') }}</strong></div>
                                </div>
                            </div>

                            <div class="metric-box col-keu">
                                <div class="metric-mobile-lbl">Keuangan Tahunan (KEU)</div>
                                <div class="metric-top">
                                    <span class="metric-pct {{ $pred_keu['tone'] }}">{{ number_format($row->capaian_keu, 2, ',', '.') }}%</span>
                                </div>
                                <div class="metric-progress">
                                    <div class="metric-progress-bar {{ $pred_keu['bar'] }}" style="width: {{ min(max((float) $row->capaian_keu, 0), 100) }}%;"></div>
                                </div>
                                <div class="metric-numbers">
                                    <div class="metric-kv"><span>Target:</span><strong>{{ number_format($row->target_keu, 0, ',', '.') }}</strong></div>
                                    <div class="metric-kv"><span>Realisasi:</span><strong>{{ number_format($row->realisasi_keu, 0, ',', '.') }}</strong></div>
                                </div>
                            </div>

                            <div class="col-eval-status">
                                <div class="eval-pred-pair">
                                    <span>IK</span>
                                    <span class="predikat-badge {{ $pred_ik['class'] }}">{{ $pred_ik['label'] }}</span>
                                </div>
                                <div class="eval-pred-pair">
                                    <span>KEU</span>
                                    <span class="predikat-badge {{ $pred_keu['class'] }}">{{ $pred_keu['label'] }}</span>
                                </div>
                                <div>
                                    <span class="status-badge {{ $statusClass }}">{{ $statusText }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach

                    <div class="empty-state search-empty-msg" style="display:none;">
                        <i class="fas fa-search"></i>
                        <h3>Data Tidak Ditemukan</h3>
                        <p>Tidak ada sub kegiatan yang sesuai dengan filter atau kata kunci pencarian.</p>
                    </div>

                    <div class="ledger-total-bar akumulasi-total">
                        <div class="total-label">Total Akumulasi {{ $tahun_aktif }}</div>
                        <div class="metric-numbers">
                            <div class="metric-kv"><span>Target IK:</span><strong>{{ number_format($akumTargetIk, 0, ',', '.') }}</strong></div>
                            <div class="metric-kv"><span>Realisasi IK:</span><strong>{{ number_format($akumRealIk, 0, ',', '.') }}</strong></div>
                        </div>
                        <div class="metric-numbers">
                            <div class="metric-kv"><span>Target KEU:</span><strong>{{ number_format($akumTargetKeu, 0, ',', '.') }}</strong></div>
                            <div class="metric-kv"><span>Realisasi KEU:</span><strong>{{ number_format($akumRealKeu, 0, ',', '.') }}</strong></div>
                        </div>
                        <div style="font-size:12px; font-weight:700; color:#0f3b5e; text-align:right;">
                            Serapan: {{ number_format($akumSerapanKeu, 2, ',', '.') }}%
                        </div>
                    </div>
                </div>
                @endif
            </div>

            @if($data_akumulasi->isNotEmpty())
            <div class="legend-bar">
                <div class="legend-group">
                    <span class="legend-group-title">Predikat:</span>
                    <span><span class="predikat-badge predikat-istimewa">ISTIMEWA</span> &gt;100%</span>
                    <span><span class="predikat-badge predikat-baik">BAIK</span> 80–100%</span>
                    <span><span class="predikat-badge predikat-butuh">BUTUH PERBAIKAN</span> 60–80%</span>
                    <span><span class="predikat-badge predikat-kurang">KURANG</span> 20–60%</span>
                    <span><span class="predikat-badge predikat-sangat">SANGAT KURANG</span> &gt;0–20%</span>
                </div>
                <div class="legend-group">
                    <span class="legend-group-title">Efisiensi:</span>
                    <span><span class="status-badge efisien">Efisien</span> IK &ge; KEU</span>
                    <span><span class="status-badge tidak-efisien">Tidak Efisien</span> IK &lt; KEU</span>
                    <span><span class="status-badge belum-ada">Belum Ada</span> 0</span>
                </div>
            </div>
            @endif
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var filterState = {
        bulanan: { query: '', status: 'all' },
        akumulasi: { query: '', status: 'all' }
    };

    function applyFilter(target) {
        var ledger = document.getElementById(target + 'Ledger');
        if (!ledger) return;

        var rows = ledger.querySelectorAll('.ledger-row');
        var emptyMsg = ledger.querySelector('.search-empty-msg');
        var countBadge = document.getElementById(target + 'VisibleCount');
        var state = filterState[target];
        var visible = 0;

        rows.forEach(function(row) {
            var haystack = (row.dataset.search || '').toLowerCase();
            var rowState = row.dataset.state || '';
            var matchQuery = !state.query || haystack.indexOf(state.query) !== -1;
            var matchStatus = state.status === 'all' || rowState === state.status;

            if (matchQuery && matchStatus) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }
        });

        if (countBadge) {
            countBadge.textContent = visible + ' data';
        }
        if (emptyMsg) {
            emptyMsg.style.display = visible === 0 && rows.length > 0 ? 'block' : 'none';
        }
    }

    document.querySelectorAll('.monev-search').forEach(function(input) {
        input.addEventListener('input', function() {
            var target = this.dataset.target;
            filterState[target].query = this.value.trim().toLowerCase();
            applyFilter(target);
        });
    });

    document.querySelectorAll('.quick-status-group').forEach(function(group) {
        var target = group.dataset.target;
        group.querySelectorAll('.btn-quick-filter').forEach(function(btn) {
            btn.addEventListener('click', function() {
                group.querySelectorAll('.btn-quick-filter').forEach(function(b) {
                    b.classList.remove('active');
                });
                this.classList.add('active');
                filterState[target].status = this.dataset.filter || 'all';
                applyFilter(target);
            });
        });
    });
});
</script>
@endsection
