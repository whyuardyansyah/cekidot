@extends('layouts.admin')

@section('title', 'Monev - CEKIDOT')

@section('styles')
<style>
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
        flex-wrap: wrap;
        gap: 12px;
    }
    .header h1 {
        font-size: 24px;
        color: #0f3b5e;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .header h1 i { color: #eab308; }
    .header .info {
        color: #64748b;
        font-size: 14px;
    }
    .header .admin-welcome {
        font-size: 14px;
        color: #64748b;
    }
    .header .admin-welcome i { color: #eab308; margin-right: 4px; }

    .alert {
        padding: 10px 16px;
        border-radius: 8px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
    }
    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
    .alert-success i { color: #16a34a; }
    .alert-danger {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }
    .alert-danger i { color: #dc2626; }

    .filter-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e8ecf1;
        padding: 12px 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .filter-wrapper .filter-group {
        display: flex;
        align-items: center;
        gap: 4px;
        flex-wrap: wrap;
        justify-content: center;
    }
    .filter-wrapper .filter-group .btn-filter {
        padding: 4px 14px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        background: transparent;
        color: #64748b;
        text-decoration: none;
    }
    .filter-wrapper .filter-group .btn-filter:hover {
        background: #f1f5f9;
        color: #0f3b5e;
    }
    .filter-wrapper .filter-group .btn-filter.active {
        background: #0f3b5e;
        color: #ffffff;
        box-shadow: 0 2px 8px rgba(15,59,94,0.2);
    }

    .tab-nav {
        display: flex;
        gap: 0;
        margin-bottom: 20px;
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e8ecf1;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .tab-nav .tab-btn {
        padding: 10px 28px;
        border: none;
        background: transparent;
        font-size: 14px;
        font-weight: 600;
        color: #64748b;
        cursor: pointer;
        transition: all 0.3s;
        font-family: inherit;
        text-decoration: none;
        border-bottom: 3px solid transparent;
    }
    .tab-nav .tab-btn:hover {
        background: #f8fafc;
        color: #0f3b5e;
    }
    .tab-nav .tab-btn.active {
        color: #0f3b5e;
        background: #f8fafc;
        border-bottom-color: #0f3b5e;
    }
    .tab-nav .tab-btn i { font-size: 15px; margin-right: 6px; }

    .tab-content { display: none; }
    .tab-content.active { display: block; }

    .table-section {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e8ecf1;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .table-section .table-header {
        padding: 14px 20px;
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .table-section .table-header .table-title {
        font-weight: 700;
        color: #0f3b5e;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .table-section .table-header .table-title i { color: #eab308; }

    .table-scroll {
        overflow-x: auto;
        padding: 0 4px;
    }
    .table-scroll table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        min-width: 1400px;
    }
    .table-scroll table th {
        text-align: center;
        padding: 8px 6px;
        background: #fafbfc;
        font-weight: 600;
        color: #1e293b;
        border-bottom: 1px solid #e2e8f0;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }
    .table-scroll table th:first-child { text-align: left; }
    .table-scroll table td {
        padding: 6px 4px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .table-scroll table tr:last-child td { border-bottom: none; }

    .table-scroll table .form-input {
        width: 100%;
        padding: 4px 6px;
        border: 1.5px solid #e2e8f0;
        border-radius: 4px;
        font-size: 12px;
        font-family: inherit;
        background: #fff;
        transition: border-color 0.3s;
        text-align: right;
    }
    .table-scroll table .form-input:focus {
        outline: none;
        border-color: #0f3b5e;
        box-shadow: 0 0 0 3px rgba(15,59,94,0.06);
    }
    .table-scroll table .form-input.text-left { text-align: left; }
    .table-scroll table .form-input.sumber-input {
        text-align: left;
        min-width: 120px;
    }
    .sumber-cell-stack {
        display: flex;
        flex-direction: column;
        gap: 6px;
        min-width: 225px;
    }
    .sumber-doc-existing {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        padding: 5px 8px;
        border-radius: 6px;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        font-size: 11px;
    }
    .sumber-doc-link {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #0f3b5e;
        font-weight: 600;
        text-decoration: none;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        max-width: 180px;
    }
    .sumber-doc-link:hover {
        text-decoration: underline;
        color: #1d4ed8;
    }
    .sumber-doc-link.ext-pdf i { color: #dc2626; }
    .sumber-doc-link.ext-word i { color: #2563eb; }
    .sumber-doc-link.ext-excel i { color: #16a34a; }
    .btn-delete-doc {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        border-radius: 4px;
        width: 20px;
        height: 20px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 11px;
        flex-shrink: 0;
        transition: 0.2s;
    }
    .btn-delete-doc:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }
    .sumber-file-picker {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
    }
    .sumber-file-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 9px;
        border-radius: 6px;
        background: #eff6ff;
        color: #1e40af;
        border: 1px dashed #93c5fd;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.2s;
        margin: 0;
    }
    .sumber-file-btn:hover {
        background: #dbeafe;
        border-color: #3b82f6;
    }
    .sumber-file-input {
        display: none;
    }
    .sumber-file-hint {
        font-size: 10px;
        color: #64748b;
        line-height: 1.3;
    }
    .sumber-file-error {
        font-size: 11px;
        color: #dc2626;
        font-weight: 600;
        display: none;
    }
    .sumber-file-clear {
        display: none;
        background: #e2e8f0;
        color: #475569;
        border: none;
        border-radius: 4px;
        padding: 2px 6px;
        font-size: 10px;
        font-weight: 600;
        cursor: pointer;
    }
    .sumber-file-clear:hover {
        background: #cbd5e1;
        color: #0f172a;
    }

    .table-scroll table .capaian-value {
        font-weight: 700;
    }
    .table-scroll table .capaian-value.istimewa { color: #1d4ed8; }
    .table-scroll table .capaian-value.baik { color: #16a34a; }
    .table-scroll table .capaian-value.butuh-perbaikan { color: #92400e; }
    .table-scroll table .capaian-value.kurang { color: #9a3412; }
    .table-scroll table .capaian-value.sangat-kurang { color: #dc2626; }
    .table-scroll table .capaian-value.belum-ada { color: #94a3b8; }

    .table-scroll table .btn-delete-row {
        background: none;
        border: none;
        color: #991b1b;
        cursor: pointer;
        padding: 2px 6px;
        border-radius: 4px;
        transition: 0.3s;
        font-size: 14px;
    }
    .table-scroll table .btn-delete-row:hover {
        background: #fef2f2;
        color: #dc2626;
    }

    .akumulasi-section {
        background: #ffffff;
        border-radius: 12px;
        border: 1px solid #e8ecf1;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    }
    .akumulasi-section .akumulasi-header {
        padding: 14px 20px;
        background: #f8fafc;
        border-bottom: 2px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }
    .akumulasi-section .akumulasi-header .akumulasi-title {
        font-weight: 700;
        color: #0f3b5e;
        font-size: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .akumulasi-section .akumulasi-header .akumulasi-title i { color: #eab308; }
    .akumulasi-section .akumulasi-header .akumulasi-auto {
        font-size: 12px;
        color: #16a34a;
        background: #d1fae5;
        padding: 4px 14px;
        border-radius: 20px;
        font-weight: 500;
    }
    .akumulasi-section .akumulasi-header .akumulasi-auto i { margin-right: 4px; }

    .akumulasi-section table {
        font-size: 12px;
        min-width: 1200px;
    }
    .akumulasi-section table th {
        text-align: center;
        padding: 8px 6px;
        background: #fafbfc;
        font-weight: 600;
        color: #1e293b;
        border-bottom: 1px solid #e2e8f0;
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        white-space: nowrap;
    }
    .akumulasi-section table td {
        padding: 6px 4px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .akumulasi-section table .capaian-value {
        font-weight: 700;
    }
    .akumulasi-section table .capaian-value.istimewa { color: #1d4ed8; }
    .akumulasi-section table .capaian-value.baik { color: #16a34a; }
    .akumulasi-section table .capaian-value.butuh-perbaikan { color: #92400e; }
    .akumulasi-section table .capaian-value.kurang { color: #9a3412; }
    .akumulasi-section table .capaian-value.sangat-kurang { color: #dc2626; }
    .akumulasi-section table .capaian-value.belum-ada { color: #94a3b8; }

    .akumulasi-section .predikat-badge {
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
    }
    .akumulasi-section .predikat-badge.istimewa { background: #dbeafe; color: #1d4ed8; }
    .akumulasi-section .predikat-badge.baik { background: #d1fae5; color: #065f46; }
    .akumulasi-section .predikat-badge.butuh-perbaikan { background: #fef3c7; color: #92400e; }
    .akumulasi-section .predikat-badge.kurang { background: #ffedd5; color: #9a3412; }
    .akumulasi-section .predikat-badge.sangat-kurang { background: #fef2f2; color: #991b1b; }
    .akumulasi-section .predikat-badge.belum-ada { background: #f1f5f9; color: #64748b; }

    .akumulasi-section .status-badge {
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 700;
        display: inline-block;
        white-space: nowrap;
    }
    .akumulasi-section .status-badge.efisien { background: #d1fae5; color: #065f46; }
    .akumulasi-section .status-badge.tidak-efisien { background: #fef2f2; color: #991b1b; }
    .akumulasi-section .status-badge.belum-ada { background: #f1f5f9; color: #64748b; }

    .btn {
        padding: 6px 18px;
        border: none;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: inherit;
    }
    .btn-primary {
        background: #0f3b5e;
        color: #fff;
    }
    .btn-primary:hover {
        background: #0a2a44;
        transform: translateY(-1px);
    }
    .btn-success {
        background: #16a34a;
        color: #fff;
    }
    .btn-success:hover {
        background: #15803d;
        transform: translateY(-1px);
    }

    .btn-save {
        padding: 10px 36px;
        background: #0f3b5e;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-family: inherit;
    }
    .btn-save:hover {
        background: #0a2a44;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(15,59,94,0.3);
    }

    .confirm-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.6);
        backdrop-filter: blur(6px);
        -webkit-backdrop-filter: blur(6px);
        z-index: 99999;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    .confirm-overlay.show { display: flex; }
    .confirm-box {
        background: #ffffff;
        border-radius: 20px;
        padding: 32px 36px;
        max-width: 440px;
        width: 100%;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        animation: slideUp 0.3s ease;
    }
    @keyframes slideUp {
        from { transform: translateY(30px) scale(0.95); opacity: 0; }
        to { transform: translateY(0) scale(1); opacity: 1; }
    }
    .confirm-box .confirm-icon {
        font-size: 56px;
        margin-bottom: 12px;
        color: #dc2626;
    }
    .confirm-box .confirm-title {
        font-size: 20px;
        font-weight: 700;
        color: #0f3b5e;
        margin-bottom: 8px;
    }
    .confirm-box .confirm-text {
        font-size: 14px;
        color: #64748b;
        margin-bottom: 20px;
        line-height: 1.6;
    }
    .confirm-box .confirm-text .highlight {
        color: #dc2626;
        font-weight: 600;
    }
    .confirm-box .confirm-actions {
        display: flex;
        gap: 10px;
        justify-content: center;
    }
    .confirm-box .confirm-actions .confirm-btn {
        padding: 10px 28px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s;
    }
    .confirm-box .confirm-actions .confirm-btn-cancel {
        background: #f1f5f9;
        color: #475569;
    }
    .confirm-box .confirm-actions .confirm-btn-cancel:hover {
        background: #e2e8f0;
    }
    .confirm-box .confirm-actions .confirm-btn-confirm {
        background: #dc2626;
        color: #fff;
    }
    .confirm-box .confirm-actions .confirm-btn-confirm:hover {
        background: #b91c1c;
        transform: scale(1.02);
    }

    @media (max-width: 992px) {
        .filter-wrapper { padding: 12px 16px; }
        .filter-wrapper .filter-group .btn-filter { padding: 5px 12px; font-size: 12px; }
    }
    @media (max-width: 768px) {
        .header { flex-direction: column; align-items: flex-start; }
        .filter-wrapper { padding: 10px 12px; gap: 10px; }
        .filter-wrapper .filter-group { gap: 5px; }
        .filter-wrapper .filter-group .btn-filter { padding: 5px 10px; font-size: 11px; }
        .tab-nav { flex-wrap: wrap; gap: 8px; }
        .tab-nav .tab-btn { flex: 1 1 0; justify-content: center; padding: 9px 14px; font-size: 13px; }
        .table-scroll table { font-size: 11.5px; min-width: 1120px; }
        .table-scroll table .form-input { font-size: 12px; padding: 5px 7px; min-height: 32px; }
        .akumulasi-section table { font-size: 11.5px; min-width: 980px; }
        .table-section .table-header { flex-direction: column; align-items: stretch; gap: 10px; padding: 12px 14px; }
        .table-section .table-header .table-actions { justify-content: stretch; flex-wrap: wrap; gap: 8px; width: 100%; }
        .table-section .table-header .table-actions .btn { flex: 1 1 130px; justify-content: center; padding: 8px 12px; font-size: 12.5px; }
        .akumulasi-section .akumulasi-header { flex-direction: column; align-items: stretch; padding: 12px 14px; }
        .akumulasi-section .akumulasi-header .akumulasi-auto { text-align: center; }
        .confirm-box { padding: 24px 20px; max-width: 360px; }
        .confirm-box .confirm-icon { font-size: 44px; }
        .confirm-box .confirm-title { font-size: 18px; }
    }
    @media (max-width: 480px) {
        .header h1 { font-size: 18px; }
        .filter-wrapper .filter-group .btn-filter { padding: 5px 9px; font-size: 10.5px; }
        .tab-nav .tab-btn { padding: 8px 10px; font-size: 12px; }
        .table-scroll table { font-size: 11px; min-width: 1060px; }
        .table-scroll table .form-input { font-size: 12px; padding: 5px 6px; }
        .akumulasi-section table { font-size: 11px; min-width: 920px; }
        .confirm-box { padding: 20px 16px; max-width: 320px; }
        .confirm-box .confirm-icon { font-size: 38px; }
        .confirm-box .confirm-title { font-size: 16px; }
        .confirm-box .confirm-text { font-size: 13px; }
        .confirm-box .confirm-actions { flex-wrap: wrap; }
        .confirm-box .confirm-actions .confirm-btn { flex: 1 1 110px; justify-content: center; padding: 9px 14px; font-size: 12px; }
    }
</style>
@endsection

@section('content')
@php
    $admin_nama = auth()->user()->nama_admin ?? 'Admin';
@endphp

<div class="header">
    <div>
        <h1><i class="fas fa-chart-pie"></i> Monitoring & Evaluasi</h1>
        <span class="info">Kelola data monitoring dan evaluasi kinerja</span>
    </div>
    <div class="admin-welcome">
        <i class="fas fa-user-circle"></i> {{ $admin_nama }}
    </div>
</div>

@if(session('success'))
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="alert alert-danger">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
</div>
@endif
@if($errors->any())
<div class="alert alert-danger">
    <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
</div>
@endif

<!-- Filter -->
<div class="filter-wrapper">
    <div class="filter-group">
        @foreach($tahun_list as $t)
        <a href="{{ route('admin.monev.index', ['tahun' => $t, 'bulan' => $bulan_aktif, 'tab' => $tab_aktif]) }}" class="btn-filter {{ $tahun_aktif == $t ? 'active' : '' }}">
            {{ $t }}
        </a>
        @endforeach
    </div>
    
    @if($tab_aktif == 'bulanan')
    <div class="filter-group">
        @php $bulan_index = 0; @endphp
        @foreach($bulan_list as $b)
        <a href="{{ route('admin.monev.index', ['tahun' => $tahun_aktif, 'bulan' => $b, 'tab' => $tab_aktif]) }}" class="btn-filter {{ $bulan_aktif == $b ? 'active' : '' }}">
            {{ $bulan_singkat[$bulan_index] }}
        </a>
        @php $bulan_index++; @endphp
        @endforeach
    </div>
    @endif
</div>

<!-- Tab Navigation -->
<div class="tab-nav">
    <a href="{{ route('admin.monev.index', ['tahun' => $tahun_aktif, 'bulan' => $bulan_aktif, 'tab' => 'bulanan']) }}" class="tab-btn {{ $tab_aktif == 'bulanan' ? 'active' : '' }}">
        <i class="fas fa-list"></i> Input Data
    </a>
    <a href="{{ route('admin.monev.index', ['tahun' => $tahun_aktif, 'bulan' => $bulan_aktif, 'tab' => 'akumulasi']) }}" class="tab-btn {{ $tab_aktif == 'akumulasi' ? 'active' : '' }}">
        <i class="fas fa-calculator"></i> Akumulasi
    </a>
</div>

<!-- Tab: Input Data -->
<div class="tab-content {{ $tab_aktif == 'bulanan' ? 'active' : '' }}">
    <form method="post" enctype="multipart/form-data" autocomplete="off" id="mainForm" action="{{ route('admin.monev.update') }}">
        @csrf
        <input type="hidden" name="tahun" value="{{ $tahun_aktif }}">
        <input type="hidden" name="bulan" value="{{ $bulan_aktif }}">
        <input type="hidden" name="tab" value="{{ $tab_aktif }}">

        <div class="table-section">
            <div class="table-header">
                <div class="table-title">
                    <i class="fas fa-list"></i> {{ $bulan_aktif }} {{ $tahun_aktif }}
                </div>
                <div class="table-actions">
                    <button type="button" class="btn btn-primary" onclick="addRow()">
                        <i class="fas fa-plus"></i> Tambah Baris
                    </button>
                    <button type="submit" name="save_bulanan" value="1" class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </div>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th style="width:30px;">No</th>
                            <th style="min-width:150px; text-align:left;">Sub Kegiatan</th>
                            <th style="min-width:150px; text-align:left;">Indikator</th>
                            <th style="width:80px;">Target<br><small>IK</small></th>
                            <th style="width:90px;">Target<br><small>KEU</small></th>
                            <th style="width:80px;">Realisasi<br><small>IK</small></th>
                            <th style="width:90px;">Realisasi<br><small>KEU</small></th>
                            <th style="width:80px;">Capaian<br><small>IK</small></th>
                            <th style="width:90px;">Capaian<br><small>KEU</small></th>
                            <th style="min-width:245px; text-align:left;">Sumber Data (Link / Dokumen)</th>
                            <th style="min-width:130px; text-align:left;">Faktor Penghambat</th>
                            <th style="min-width:130px; text-align:left;">Faktor Pendukung</th>
                            <th style="width:35px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        @if($data_bulanan->isEmpty())
                        <tr id="row_new">
                            <td class="text-center">1</td>
                            <td><input type="text" name="data[new][sub_kegiatan]" class="form-input text-left" placeholder="Sub kegiatan" style="width:100%;"></td>
                            <td><input type="text" name="data[new][indikator]" class="form-input text-left" placeholder="Indikator" style="width:100%;"></td>
                            <td><input type="text" name="data[new][target_ik]" class="form-input" placeholder="0" oninput="formatNumber(this)" data-id="new" data-type="target_ik"></td>
                            <td><input type="text" name="data[new][target_keu]" class="form-input" placeholder="0" oninput="formatNumber(this)" data-id="new" data-type="target_keu"></td>
                            <td><input type="text" name="data[new][realisasi_ik]" class="form-input" placeholder="0" oninput="formatNumber(this)" data-id="new" data-type="realisasi_ik"></td>
                            <td><input type="text" name="data[new][realisasi_keu]" class="form-input" placeholder="0" oninput="formatNumber(this)" data-id="new" data-type="realisasi_keu"></td>
                            <td class="text-center"><span class="capaian-value belum-ada" data-capaian="new_ik">0%</span></td>
                            <td class="text-center"><span class="capaian-value belum-ada" data-capaian="new_keu">0%</span></td>
                            <td>
                                <div class="sumber-cell-stack">
                                    <input type="text" name="data[new][sumber_data]" class="form-input text-left sumber-input" placeholder="https://..." style="width:100%;">
                                    <div class="sumber-file-picker">
                                        <label class="sumber-file-btn">
                                            <i class="fas fa-paperclip"></i> Pilih Dokumen
                                            <input type="file" name="file_sumber[new]" class="sumber-file-input" accept=".pdf,.doc,.docx,.xls,.xlsx" onchange="onMonevFileChange(this)">
                                        </label>
                                        <button type="button" class="sumber-file-clear" onclick="clearMonevFileSelection(this)">Batal</button>
                                        <span class="sumber-file-hint">Word/Excel/PDF (Maks 2MB)</span>
                                    </div>
                                    <span class="sumber-file-error"></span>
                                </div>
                            </td>
                            <td><input type="text" name="data[new][faktor_penghambat]" class="form-input text-left" placeholder="Faktor penghambat" style="width:100%;"></td>
                            <td><input type="text" name="data[new][faktor_pendukung]" class="form-input text-left" placeholder="Faktor pendukung" style="width:100%;"></td>
                            <td class="text-center">
                                <button type="button" class="btn-delete-row" onclick="confirmDelete(this)" title="Hapus" data-row="baris baru">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @else
                        @php $no = 1; @endphp
                        @foreach($data_bulanan as $row)
                        @php
                            $pred_ik = App\Http\Controllers\Admin\MonevController::getPredikatStatic($row->capaian_ik);
                            $pred_keu = App\Http\Controllers\Admin\MonevController::getPredikatStatic($row->capaian_keu);
                            $row_label = !empty($row->sub_kegiatan) ? $row->sub_kegiatan : 'baris ke-' . $no;
                            $fileSumberName = !empty($row->file_sumber) ? basename((string) $row->file_sumber) : '';
                            $fileSumberExt = $fileSumberName !== '' ? strtolower(pathinfo($fileSumberName, PATHINFO_EXTENSION)) : '';
                            $fileSumberIconFa = match (true) {
                                $fileSumberExt === 'pdf' => 'fa-file-pdf',
                                in_array($fileSumberExt, ['doc', 'docx'], true) => 'fa-file-word',
                                in_array($fileSumberExt, ['xls', 'xlsx'], true) => 'fa-file-excel',
                                default => 'fa-file-alt',
                            };
                            $fileSumberExtClass = match (true) {
                                $fileSumberExt === 'pdf' => 'ext-pdf',
                                in_array($fileSumberExt, ['doc', 'docx'], true) => 'ext-word',
                                in_array($fileSumberExt, ['xls', 'xlsx'], true) => 'ext-excel',
                                default => '',
                            };
                        @endphp
                        <tr id="row_{{ $row->id }}">
                            <td class="text-center">{{ $no++ }}</td>
                            <td><input type="text" name="data[{{ $row->id }}][sub_kegiatan]" value="{{ $row->sub_kegiatan }}" class="form-input text-left" style="width:100%;"></td>
                            <td><input type="text" name="data[{{ $row->id }}][indikator]" value="{{ $row->indikator }}" class="form-input text-left" style="width:100%;"></td>
                            <td><input type="text" name="data[{{ $row->id }}][target_ik]" value="{{ number_format($row->target_ik, 0, ',', '.') }}" class="form-input" oninput="formatNumber(this)" data-id="{{ $row->id }}" data-type="target_ik"></td>
                            <td><input type="text" name="data[{{ $row->id }}][target_keu]" value="{{ number_format($row->target_keu, 0, ',', '.') }}" class="form-input" oninput="formatNumber(this)" data-id="{{ $row->id }}" data-type="target_keu"></td>
                            <td><input type="text" name="data[{{ $row->id }}][realisasi_ik]" value="{{ number_format($row->realisasi_ik, 0, ',', '.') }}" class="form-input" oninput="formatNumber(this)" data-id="{{ $row->id }}" data-type="realisasi_ik"></td>
                            <td><input type="text" name="data[{{ $row->id }}][realisasi_keu]" value="{{ number_format($row->realisasi_keu, 0, ',', '.') }}" class="form-input" oninput="formatNumber(this)" data-id="{{ $row->id }}" data-type="realisasi_keu"></td>
                            <td class="text-center"><span class="capaian-value {{ $pred_ik['class'] }}" data-capaian="{{ $row->id }}_ik">{{ number_format($row->capaian_ik, 2, ',', '.') }}%</span></td>
                            <td class="text-center"><span class="capaian-value {{ $pred_keu['class'] }}" data-capaian="{{ $row->id }}_keu">{{ number_format($row->capaian_keu, 2, ',', '.') }}%</span></td>
                            <td>
                                <div class="sumber-cell-stack">
                                    <input type="text" name="data[{{ $row->id }}][sumber_data]" value="{{ $row->sumber_data ?? '' }}" class="form-input text-left sumber-input" placeholder="https://..." style="width:100%;">
                                    @if($fileSumberName !== '')
                                    <div class="sumber-doc-existing">
                                        <a href="{{ asset('storage/uploads/monev/' . $fileSumberName) }}" target="_blank" rel="noopener noreferrer" class="sumber-doc-link {{ $fileSumberExtClass }}" title="{{ $fileSumberName }}">
                                            <i class="fas {{ $fileSumberIconFa }}"></i>
                                            <span>{{ $fileSumberName }}</span>
                                        </a>
                                        <button type="button" class="btn-delete-doc" onclick="confirmDeleteFile({{ $row->id }}, this)" data-row="{{ $row_label }}" data-file="{{ $fileSumberName }}" title="Hapus Dokumen">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                    @endif
                                    <div class="sumber-file-picker">
                                        <label class="sumber-file-btn">
                                            <i class="fas fa-paperclip"></i> {{ $fileSumberName !== '' ? 'Ganti Dokumen' : 'Pilih Dokumen' }}
                                            <input type="file" name="file_sumber[{{ $row->id }}]" class="sumber-file-input" accept=".pdf,.doc,.docx,.xls,.xlsx" onchange="onMonevFileChange(this)">
                                        </label>
                                        <button type="button" class="sumber-file-clear" onclick="clearMonevFileSelection(this)">Batal</button>
                                        <span class="sumber-file-hint">Word/Excel/PDF (Maks 2MB)</span>
                                    </div>
                                    <span class="sumber-file-error"></span>
                                </div>
                            </td>
                            <td><input type="text" name="data[{{ $row->id }}][faktor_penghambat]" value="{{ $row->faktor_penghambat ?? '' }}" class="form-input text-left" style="width:100%;"></td>
                            <td><input type="text" name="data[{{ $row->id }}][faktor_pendukung]" value="{{ $row->faktor_pendukung ?? '' }}" class="form-input text-left" style="width:100%;"></td>
                            <td class="text-center">
                                <button type="button" class="btn-delete-row" onclick="confirmDelete(this, {{ $row->id }})" title="Hapus" data-row="{{ $row_label }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </form>
</div>

<!-- Tab: Akumulasi -->
<div class="tab-content {{ $tab_aktif == 'akumulasi' ? 'active' : '' }}">
    <div class="akumulasi-section">
        <div class="akumulasi-header">
            <div class="akumulasi-title">
                <i class="fas fa-calculator"></i> Akumulasi Tahunan {{ $tahun_aktif }}
                <span style="font-size:11px; font-weight:400; color:#64748b; margin-left:8px;">
                    (Per Baris - Tidak Digabung)
                </span>
            </div>
            <span class="akumulasi-auto">
                <i class="fas fa-sync"></i> Otomatis diperbarui
            </span>
        </div>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th style="width:30px;">No</th>
                        <th style="min-width:150px; text-align:left;">Sub Kegiatan</th>
                        <th style="min-width:150px; text-align:left;">Indikator</th>
                        <th style="width:80px;">Target<br><small>IK</small></th>
                        <th style="width:90px;">Target<br><small>KEU</small></th>
                        <th style="width:80px;">Realisasi<br><small>IK</small></th>
                        <th style="width:90px;">Realisasi<br><small>KEU</small></th>
                        <th style="width:80px;">Capaian<br><small>IK</small></th>
                        <th style="width:90px;">Capaian<br><small>KEU</small></th>
                        <th style="width:85px;">Predikat<br><small>IK</small></th>
                        <th style="width:85px;">Predikat<br><small>KEU</small></th>
                        <th style="width:85px;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @if($data_akumulasi->isEmpty())
                    <tr>
                        <td colspan="12" class="text-center" style="padding:30px; color:#94a3b8;">
                            <i class="fas fa-info-circle"></i> Belum ada data akumulasi. Simpan data bulanan untuk menghitung otomatis.
                        </td>
                    </tr>
                    @else
                    @php $no = 1; @endphp
                    @foreach($data_akumulasi as $row)
                    @php
                        $pred_ik = App\Http\Controllers\Admin\MonevController::getPredikatStatic($row->capaian_ik);
                        $pred_keu = App\Http\Controllers\Admin\MonevController::getPredikatStatic($row->capaian_keu);
                    @endphp
                    <tr>
                        <td class="text-center">{{ $no++ }}</td>
                        <td>{{ $row->sub_kegiatan }}</td>
                        <td>{{ $row->indikator }}</td>
                        <td class="text-right">{{ number_format($row->target_ik, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($row->target_keu, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($row->realisasi_ik, 0, ',', '.') }}</td>
                        <td class="text-right">{{ number_format($row->realisasi_keu, 0, ',', '.') }}</td>
                        <td class="text-center"><span class="capaian-value {{ $pred_ik['class'] }}">{{ number_format($row->capaian_ik, 2, ',', '.') }}%</span></td>
                        <td class="text-center"><span class="capaian-value {{ $pred_keu['class'] }}">{{ number_format($row->capaian_keu, 2, ',', '.') }}%</span></td>
                        <td class="text-center"><span class="predikat-badge {{ $pred_ik['class'] }}">{{ $pred_ik['label'] }}</span></td>
                        <td class="text-center"><span class="predikat-badge {{ $pred_keu['class'] }}">{{ $pred_keu['label'] }}</span></td>
                        <td class="text-center"><span class="status-badge {{ strtolower(str_replace(' ', '-', $row->status)) }}">{{ $row->status }}</span></td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Confirm Delete Popup -->
<div class="confirm-overlay" id="confirmOverlay">
    <div class="confirm-box">
        <div class="confirm-icon"><i class="fas fa-exclamation-triangle"></i></div>
        <div class="confirm-title" id="confirmModalTitle">Hapus Data?</div>
        <div class="confirm-text" id="confirmModalDesc">
            Apakah Anda yakin ingin menghapus baris data <span class="highlight" id="confirmRowInfo">ini</span>?
            <br><small style="color:#94a3b8;" id="confirmModalNote">Data yang dihapus tidak dapat dikembalikan.</small>
        </div>
        <div class="confirm-actions">
            <button class="confirm-btn confirm-btn-cancel" onclick="closeConfirm()">
                <i class="fas fa-times"></i> Batal
            </button>
            <button class="confirm-btn confirm-btn-confirm" id="confirmDeleteBtn">
                <i class="fas fa-trash"></i> Ya, Hapus!
            </button>
        </div>
    </div>
</div>

<script>
// ===== CONFIRM DELETE =====
var deleteId = null;
var deleteFileId = null;
var deleteBtn = null;

function confirmDelete(btn, id) {
    var rowInfo = btn.getAttribute('data-row') || 'ini';
    document.getElementById('confirmModalTitle').textContent = 'Hapus Data?';
    document.getElementById('confirmModalDesc').innerHTML = 'Apakah Anda yakin ingin menghapus baris data <span class="highlight" id="confirmRowInfo"></span>?<br><small style="color:#94a3b8;">Data yang dihapus tidak dapat dikembalikan.</small>';
    document.getElementById('confirmRowInfo').textContent = '"' + rowInfo + '"';

    deleteId = id || null;
    deleteFileId = null;
    deleteBtn = btn;

    document.getElementById('confirmOverlay').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function confirmDeleteFile(id, btn) {
    var rowInfo = btn.getAttribute('data-row') || 'ini';
    var fileName = btn.getAttribute('data-file') || 'dokumen';
    document.getElementById('confirmModalTitle').textContent = 'Hapus Dokumen?';
    document.getElementById('confirmModalDesc').innerHTML = 'Apakah Anda yakin ingin menghapus dokumen <span class="highlight" id="confirmRowInfo"></span>?<br><small style="color:#94a3b8;">File akan dihapus permanen dari penyimpanan server.</small>';
    document.getElementById('confirmRowInfo').textContent = '"' + fileName + '" (' + rowInfo + ')';

    deleteId = null;
    deleteFileId = id;
    deleteBtn = null;

    document.getElementById('confirmOverlay').classList.add('show');
    document.body.style.overflow = 'hidden';
}

function closeConfirm() {
    document.getElementById('confirmOverlay').classList.remove('show');
    document.body.style.overflow = '';
    deleteId = null;
    deleteFileId = null;
    deleteBtn = null;
}

document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (deleteFileId !== null) {
        var fileForm = document.createElement('form');
        fileForm.method = 'POST';
        fileForm.action = '{{ route('admin.monev.delete.file') }}';

        var fileFields = {
            id: String(deleteFileId),
            tahun: @json($tahun_aktif),
            bulan: @json($bulan_aktif),
            tab: @json($tab_aktif),
            _token: '{{ csrf_token() }}'
        };
        Object.keys(fileFields).forEach(function(key) {
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = fileFields[key];
            fileForm.appendChild(input);
        });

        document.body.appendChild(fileForm);
        fileForm.submit();
    } else if (deleteId !== null) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route('admin.monev.delete') }}';

        var fields = {
            delete_id: String(deleteId),
            tahun: @json($tahun_aktif),
            bulan: @json($bulan_aktif),
            tab: @json($tab_aktif),
            _token: '{{ csrf_token() }}'
        };
        Object.keys(fields).forEach(function(key) {
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = key;
            input.value = fields[key];
            form.appendChild(input);
        });

        document.body.appendChild(form);
        form.submit();
    } else if (deleteBtn !== null) {
        var tr = deleteBtn.closest('tr');
        if (tr) {
            tr.remove();
            updateRowNumbers();
        }
        closeConfirm();
    }
});

// ===== VALIDATE MONEV DOCUMENT UPLOAD (WORD / EXCEL / PDF, MAX 2 MB) =====
var MONEV_MAX_DOC_BYTES = 2 * 1024 * 1024;
var MONEV_ALLOWED_DOC_EXTS = ['pdf', 'doc', 'docx', 'xls', 'xlsx'];

function onMonevFileChange(input) {
    var stack = input.closest('.sumber-cell-stack');
    if (!stack) return;
    var hintEl = stack.querySelector('.sumber-file-hint');
    var clearBtn = stack.querySelector('.sumber-file-clear');
    var errorEl = stack.querySelector('.sumber-file-error');

    if (errorEl) {
        errorEl.style.display = 'none';
        errorEl.textContent = '';
    }

    if (!input.files || input.files.length === 0) {
        if (hintEl) hintEl.textContent = 'Word/Excel/PDF (Maks 2MB)';
        if (clearBtn) clearBtn.style.display = 'none';
        return;
    }

    var file = input.files[0];
    var parts = (file.name || '').split('.');
    var ext = parts.length > 1 ? parts.pop().toLowerCase() : '';

    if (MONEV_ALLOWED_DOC_EXTS.indexOf(ext) === -1) {
        input.value = '';
        if (hintEl) hintEl.textContent = 'Word/Excel/PDF (Maks 2MB)';
        if (clearBtn) clearBtn.style.display = 'none';
        if (errorEl) {
            errorEl.textContent = 'Format harus Word (.doc/.docx), Excel (.xls/.xlsx), atau PDF.';
            errorEl.style.display = 'block';
        }
        return;
    }

    if (file.size > MONEV_MAX_DOC_BYTES) {
        input.value = '';
        if (hintEl) hintEl.textContent = 'Word/Excel/PDF (Maks 2MB)';
        if (clearBtn) clearBtn.style.display = 'none';
        if (errorEl) {
            errorEl.textContent = 'Ukuran file melebihi batas maksimal 2 MB.';
            errorEl.style.display = 'block';
        }
        return;
    }

    var sizeText = file.size >= 1024 * 1024
        ? (file.size / (1024 * 1024)).toFixed(2).replace('.', ',') + ' MB'
        : Math.max(1, Math.round(file.size / 1024)) + ' KB';

    if (hintEl) hintEl.textContent = file.name + ' (' + sizeText + ')';
    if (clearBtn) clearBtn.style.display = 'inline-block';
}

function clearMonevFileSelection(btn) {
    var stack = btn.closest('.sumber-cell-stack');
    if (!stack) return;
    var input = stack.querySelector('input[type="file"]');
    var hintEl = stack.querySelector('.sumber-file-hint');
    var errorEl = stack.querySelector('.sumber-file-error');

    if (input) input.value = '';
    if (hintEl) hintEl.textContent = 'Word/Excel/PDF (Maks 2MB)';
    if (errorEl) {
        errorEl.style.display = 'none';
        errorEl.textContent = '';
    }
    btn.style.display = 'none';
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeConfirm();
    }
});

// ===== FORMAT NUMBER & UPDATE CAPAIAN =====
function formatNumber(input) {
    var val = input.value.replace(/\./g, '').replace(',', '.');
    var num = parseFloat(val) || 0;
    input.value = num.toLocaleString('id-ID');
    updateCapaian(input);
}

function updateCapaian(input) {
    var row = input.closest('tr');
    if (!row) return;
    
    var id = input.dataset.id || 'new';
    var inputs = row.querySelectorAll('input[type="text"]');
    var target_ik = 0, target_keu = 0, realisasi_ik = 0, realisasi_keu = 0;
    
    inputs.forEach(function(inp) {
        var val = parseFloat(inp.value.replace(/\./g, '').replace(',', '.')) || 0;
        var dtype = inp.dataset.type || '';
        if (dtype === 'target_ik') target_ik = val;
        else if (dtype === 'target_keu') target_keu = val;
        else if (dtype === 'realisasi_ik') realisasi_ik = val;
        else if (dtype === 'realisasi_keu') realisasi_keu = val;
    });
    
    var capaian_ik = 0;
    if (target_ik > 0) capaian_ik = (realisasi_ik / target_ik) * 100;
    
    var capaian_keu = 0;
    if (target_keu > 0) capaian_keu = (realisasi_keu / target_keu) * 100;
    
    var capIk = row.querySelector('[data-capaian="' + id + '_ik"]');
    var capKeu = row.querySelector('[data-capaian="' + id + '_keu"]');
    
    if (capIk) {
        var predClass = getPredikatClass(capaian_ik);
        capIk.textContent = capaian_ik.toFixed(2).replace('.', ',') + '%';
        capIk.className = 'capaian-value ' + predClass;
    }
    if (capKeu) {
        var predClassKeu = getPredikatClass(capaian_keu);
        capKeu.textContent = capaian_keu.toFixed(2).replace('.', ',') + '%';
        capKeu.className = 'capaian-value ' + predClassKeu;
    }
}

function getPredikatClass(capaian) {
    if (capaian > 100) return 'istimewa';
    if (capaian >= 80) return 'baik';
    if (capaian >= 60) return 'butuh-perbaikan';
    if (capaian >= 20) return 'kurang';
    if (capaian > 0) return 'sangat-kurang';
    return 'belum-ada';
}

// ===== ADD ROW =====
var newRowCounter = 0;

function addRow() {
    var tbody = document.getElementById('tableBody');
    var no = tbody.querySelectorAll('tr').length + 1;
    newRowCounter += 1;
    var newId = 'new_' + Date.now() + '_' + newRowCounter;
    
    var tr = document.createElement('tr');
    tr.id = 'row_' + newId;
    tr.innerHTML = `
        <td class="text-center">${no}</td>
        <td><input type="text" name="data[${newId}][sub_kegiatan]" class="form-input text-left" placeholder="Sub kegiatan" style="width:100%;"></td>
        <td><input type="text" name="data[${newId}][indikator]" class="form-input text-left" placeholder="Indikator" style="width:100%;"></td>
        <td><input type="text" name="data[${newId}][target_ik]" class="form-input" placeholder="0" oninput="formatNumber(this)" data-id="${newId}" data-type="target_ik"></td>
        <td><input type="text" name="data[${newId}][target_keu]" class="form-input" placeholder="0" oninput="formatNumber(this)" data-id="${newId}" data-type="target_keu"></td>
        <td><input type="text" name="data[${newId}][realisasi_ik]" class="form-input" placeholder="0" oninput="formatNumber(this)" data-id="${newId}" data-type="realisasi_ik"></td>
        <td><input type="text" name="data[${newId}][realisasi_keu]" class="form-input" placeholder="0" oninput="formatNumber(this)" data-id="${newId}" data-type="realisasi_keu"></td>
        <td class="text-center"><span class="capaian-value belum-ada" data-capaian="${newId}_ik">0%</span></td>
        <td class="text-center"><span class="capaian-value belum-ada" data-capaian="${newId}_keu">0%</span></td>
        <td>
            <div class="sumber-cell-stack">
                <input type="text" name="data[${newId}][sumber_data]" class="form-input text-left sumber-input" placeholder="https://..." style="width:100%;">
                <div class="sumber-file-picker">
                    <label class="sumber-file-btn">
                        <i class="fas fa-paperclip"></i> Pilih Dokumen
                        <input type="file" name="file_sumber[${newId}]" class="sumber-file-input" accept=".pdf,.doc,.docx,.xls,.xlsx" onchange="onMonevFileChange(this)">
                    </label>
                    <button type="button" class="sumber-file-clear" onclick="clearMonevFileSelection(this)">Batal</button>
                    <span class="sumber-file-hint">Word/Excel/PDF (Maks 2MB)</span>
                </div>
                <span class="sumber-file-error"></span>
            </div>
        </td>
        <td><input type="text" name="data[${newId}][faktor_penghambat]" class="form-input text-left" placeholder="Faktor penghambat" style="width:100%;"></td>
        <td><input type="text" name="data[${newId}][faktor_pendukung]" class="form-input text-left" placeholder="Faktor pendukung" style="width:100%;"></td>
        <td class="text-center">
            <button type="button" class="btn-delete-row" onclick="confirmDelete(this)" title="Hapus" data-row="baris baru">
                <i class="fas fa-trash"></i>
            </button>
        </td>
    `;
    tbody.appendChild(tr);
    updateRowNumbers();
}

// ===== UPDATE ROW NUMBERS =====
function updateRowNumbers() {
    var rows = document.querySelectorAll('#tableBody tr');
    rows.forEach(function(row, index) {
        var td = row.querySelector('td:first-child');
        if (td) td.textContent = index + 1;
    });
}

// ===== AUTO HIDE SUCCESS ALERT =====
var successAlert = document.getElementById('successAlert');
if (successAlert) {
    setTimeout(function() {
        successAlert.style.display = 'none';
    }, 5000);
}

// ===== UPDATE CAPAIAN AWAL =====
document.addEventListener('DOMContentLoaded', function() {
    var inputs = document.querySelectorAll('#tableBody input[data-type]');
    inputs.forEach(function(input) {
        updateCapaian(input);
    });
});
</script>
@endsection