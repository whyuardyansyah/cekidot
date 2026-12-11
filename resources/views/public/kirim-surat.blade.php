@extends('layouts.app')

@section('title', 'Kirim Surat - CEKIDOT')

@section('styles')
<style>
    .kirim-surat-page {
        min-height: 100vh;
        padding-bottom: 64px;
        color: #1e293b;
        background: transparent;
    }

    /* ===== TOP INSTITUTIONAL HEADER ===== */
    .surat-header {
        position: relative;
        z-index: 1;
        background: #0f3b5e;
        color: #ffffff;
        padding: 34px 0 30px;
        border-bottom: 3px solid #eab308;
    }
    .surat-header-inner {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 20px;
        flex-wrap: wrap;
    }
    .surat-header-text {
        flex: 1;
        min-width: 280px;
    }
    .surat-header-text h1 {
        font-size: 30px;
        font-weight: 800;
        letter-spacing: -0.4px;
        margin: 0 0 6px;
        display: flex;
        align-items: center;
        gap: 11px;
        line-height: 1.2;
    }
    .surat-header-text h1 i {
        color: #eab308;
        font-size: 25px;
    }
    .surat-header-text p {
        font-size: 14px;
        color: rgba(255, 255, 255, 0.82);
        max-width: 660px;
        line-height: 1.6;
        margin: 0;
    }

    /* ===== WORKSPACE GRID ===== */
    .surat-workspace {
        margin-top: 26px;
    }
    .surat-layout-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.6fr) 330px;
        gap: 24px;
        align-items: start;
    }

    /* ===== MAIN FORM CARD ===== */
    .surat-form-card {
        background: #ffffff;
        border: 1px solid #dbe2ea;
        border-radius: 16px;
        padding: 28px 32px;
        box-shadow: 0 4px 20px rgba(15, 59, 94, 0.06);
    }

    .form-section {
        padding-bottom: 22px;
        margin-bottom: 22px;
        border-bottom: 1px solid #edf2f7;
    }
    .form-section:last-of-type {
        padding-bottom: 6px;
        margin-bottom: 0;
        border-bottom: none;
    }
    .section-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
    }
    .section-step-badge {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        background: #0f3b5e;
        color: #eab308;
        font-size: 12px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .section-heading h2 {
        font-size: 15px;
        font-weight: 700;
        color: #0f3b5e;
        margin: 0;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px 20px;
    }
    .form-grid .full-width {
        grid-column: 1 / -1;
    }

    .form-group {
        margin: 0;
        position: relative;
    }
    .form-group label {
        font-weight: 600;
        font-size: 12.5px;
        color: #1e293b;
        display: block;
        margin-bottom: 6px;
    }
    .form-group label .required {
        color: #dc2626;
        margin-left: 2px;
    }
    .form-group label .optional {
        color: #64748b;
        font-weight: 500;
        font-size: 11px;
    }

    .input-icon-wrap {
        position: relative;
    }
    .input-icon-wrap > i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 13.5px;
        pointer-events: none;
        transition: color 0.18s ease;
    }
    .input-icon-wrap:focus-within > i {
        color: #0f3b5e;
    }
    .input-icon-wrap input {
        padding-left: 38px !important;
    }
    .input-icon-wrap.is-locked > i {
        color: #64748b;
    }
    .form-group input.input-locked,
    .form-group input.input-locked:hover,
    .form-group input.input-locked:focus {
        background: #eef2f6;
        border-color: #cbd5e1;
        color: #334155;
        font-weight: 600;
        cursor: not-allowed;
        box-shadow: none;
        padding-right: 98px !important;
        user-select: none;
    }
    .input-lock-pill {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 9px;
        border-radius: 6px;
        background: #e2e8f0;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        pointer-events: none;
    }
    .input-lock-pill i {
        font-size: 10px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 10px 13px;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        font-size: 13.5px;
        font-family: inherit;
        background: #f8fafc;
        color: #0f172a;
        transition: border-color 0.18s ease, background-color 0.18s ease, box-shadow 0.18s ease;
    }
    .form-group input:hover,
    .form-group textarea:hover {
        background: #ffffff;
        border-color: #94a3b8;
    }
    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        background: #ffffff;
        border-color: #0f3b5e;
        box-shadow: 0 0 0 3px rgba(15, 59, 94, 0.1);
    }
    .form-group input.error,
    .form-group textarea.error {
        border-color: #dc2626;
        background: #fef2f2;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.08);
    }
    .form-group input.success,
    .form-group textarea.success {
        border-color: #16a34a;
        background: #ffffff;
    }
    .form-group textarea {
        min-height: 86px;
        resize: vertical;
        line-height: 1.5;
    }
    .form-group .hint {
        font-size: 11px;
        color: #64748b;
        display: block;
        margin-top: 5px;
    }
    .form-group .hint i {
        margin-right: 4px;
        color: #94a3b8;
    }
    .form-group .error-text {
        font-size: 11.5px;
        font-weight: 600;
        color: #dc2626;
        display: none;
        margin-top: 5px;
    }
    .form-group .error-text.show {
        display: block;
    }

    /* ===== FRIENDLY DROPZONE (MAX 2 MB) ===== */
    .file-upload-wrapper {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
    }
    .file-upload-wrapper input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
        z-index: 2;
    }
    .file-upload-wrapper .file-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 22px 18px;
        background: #f8fafc;
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .file-upload-wrapper:hover .file-label,
    .file-upload-wrapper.dragover .file-label {
        background: #eff6ff;
        border-color: #0f3b5e;
    }
    .upload-circle-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: #dbeafe;
        color: #0f3b5e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        margin-bottom: 2px;
    }
    .upload-main-txt {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f3b5e;
    }
    .upload-sub-txt {
        font-size: 11.5px;
        color: #64748b;
    }
    .upload-limit-pill {
        margin-top: 2px;
        font-size: 10.5px;
        font-weight: 700;
        color: #92400e;
        background: #fef3c7;
        border: 1px solid #fde68a;
        padding: 2px 10px;
        border-radius: 999px;
    }

    .file-preview-wrapper {
        display: none;
        align-items: center;
        gap: 12px;
        background: #f8fafc;
        padding: 12px 14px;
        border-radius: 11px;
        margin-top: 10px;
        border: 1px solid #cbd5e1;
    }
    .file-preview-wrapper.show {
        display: flex;
    }
    .file-preview-wrapper .file-icon {
        font-size: 24px;
        color: #0f3b5e;
        flex-shrink: 0;
        width: 36px;
        text-align: center;
    }
    .file-preview-wrapper .file-detail {
        flex: 1;
        min-width: 0;
    }
    .file-preview-wrapper .file-detail .name {
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .file-preview-wrapper .file-detail .info {
        font-size: 11.5px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 3px;
    }
    .file-preview-wrapper .file-detail .progress-bar {
        flex: 1;
        height: 4px;
        background: #e2e8f0;
        border-radius: 4px;
        overflow: hidden;
        max-width: 110px;
    }
    .file-preview-wrapper .file-detail .progress-bar .fill {
        height: 100%;
        width: 100%;
        background: #16a34a;
        border-radius: 4px;
    }
    .file-preview-wrapper .btn-remove-file {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        border-radius: 8px;
        padding: 6px 11px;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        font-family: inherit;
        transition: 0.18s;
        flex-shrink: 0;
    }
    .file-preview-wrapper .btn-remove-file:hover {
        background: #dc2626;
        color: #ffffff;
        border-color: #dc2626;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 22px;
        padding-top: 18px;
        border-top: 1px solid #e2e8f0;
        flex-wrap: wrap;
    }
    .form-actions .btn {
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        font-family: inherit;
    }
    .form-actions .btn-submit {
        background: linear-gradient(135deg, #0f3b5e, #1a5276);
        color: #ffffff;
        flex: 1;
    }
    .form-actions .btn-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 22px rgba(15, 59, 94, 0.26);
    }
    .form-actions .btn-submit:disabled {
        opacity: 0.65;
        cursor: not-allowed;
        transform: none;
    }
    .form-actions .btn-submit .spinner {
        display: none;
        width: 16px;
        height: 16px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-top-color: #eab308;
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    .form-actions .btn-reset {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }
    .form-actions .btn-reset:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    /* ===== GUIDE SIDEBAR CARD ===== */
    .surat-sidebar-card {
        background: #ffffff;
        border: 1px solid #dbe2ea;
        border-radius: 16px;
        padding: 22px;
        box-shadow: 0 4px 20px rgba(15, 59, 94, 0.05);
        display: flex;
        flex-direction: column;
        gap: 18px;
    }
    .guide-title {
        font-size: 14.5px;
        font-weight: 800;
        color: #0f3b5e;
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 12px;
        border-bottom: 1px solid #edf2f7;
    }
    .guide-title i { color: #eab308; }
    .guide-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .guide-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 12.5px;
        color: #475569;
        line-height: 1.5;
    }
    .guide-list li i {
        color: #16a34a;
        margin-top: 3px;
        font-size: 13px;
        flex-shrink: 0;
    }
    .guide-list li strong {
        color: #0f172a;
    }

    .guide-contact-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 11px;
        padding: 14px;
        font-size: 12px;
        color: #475569;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    .guide-contact-box h4 {
        font-size: 12.5px;
        font-weight: 700;
        color: #0f3b5e;
        margin: 0 0 2px;
    }
    .guide-contact-row {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .guide-contact-row i {
        color: #0f3b5e;
        width: 14px;
        text-align: center;
    }

    /* ===== ALERTS ===== */
    .alert {
        padding: 16px 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
    }
    .alert-success {
        background: #ecfdf5;
        color: #065f46;
        border: 1px solid #a7f3d0;
    }
    .alert-success i.alert-main-icon {
        font-size: 26px;
        color: #16a34a;
        flex-shrink: 0;
        margin-top: 2px;
    }
    .alert-success .btn-kirim-lagi {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 12px;
        padding: 9px 20px;
        background: #16a34a;
        color: #ffffff;
        border-radius: 9px;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
        transition: 0.2s;
    }
    .alert-success .btn-kirim-lagi:hover {
        background: #15803d;
        transform: translateY(-1px);
    }
    .alert-danger {
        background: #fef2f2;
        color: #991b1b;
        border: 1px solid #fecaca;
        font-size: 13px;
        font-weight: 500;
    }
    .alert-danger i {
        font-size: 18px;
        color: #dc2626;
        flex-shrink: 0;
        margin-top: 2px;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .surat-layout-grid {
            grid-template-columns: 1fr;
        }
        .surat-form-card {
            padding: 24px 22px;
        }
    }
    @media (max-width: 720px) {
        .surat-header { padding: 26px 0 22px; }
        .surat-header-text h1 { font-size: 24px; }
        .surat-form-card { padding: 20px 16px; border-radius: 14px; }
        .form-grid { grid-template-columns: 1fr; gap: 14px; }
        .form-grid .full-width { grid-column: 1; }
        .form-actions { flex-direction: column; }
        .form-actions .btn { width: 100%; }
        .file-preview-wrapper { flex-wrap: wrap; }
        .file-preview-wrapper .btn-remove-file { width: 100%; text-align: center; }
    }
</style>
@endsection

@section('content')
@php
    $nowWitaFallback = now('Asia/Makassar');
    $bulanIndoFallback = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];
    $todayIso = $todayIso ?? $nowWitaFallback->toDateString();
    $todayDisplay = $todayDisplay ?? ($nowWitaFallback->format('d') . ' ' . $bulanIndoFallback[(int) $nowWitaFallback->format('n')] . ' ' . $nowWitaFallback->format('Y'));
@endphp
<section class="kirim-surat-page">
    <header class="surat-header" style="position:relative; z-index:1;">
        <div class="container">
            <div class="surat-header-inner">
                <div class="surat-header-text">
                    <h1><i class="fas fa-envelope-open-text"></i> Kirim Surat Digital</h1>
                    <p>
                        Kirim surat resmi, permohonan informasi, atau masukan langsung ke bagian persuratan
                        Dinas Pariwisata Provinsi Sulawesi Tengah.
                    </p>
                </div>
            </div>
        </div>
    </header>

    <div class="container surat-workspace">
        <div class="surat-layout-grid">
            <div class="surat-form-card">
                @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle alert-main-icon"></i>
                    <div>
                        <strong style="font-size:17px;">Surat Berhasil Dikirim!</strong>
                        <p style="margin-top:6px; margin-bottom:6px; font-size:13.5px;">
                            Terima kasih, surat Anda telah masuk ke sistem kami dan akan segera diverifikasi oleh admin persuratan.
                        </p>
                        <p style="font-size:13px; color:#047857; margin:0;">
                            <i class="fas fa-info-circle"></i> Nomor Surat Tercatat:
                            <strong>{{ session('nomor_surat') ?? '-' }}</strong>
                        </p>
                        <a href="{{ route('surat.create') }}" class="btn-kirim-lagi">
                            <i class="fas fa-paper-plane"></i> Kirim Surat Lainnya
                        </a>
                    </div>
                </div>
                @else

                @if(session('error'))
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>{{ session('error') }}</div>
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
                @endif

                <form method="post" action="{{ route('surat.store') }}" enctype="multipart/form-data" id="formKirimSurat" novalidate>
                    @csrf

                    <div class="form-section">
                        <div class="section-heading">
                            <span class="section-step-badge">1</span>
                            <h2>Identitas Pengirim</h2>
                        </div>
                        <div class="form-grid">
                            <div class="form-group full-width">
                                <label for="asal">Asal Instansi / Perusahaan / Pengirim <span class="required">*</span></label>
                                <div class="input-icon-wrap">
                                    <i class="fas fa-building"></i>
                                    <input type="text"
                                           name="asal"
                                           id="asal"
                                           placeholder="Contoh: Dinas Pariwisata Kab. Donggala atau Masyarakat Umum"
                                           required
                                           value="{{ old('asal') }}">
                                </div>
                                <span class="error-text" id="asalError">Asal instansi wajib diisi.</span>
                            </div>

                            <div class="form-group">
                                <label for="namaPengirim">Nama Lengkap Pengirim <span class="required">*</span></label>
                                <div class="input-icon-wrap">
                                    <i class="fas fa-user"></i>
                                    <input type="text"
                                           name="nama_pengirim"
                                           id="namaPengirim"
                                           placeholder="Masukkan nama lengkap"
                                           required
                                           value="{{ old('nama_pengirim') }}">
                                </div>
                                <span class="error-text" id="namaPengirimError">Nama pengirim wajib diisi.</span>
                            </div>

                            <div class="form-group">
                                <label for="noHp">Nomor HP / WhatsApp <span class="required">*</span></label>
                                <div class="input-icon-wrap">
                                    <i class="fas fa-phone"></i>
                                    <input type="tel"
                                           name="no_hp"
                                           id="noHp"
                                           placeholder="Contoh: 081234567890"
                                           required
                                           value="{{ old('no_hp') }}">
                                </div>
                                <span class="hint"><i class="fas fa-info-circle"></i> Nomor aktif untuk konfirmasi surat</span>
                                <span class="error-text" id="noHpError">Nomor HP / WhatsApp wajib diisi.</span>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-heading">
                            <span class="section-step-badge">2</span>
                            <h2>Detail &amp; Rincian Surat</h2>
                        </div>
                        <div class="form-grid">
                            <div class="form-group">
                                <label for="nomorSurat">Nomor Surat <span class="required">*</span></label>
                                <div class="input-icon-wrap">
                                    <i class="fas fa-hashtag"></i>
                                    <input type="text"
                                           name="nomor_surat"
                                           id="nomorSurat"
                                           placeholder="Contoh: 001/UND/XII/2026"
                                           required
                                           value="{{ old('nomor_surat') }}">
                                </div>
                                <span class="hint"><i class="fas fa-info-circle"></i> Sesuai nomor pada dokumen fisik</span>
                                <span class="error-text" id="nomorError">Nomor surat wajib diisi.</span>
                            </div>

                            <div class="form-group">
                                <label for="tanggalSurat">Tanggal Surat <span class="optional">(Otomatis)</span></label>
                                <div class="input-icon-wrap is-locked">
                                    <i class="fas fa-calendar-check"></i>
                                    <input type="text"
                                           id="tanggalSurat"
                                           class="input-locked"
                                           value="{{ $todayDisplay }}"
                                           readonly
                                           disabled
                                           tabindex="-1"
                                           aria-readonly="true"
                                           title="Tanggal surat terisi otomatis sesuai tanggal hari ini dan tidak dapat diubah">
                                    <span class="input-lock-pill"><i class="fas fa-lock"></i> Terkunci</span>
                                </div>
                                <input type="hidden" name="tanggal_surat" id="tanggalSuratHidden" value="{{ $todayIso }}">
                                <span class="hint"><i class="fas fa-lock"></i> Otomatis sesuai tanggal hari ini (tidak dapat diubah)</span>
                            </div>

                            <div class="form-group full-width">
                                <label for="perihal">Perihal Surat <span class="required">*</span></label>
                                <div class="input-icon-wrap">
                                    <i class="fas fa-file-signature"></i>
                                    <input type="text"
                                           name="perihal"
                                           id="perihal"
                                           placeholder="Tuliskan inti atau perihal surat"
                                           required
                                           value="{{ old('perihal') }}">
                                </div>
                                <span class="error-text" id="perihalError">Perihal surat wajib diisi.</span>
                            </div>

                            <div class="form-group full-width">
                                <label for="keterangan">Keterangan Tambahan <span class="optional">(Opsional)</span></label>
                                <textarea name="keterangan"
                                          id="keterangan"
                                          rows="3"
                                          placeholder="Tuliskan catatan atau informasi pendukung bila diperlukan...">{{ old('keterangan') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <div class="section-heading">
                            <span class="section-step-badge">3</span>
                            <h2>Lampiran File Surat</h2>
                        </div>
                        <div class="form-group">
                            <label for="fileInput">Upload Dokumen Surat <span class="required">*</span> <span class="optional">(Maks. 2 MB)</span></label>
                            <div class="file-upload-wrapper" id="fileDropZone">
                                <input type="file"
                                       name="file"
                                       id="fileInput"
                                       accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.gif,.webp">
                                <span class="file-label">
                                    <span class="upload-circle-icon"><i class="fas fa-cloud-upload-alt"></i></span>
                                    <span class="upload-main-txt">Pilih file atau seret dokumen ke sini</span>
                                    <span class="upload-sub-txt">Mendukung format PDF, Word (.doc/.docx), Excel (.xls/.xlsx), dan Gambar (JPG/PNG)</span>
                                    <span class="upload-limit-pill">Batas ukuran maksimal: 2 MB per file</span>
                                </span>
                            </div>

                            <div class="file-preview-wrapper" id="filePreview">
                                <span class="file-icon"><i class="fas fa-file-pdf"></i></span>
                                <div class="file-detail">
                                    <div class="name" id="fileName">nama-file.pdf</div>
                                    <div class="info">
                                        <span class="size" id="fileSize">0 KB</span>
                                        <div class="progress-bar">
                                            <div class="fill"></div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn-remove-file" id="btnRemoveFile">
                                    <i class="fas fa-times"></i> Hapus
                                </button>
                            </div>
                            <span class="error-text" id="fileError">File surat wajib diunggah.</span>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="reset" class="btn btn-reset" id="btnReset">
                            <i class="fas fa-rotate-left"></i> Reset Form
                        </button>
                        <button type="submit" class="btn btn-submit" id="btnSubmit">
                            <i class="fas fa-paper-plane"></i>
                            <span>Kirim Surat Sekarang</span>
                            <span class="spinner" aria-hidden="true"></span>
                        </button>
                    </div>
                </form>
                @endif
            </div>

            <aside class="surat-sidebar-card" aria-label="Panduan Pengiriman Surat">
                <div class="guide-title">
                    <i class="fas fa-clipboard-list"></i> Panduan Pengiriman
                </div>
                <ul class="guide-list">
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Pastikan dokumen surat terlampir jelas dalam format <strong>PDF, Word, Excel, atau Gambar</strong> dengan ukuran maksimal <strong>2 MB</strong>.</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Isi <strong>Nomor Surat</strong> dan <strong>Asal Instansi</strong> sesuai dokumen asli agar mempermudah pencatatan arsip.</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Cantumkan nomor <strong>HP / WhatsApp</strong> aktif apabila diperlukan klarifikasi dari admin Dinas Pariwisata.</span>
                    </li>
                    <li>
                        <i class="fas fa-check-circle"></i>
                        <span>Lampiran yang dikirim akan tersimpan aman dan hanya dapat diakses oleh petugas berwenang.</span>
                    </li>
                </ul>

                <div class="guide-contact-box">
                    <h4>Kontak Layanan Persuratan</h4>
                    <div class="guide-contact-row">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>Jl. Dewi Sartika No. 45, Palu</span>
                    </div>
                    <div class="guide-contact-row">
                        <i class="fas fa-phone"></i>
                        <span>(0451) 483942</span>
                    </div>
                    <div class="guide-contact-row">
                        <i class="fas fa-envelope"></i>
                        <span>dispar@sulteng.go.id</span>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var MAX_BYTES = 2 * 1024 * 1024;
    var ALLOWED_EXTS = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'jpg', 'jpeg', 'png', 'gif', 'webp'];

    var form = document.getElementById('formKirimSurat');
    var fileInput = document.getElementById('fileInput');
    var filePreview = document.getElementById('filePreview');
    var fileNameEl = document.getElementById('fileName');
    var fileSizeEl = document.getElementById('fileSize');
    var fileErrorEl = document.getElementById('fileError');
    var btnRemoveFile = document.getElementById('btnRemoveFile');
    var fileDropZone = document.getElementById('fileDropZone');
    var submitBtn = document.getElementById('btnSubmit');
    var tanggalDisplayInput = document.getElementById('tanggalSurat');
    var tanggalHiddenInput = document.getElementById('tanggalSuratHidden');
    var BULAN_INDO = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    function syncLockedTodayDate() {
        try {
            var parts = new Intl.DateTimeFormat('en-CA', {
                timeZone: 'Asia/Makassar',
                year: 'numeric',
                month: '2-digit',
                day: '2-digit'
            }).formatToParts(new Date());

            var map = {};
            parts.forEach(function(p) {
                if (p.type !== 'literal') {
                    map[p.type] = p.value;
                }
            });

            if (map.year && map.month && map.day) {
                var iso = map.year + '-' + map.month + '-' + map.day;
                var monthIdx = parseInt(map.month, 10) - 1;
                var display = map.day + ' ' + (BULAN_INDO[monthIdx] || map.month) + ' ' + map.year;

                if (tanggalDisplayInput) {
                    tanggalDisplayInput.value = display;
                }
                if (tanggalHiddenInput) {
                    tanggalHiddenInput.value = iso;
                }
            }
        } catch (err) {
            // Fallback: pertahankan nilai tanggal bawaan server
        }
    }

    syncLockedTodayDate();
    setInterval(syncLockedTodayDate, 30000);

    function getFileIcon(ext) {
        var icons = {
            pdf: 'fa-file-pdf',
            doc: 'fa-file-word',
            docx: 'fa-file-word',
            xls: 'fa-file-excel',
            xlsx: 'fa-file-excel',
            jpg: 'fa-file-image',
            jpeg: 'fa-file-image',
            png: 'fa-file-image',
            gif: 'fa-file-image',
            webp: 'fa-file-image'
        };
        return icons[ext] || 'fa-file';
    }

    function formatFileSize(bytes) {
        if (bytes < 1024) return bytes + ' B';
        if (bytes < 1048576) return (bytes / 1024).toFixed(1).replace('.', ',') + ' KB';
        return (bytes / 1048576).toFixed(2).replace('.', ',') + ' MB';
    }

    function showFileError(msg) {
        if (filePreview) filePreview.classList.remove('show');
        if (fileInput) {
            fileInput.value = '';
            fileInput.classList.remove('success');
            fileInput.classList.add('error');
        }
        if (fileErrorEl) {
            fileErrorEl.textContent = msg;
            fileErrorEl.classList.add('show');
        }
    }

    function clearFileState() {
        if (fileInput) {
            fileInput.value = '';
            fileInput.classList.remove('success', 'error');
        }
        if (filePreview) filePreview.classList.remove('show');
        if (fileNameEl) fileNameEl.textContent = '';
        if (fileSizeEl) fileSizeEl.textContent = '';
        if (fileErrorEl) fileErrorEl.classList.remove('show');
    }

    function handleSelectedFile(file) {
        if (!file) return false;
        var parts = (file.name || '').split('.');
        var ext = parts.length > 1 ? parts.pop().toLowerCase() : '';

        if (ALLOWED_EXTS.indexOf(ext) === -1) {
            showFileError('Format file tidak didukung. Gunakan PDF, Word, Excel, atau gambar (JPG/PNG/GIF/WEBP).');
            return false;
        }
        if (file.size > MAX_BYTES) {
            showFileError('Ukuran file melebihi batas maksimal 2 MB (' + formatFileSize(file.size) + ').');
            return false;
        }

        var iconEl = document.querySelector('#filePreview .file-icon i');
        if (iconEl) iconEl.className = 'fas ' + getFileIcon(ext);
        if (fileNameEl) fileNameEl.textContent = file.name;
        if (fileSizeEl) fileSizeEl.textContent = formatFileSize(file.size);
        if (filePreview) filePreview.classList.add('show');
        if (fileErrorEl) fileErrorEl.classList.remove('show');
        if (fileInput) {
            fileInput.classList.remove('error');
            fileInput.classList.add('success');
        }
        return true;
    }

    if (fileInput) {
        fileInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                handleSelectedFile(this.files[0]);
            }
        });
    }

    if (btnRemoveFile) {
        btnRemoveFile.addEventListener('click', clearFileState);
    }

    if (fileDropZone) {
        ['dragenter', 'dragover'].forEach(function(eventName) {
            fileDropZone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                this.classList.add('dragover');
            });
        });
        ['dragleave', 'drop'].forEach(function(eventName) {
            fileDropZone.addEventListener(eventName, function(e) {
                e.preventDefault();
                e.stopPropagation();
                this.classList.remove('dragover');
            });
        });
        fileDropZone.addEventListener('drop', function(e) {
            e.preventDefault();
            var files = e.dataTransfer ? e.dataTransfer.files : null;
            if (files && files.length && fileInput) {
                fileInput.files = files;
                handleSelectedFile(files[0]);
            }
        });
    }

    var resetBtn = document.getElementById('btnReset');
    if (resetBtn && form) {
        resetBtn.addEventListener('click', function(e) {
            e.preventDefault();
            form.reset();
            syncLockedTodayDate();
            clearFileState();
            form.querySelectorAll('.error-text').forEach(function(el) {
                el.classList.remove('show');
            });
            form.querySelectorAll('input, textarea').forEach(function(el) {
                el.classList.remove('error', 'success');
            });
        });
    }

    var fieldRules = [
        { name: 'asal', errorId: 'asalError', emptyMsg: 'Asal instansi wajib diisi.' },
        { name: 'nama_pengirim', errorId: 'namaPengirimError', emptyMsg: 'Nama pengirim wajib diisi.' },
        { name: 'no_hp', errorId: 'noHpError', emptyMsg: 'Nomor HP / WhatsApp wajib diisi.' },
        { name: 'nomor_surat', errorId: 'nomorError', emptyMsg: 'Nomor surat wajib diisi.' },
        { name: 'perihal', errorId: 'perihalError', emptyMsg: 'Perihal surat wajib diisi.' }
    ];

    function validateField(rule) {
        if (!form) return true;
        var input = form.querySelector('[name="' + rule.name + '"]');
        var errorEl = document.getElementById(rule.errorId);
        if (!input || !errorEl) return true;

        var val = input.value.trim();
        if (val === '') {
            input.classList.add('error');
            input.classList.remove('success');
            errorEl.textContent = rule.emptyMsg;
            errorEl.classList.add('show');
            return false;
        }
        if (rule.name === 'no_hp' && !/^[0-9+\-\s()]{8,20}$/.test(val)) {
            input.classList.add('error');
            input.classList.remove('success');
            errorEl.textContent = 'Format nomor HP / WhatsApp tidak valid (minimal 8 digit).';
            errorEl.classList.add('show');
            return false;
        }

        input.classList.remove('error');
        input.classList.add('success');
        errorEl.classList.remove('show');
        return true;
    }

    fieldRules.forEach(function(rule) {
        var input = form ? form.querySelector('[name="' + rule.name + '"]') : null;
        if (!input) return;
        input.addEventListener('blur', function() {
            validateField(rule);
        });
        input.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                this.classList.remove('error');
                var el = document.getElementById(rule.errorId);
                if (el) el.classList.remove('show');
            }
        });
    });

    if (form && submitBtn) {
        form.addEventListener('submit', function(e) {
            var isValid = true;
            fieldRules.forEach(function(rule) {
                if (!validateField(rule)) {
                    isValid = false;
                }
            });

            if (!fileInput || !fileInput.files || fileInput.files.length === 0) {
                showFileError('Lampiran dokumen surat wajib diunggah (Maks. 2 MB).');
                isValid = false;
            } else if (!handleSelectedFile(fileInput.files[0])) {
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                var firstError = form.querySelector('.error');
                if (firstError) firstError.focus();
                return false;
            }

            submitBtn.disabled = true;
            var spinner = submitBtn.querySelector('.spinner');
            var textSpan = submitBtn.querySelector('span:not(.spinner)');
            if (spinner) spinner.style.display = 'inline-block';
            if (textSpan) textSpan.textContent = 'Mengirim...';
        });
    }
});
</script>
@endsection
