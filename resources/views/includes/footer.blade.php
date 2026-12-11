<footer class="footer site-footer">
    <div class="footer-rim" aria-hidden="true"></div>
    <div class="footer-watermark" aria-hidden="true">CEKIDOT</div>

    <div class="footer-inner">
        {{-- Upper Masthead --}}
        <div class="footer-masthead">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="footer-logo">
                    <div class="footer-emblem">
                        <img src="{{ asset('assets/img/logo-sulteng.png') }}"
                             alt="Logo Sulawesi Tengah"
                             onerror="this.style.display='none';this.parentElement.innerHTML='<span class=\'footer-emblem-fallback\'>S</span>'">
                    </div>
                    <div class="footer-wordmark-wrap">
                        <span class="footer-wordmark">CEK<span>IDOT</span></span>
                        <span class="footer-agency">Dinas Pariwisata Provinsi Sulawesi Tengah</span>
                    </div>
                </a>
                <p class="footer-desc">
                    CEK IKU DAN DOKUMEN TERPADU - Dinas Pariwisata Provinsi Sulawesi Tengah.
                    Monitoring dan evaluasi capaian kinerja utama secara transparan dan akuntabel.
                </p>
            </div>

            <div class="footer-social-wrap">
                <span class="footer-social-label">Kanal Resmi</span>
                <div class="footer-social">
                    <a href="https://www.facebook.com/share/1XYixEkxXT/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer" aria-label="Facebook" title="Facebook">
                        <i class="fab fa-facebook-f" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.tiktok.com/@dispar.sulteng?_r=1&_t=ZS-988tKvc8ZOu" target="_blank" rel="noopener noreferrer" aria-label="TikTok" title="TikTok">
                        <i class="fab fa-tiktok" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.instagram.com/dinaspariwisatasulteng?igsh=MXVobWZ2aWIxdzlyYQ==" target="_blank" rel="noopener noreferrer" aria-label="Instagram" title="Instagram">
                        <i class="fab fa-instagram" aria-hidden="true"></i>
                    </a>
                    <a href="https://www.youtube.com/@DinasPariwisataSulteng" target="_blank" rel="noopener noreferrer" aria-label="YouTube" title="YouTube">
                        <i class="fab fa-youtube" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Middle Directory Ledger --}}
        <div class="footer-ledger">
            <div class="footer-cell">
                <h4>Informasi</h4>
                <ul class="footer-nav-list">
                    <li>
                        <a href="https://pariwisata.sultengprov.go.id/profil1.html" target="_blank" rel="noopener noreferrer">
                            <span>Tentang</span>
                            <i class="fas fa-external-link-alt footer-ext-icon" aria-hidden="true"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://pariwisata.sultengprov.go.id/profil1/contacts.html" target="_blank" rel="noopener noreferrer">
                            <span>Hubungi Kami</span>
                            <i class="fas fa-external-link-alt footer-ext-icon" aria-hidden="true"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://pariwisata.sultengprov.go.id/berita.html" target="_blank" rel="noopener noreferrer">
                            <span>Berita</span>
                            <i class="fas fa-external-link-alt footer-ext-icon" aria-hidden="true"></i>
                        </a>
                    </li>
                    <li>
                        <a href="https://pariwisata.sultengprov.go.id/informasi-publik/ppid.html" target="_blank" rel="noopener noreferrer">
                            <span>PPID</span>
                            <i class="fas fa-external-link-alt footer-ext-icon" aria-hidden="true"></i>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="footer-cell">
                <h4>Layanan</h4>
                <ul class="footer-layanan-grid">
                    <li>
                        <a href="{{ route('iku.public') }}" class="{{ request()->routeIs('iku.public') ? 'is-current' : '' }}">
                            <span class="footer-link-dot" aria-hidden="true"></span>
                            <span>IKU</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('akip.public') }}" class="{{ request()->routeIs('akip.public') ? 'is-current' : '' }}">
                            <span class="footer-link-dot" aria-hidden="true"></span>
                            <span>AKIP</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('iki.public') }}" class="{{ request()->routeIs('iki.public') ? 'is-current' : '' }}">
                            <span class="footer-link-dot" aria-hidden="true"></span>
                            <span>IKI</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('monev.public') }}" class="{{ request()->routeIs('monev.public') ? 'is-current' : '' }}">
                            <span class="footer-link-dot" aria-hidden="true"></span>
                            <span>Monev</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('surat.create') }}" class="{{ request()->routeIs('surat.create') ? 'is-current' : '' }}">
                            <span class="footer-link-dot" aria-hidden="true"></span>
                            <span>Persuratan</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('capaian.public') }}" class="{{ request()->routeIs('capaian.public') ? 'is-current' : '' }}">
                            <span class="footer-link-dot" aria-hidden="true"></span>
                            <span>Capaian Program</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="footer-cell footer-cell-contact">
                <h4>Kontak</h4>
                <ul class="footer-contact-list">
                    <li>
                        <span class="footer-contact-badge"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></span>
                        <span>Jl. Dewi Sartika No.45 Palu, Kode Pos 94121</span>
                    </li>
                    <li>
                        <span class="footer-contact-badge"><i class="fas fa-phone" aria-hidden="true"></i></span>
                        <a href="tel:0451483942">(0451) 483942</a>
                    </li>
                    <li>
                        <span class="footer-contact-badge"><i class="fas fa-envelope" aria-hidden="true"></i></span>
                        <a href="mailto:dispar@sulteng.go.id">dispar@sulteng.go.id</a>
                    </li>
                    <li>
                        <span class="footer-contact-badge"><i class="fas fa-globe" aria-hidden="true"></i></span>
                        <a href="https://pariwisata.sultengprov.go.id" target="_blank" rel="noopener noreferrer">pariwisata.sultengprov.go.id</a>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Lower Colophon --}}
        <div class="footer-colophon">
            <p class="footer-copy">&copy; {{ date('Y') }} CEKIDOT - Dinas Pariwisata Provinsi Sulawesi Tengah</p>
            <div class="footer-colophon-right">
                <p class="footer-credit">Dibangun dengan <i class="fas fa-heart" aria-hidden="true"></i> untuk Sulawesi Tengah</p>
                <button type="button"
                        class="footer-top-btn"
                        onclick="window.scrollTo({ top: 0, behavior: 'smooth' })"
                        aria-label="Kembali ke atas"
                        title="Kembali ke atas">
                    <i class="fas fa-chevron-up" aria-hidden="true"></i>
                </button>
            </div>
        </div>
    </div>
</footer>

<style>
    .site-footer {
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(ellipse 65% 55% at 12% 0%, rgba(234, 179, 8, 0.055), transparent 62%),
            radial-gradient(ellipse 55% 50% at 88% 12%, rgba(56, 189, 248, 0.05), transparent 60%),
            linear-gradient(180deg, #092036 0%, #061726 54%, #04101c 100%);
        color: #cbd5e1;
        padding: 46px 0 0;
        font-family: 'Inter', 'Segoe UI', sans-serif;
    }

    .site-footer .footer-rim {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, rgba(234, 179, 8, 0.05) 0%, rgba(234, 179, 8, 0.6) 28%, rgba(253, 224, 71, 0.85) 50%, rgba(234, 179, 8, 0.6) 72%, rgba(234, 179, 8, 0.05) 100%);
        pointer-events: none;
    }

    .site-footer .footer-watermark {
        position: absolute;
        right: -14px;
        bottom: -24px;
        font-size: clamp(78px, 12vw, 152px);
        font-weight: 900;
        letter-spacing: -0.04em;
        line-height: 0.85;
        color: rgba(255, 255, 255, 0.02);
        pointer-events: none;
        user-select: none;
        z-index: 0;
    }

    .site-footer .footer-inner {
        position: relative;
        z-index: 1;
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 24px;
    }

    /* ===== MASTHEAD ===== */
    .site-footer .footer-masthead {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 32px;
        padding-bottom: 30px;
    }

    .site-footer .footer-brand {
        max-width: 520px;
    }

    .site-footer .footer-logo {
        display: inline-flex;
        align-items: center;
        gap: 13px;
        text-decoration: none;
        margin-bottom: 14px;
    }

    .site-footer .footer-emblem {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        background: #ffffff;
        padding: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 8px 20px rgba(2, 12, 24, 0.45);
        border: 1px solid rgba(255, 255, 255, 0.25);
        transition: transform 0.22s ease;
    }

    .site-footer .footer-logo:hover .footer-emblem {
        transform: translateY(-1px);
    }

    .site-footer .footer-emblem img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .site-footer .footer-emblem-fallback {
        font-size: 18px;
        font-weight: 900;
        color: #eab308;
    }

    .site-footer .footer-wordmark-wrap {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .site-footer .footer-wordmark {
        font-size: 21px;
        font-weight: 800;
        color: #f8fafc;
        letter-spacing: -0.02em;
    }

    .site-footer .footer-wordmark span {
        color: #eab308;
    }

    .site-footer .footer-agency {
        font-size: 11.5px;
        font-weight: 500;
        color: #94a3b8;
        margin-top: 2px;
    }

    .site-footer .footer-desc {
        font-size: 13.5px;
        line-height: 1.7;
        color: #94a3b8;
        margin: 0;
    }

    .site-footer .footer-social-wrap {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 10px;
        flex-shrink: 0;
    }

    .site-footer .footer-social-label {
        font-size: 12px;
        font-weight: 500;
        color: #64748b;
    }

    .site-footer .footer-social {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .site-footer .footer-social a {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.04);
        border: 1px solid rgba(255, 255, 255, 0.09);
        color: #cbd5e1;
        text-decoration: none;
        font-size: 14px;
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .site-footer .footer-social a:hover {
        background: rgba(234, 179, 8, 0.14);
        border-color: rgba(234, 179, 8, 0.55);
        color: #fde047;
        transform: translateY(-2px);
    }

    /* ===== ARCHITECTURAL DIRECTORY LEDGER ===== */
    .site-footer .footer-ledger {
        display: grid;
        grid-template-columns: 0.9fr 1.35fr 1.25fr;
        border-top: 1px solid rgba(255, 255, 255, 0.075);
        border-bottom: 1px solid rgba(255, 255, 255, 0.075);
    }

    .site-footer .footer-cell {
        padding: 28px 28px 28px 0;
        min-width: 0;
    }

    .site-footer .footer-cell + .footer-cell {
        padding-left: 28px;
        border-left: 1px solid rgba(255, 255, 255, 0.075);
    }

    .site-footer .footer-cell:last-child {
        padding-right: 0;
    }

    .site-footer .footer-cell h4 {
        font-size: 14px;
        font-weight: 600;
        color: #f8fafc;
        letter-spacing: -0.01em;
        margin: 0 0 16px;
    }

    /* Column 1: Informasi */
    .site-footer .footer-nav-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .site-footer .footer-nav-list a {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #94a3b8;
        text-decoration: none;
        font-size: 13.5px;
        line-height: 1.45;
        transition: color 0.18s ease, transform 0.18s ease;
    }

    .site-footer .footer-nav-list a .footer-ext-icon {
        font-size: 10px;
        opacity: 0;
        transform: translateX(-3px);
        transition: opacity 0.18s ease, transform 0.18s ease;
    }

    .site-footer .footer-nav-list a:hover {
        color: #f8fafc;
        transform: translateX(3px);
    }

    .site-footer .footer-nav-list a:hover .footer-ext-icon {
        opacity: 0.85;
        transform: translateX(0);
        color: #eab308;
    }

    /* Column 2: Layanan 2x3 balanced grid */
    .site-footer .footer-layanan-grid {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 18px;
    }

    .site-footer .footer-layanan-grid a {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #94a3b8;
        text-decoration: none;
        font-size: 13.5px;
        line-height: 1.45;
        padding: 3px 0;
        transition: color 0.18s ease, transform 0.18s ease;
    }

    .site-footer .footer-link-dot {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: rgba(148, 163, 184, 0.45);
        flex-shrink: 0;
        transition: background-color 0.18s ease, transform 0.18s ease;
    }

    .site-footer .footer-layanan-grid a:hover,
    .site-footer .footer-layanan-grid a.is-current {
        color: #f8fafc;
    }

    .site-footer .footer-layanan-grid a:hover {
        transform: translateX(3px);
    }

    .site-footer .footer-layanan-grid a:hover .footer-link-dot,
    .site-footer .footer-layanan-grid a.is-current .footer-link-dot {
        background: #eab308;
        transform: scale(1.25);
    }

    .site-footer .footer-layanan-grid a.is-current {
        font-weight: 600;
        color: #fef08a;
    }

    /* Column 3: Kontak */
    .site-footer .footer-contact-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        gap: 11px;
    }

    .site-footer .footer-contact-list li {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        font-size: 13px;
        line-height: 1.5;
        color: #94a3b8;
    }

    .site-footer .footer-contact-badge {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: rgba(255, 255, 255, 0.045);
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: #eab308;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11.5px;
        flex-shrink: 0;
        margin-top: -1px;
    }

    .site-footer .footer-contact-list li > span:last-child,
    .site-footer .footer-contact-list li > a {
        color: #cbd5e1;
        text-decoration: none;
        padding-top: 2px;
        transition: color 0.18s ease;
        overflow-wrap: anywhere;
    }

    .site-footer .footer-contact-list li > a:hover {
        color: #fde047;
    }

    /* ===== COLOPHON ===== */
    .site-footer .footer-colophon {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        padding: 18px 0 22px;
        font-size: 12.5px;
        color: #64748b;
    }

    .site-footer .footer-copy {
        margin: 0;
    }

    .site-footer .footer-colophon-right {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .site-footer .footer-credit {
        margin: 0;
        color: #64748b;
    }

    .site-footer .footer-credit i {
        color: #eab308;
        font-size: 11.5px;
        margin: 0 2px;
    }

    .site-footer .footer-top-btn {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.045);
        border: 1px solid rgba(255, 255, 255, 0.09);
        color: #94a3b8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11.5px;
        cursor: pointer;
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
    }

    .site-footer .footer-top-btn:hover {
        background: rgba(234, 179, 8, 0.14);
        border-color: rgba(234, 179, 8, 0.5);
        color: #fde047;
        transform: translateY(-2px);
    }

    .site-footer a:focus-visible,
    .site-footer .footer-top-btn:focus-visible {
        outline: 2px solid #eab308;
        outline-offset: 2px;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 992px) {
        .site-footer .footer-masthead {
            flex-direction: column;
            align-items: flex-start;
            gap: 20px;
        }

        .site-footer .footer-social-wrap {
            align-items: flex-start;
        }

        .site-footer .footer-ledger {
            grid-template-columns: 1fr 1fr;
        }

        .site-footer .footer-cell:nth-child(2) {
            padding-right: 0;
        }

        .site-footer .footer-cell-contact {
            grid-column: 1 / -1;
            padding: 24px 0;
            border-left: none !important;
            border-top: 1px solid rgba(255, 255, 255, 0.075);
        }

        .site-footer .footer-contact-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px 24px;
        }
    }

    @media (max-width: 640px) {
        .site-footer {
            padding-top: 36px;
        }

        .site-footer .footer-inner {
            padding: 0 18px;
        }

        .site-footer .footer-ledger {
            grid-template-columns: 1fr;
        }

        .site-footer .footer-cell {
            padding: 22px 0 !important;
            border-left: none !important;
        }

        .site-footer .footer-cell + .footer-cell {
            border-top: 1px solid rgba(255, 255, 255, 0.075);
        }

        .site-footer .footer-contact-list {
            grid-template-columns: 1fr;
        }

        .site-footer .footer-colophon {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }

        .site-footer .footer-colophon-right {
            width: 100%;
            justify-content: space-between;
        }
    }

    @media (max-width: 420px) {
        .site-footer .footer-inner {
            padding: 0 14px;
        }

        .site-footer .footer-emblem {
            width: 36px;
            height: 36px;
        }

        .site-footer .footer-wordmark {
            font-size: 18px;
        }

        .site-footer .footer-social a {
            width: 34px;
            height: 34px;
            font-size: 13px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .site-footer *,
        .site-footer *::before,
        .site-footer *::after {
            transition: none !important;
        }
    }

    @media print {
        .site-footer {
            display: none !important;
        }
    }
</style>
