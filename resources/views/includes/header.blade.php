<div class="nav-progress-bar" id="navProgressBar" aria-hidden="true"></div>
<div class="nav-overlay" id="navOverlay" aria-hidden="true"></div>

@php
    $isDokumenActive = request()->routeIs('akip.public', 'iki.public');
    $isKinerjaActive = request()->routeIs('iku.public', 'capaian.public', 'monev.public');
    $dashboardRoute = auth()->check() && auth()->user()->isAnggota()
        ? 'anggota.dashboard'
        : 'admin.dashboard';
@endphp

<header class="site-header">
    <nav class="navbar {{ !request()->routeIs('home') ? 'always-solid' : '' }}" id="mainNav" aria-label="Navigasi Utama">
        <div class="nav-accent-rim" aria-hidden="true"></div>
        <div class="nav-container">
            <a href="{{ route('home') }}" class="nav-brand">
                <div class="brand-logo">
                    <img src="{{ asset('assets/img/logo-sulteng.png') }}" alt="Logo Pemerintah Provinsi Sulawesi Tengah"
                         onerror="this.style.display='none';this.parentElement.innerHTML='<span class=\'brand-fallback\'>S</span>'">
                </div>
                <div class="brand-text">
                    <div class="brand-title-row">
                        <span class="brand-name">CEK<span>IDOT</span></span>
                        <span class="brand-divider" aria-hidden="true"></span>
                        <span class="brand-agency">DISPAR PROV. SULTENG</span>
                    </div>
                    <span class="brand-sub">Cek IKU &amp; Dokumen Terpadu</span>
                </div>
            </a>

            <div class="nav-center" id="navDrawer">
                <ul class="nav-menu" id="navMenu">
                    <li class="nav-item">
                        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                            <i class="fas fa-home"></i>
                            <span>Beranda</span>
                        </a>
                    </li>

                    {{-- Dropdown Dokumen: AKIP & IKI --}}
                    <li class="nav-item nav-dropdown {{ $isDokumenActive ? 'is-route-active' : '' }}" data-dropdown>
                        <button type="button"
                                class="nav-link nav-dropdown-toggle {{ $isDokumenActive ? 'active' : '' }}"
                                aria-expanded="false"
                                aria-haspopup="true">
                            <i class="fas fa-folder-open"></i>
                            <span>Dokumen</span>
                            <i class="fas fa-chevron-down nav-chevron" aria-hidden="true"></i>
                        </button>
                        <div class="nav-dropdown-menu" role="menu" aria-label="Menu Dokumen">
                            <div class="dd-section-label">Dokumen Akuntabilitas</div>
                            <a href="{{ route('akip.public') }}"
                               class="dropdown-item {{ request()->routeIs('akip.public') ? 'active' : '' }}"
                               role="menuitem">
                                <span class="dd-icon dd-blue"><i class="fas fa-clipboard-check"></i></span>
                                <span class="dd-copy">
                                    <strong>AKIP</strong>
                                    <small>Akuntabilitas Kinerja Instansi</small>
                                </span>
                                @if(request()->routeIs('akip.public'))
                                <span class="dd-badge-active">Aktif</span>
                                @else
                                <i class="fas fa-arrow-right dd-arrow" aria-hidden="true"></i>
                                @endif
                            </a>
                            <a href="{{ route('iki.public') }}"
                               class="dropdown-item {{ request()->routeIs('iki.public') ? 'active' : '' }}"
                               role="menuitem">
                                <span class="dd-icon dd-cyan"><i class="fas fa-user-check"></i></span>
                                <span class="dd-copy">
                                    <strong>IKI</strong>
                                    <small>Indikator Kinerja Individu</small>
                                </span>
                                @if(request()->routeIs('iki.public'))
                                <span class="dd-badge-active">Aktif</span>
                                @else
                                <i class="fas fa-arrow-right dd-arrow" aria-hidden="true"></i>
                                @endif
                            </a>
                        </div>
                    </li>

                    {{-- Dropdown Data Kinerja: IKU, Capaian Program, Monev --}}
                    <li class="nav-item nav-dropdown {{ $isKinerjaActive ? 'is-route-active' : '' }}" data-dropdown>
                        <button type="button"
                                class="nav-link nav-dropdown-toggle {{ $isKinerjaActive ? 'active' : '' }}"
                                aria-expanded="false"
                                aria-haspopup="true">
                            <i class="fas fa-chart-bar"></i>
                            <span>Data Kinerja</span>
                            <i class="fas fa-chevron-down nav-chevron" aria-hidden="true"></i>
                        </button>
                        <div class="nav-dropdown-menu nav-dropdown-wide" role="menu" aria-label="Menu Data Kinerja">
                            <div class="dd-section-label">Capaian &amp; Evaluasi Kinerja</div>
                            <a href="{{ route('iku.public') }}"
                               class="dropdown-item {{ request()->routeIs('iku.public') ? 'active' : '' }}"
                               role="menuitem">
                                <span class="dd-icon dd-amber"><i class="fas fa-chart-line"></i></span>
                                <span class="dd-copy">
                                    <strong>IKU</strong>
                                    <small>Indikator Kinerja Utama</small>
                                </span>
                                @if(request()->routeIs('iku.public'))
                                <span class="dd-badge-active">Aktif</span>
                                @else
                                <i class="fas fa-arrow-right dd-arrow" aria-hidden="true"></i>
                                @endif
                            </a>
                            <a href="{{ route('capaian.public') }}"
                               class="dropdown-item {{ request()->routeIs('capaian.public') ? 'active' : '' }}"
                               role="menuitem">
                                <span class="dd-icon dd-emerald"><i class="fas fa-flag-checkered"></i></span>
                                <span class="dd-copy">
                                    <strong>Capaian Program</strong>
                                    <small>Realisasi Program Strategis</small>
                                </span>
                                @if(request()->routeIs('capaian.public'))
                                <span class="dd-badge-active">Aktif</span>
                                @else
                                <i class="fas fa-arrow-right dd-arrow" aria-hidden="true"></i>
                                @endif
                            </a>
                            <a href="{{ route('monev.public') }}"
                               class="dropdown-item {{ request()->routeIs('monev.public') ? 'active' : '' }}"
                               role="menuitem">
                                <span class="dd-icon dd-indigo"><i class="fas fa-chart-pie"></i></span>
                                <span class="dd-copy">
                                    <strong>Monev</strong>
                                    <small>Monitoring &amp; Evaluasi Renaksi</small>
                                </span>
                                @if(request()->routeIs('monev.public'))
                                <span class="dd-badge-active">Aktif</span>
                                @else
                                <i class="fas fa-arrow-right dd-arrow" aria-hidden="true"></i>
                                @endif
                            </a>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('surat.create') }}" class="nav-link {{ request()->routeIs('surat.create') ? 'active' : '' }}">
                            <i class="fas fa-envelope"></i>
                            <span>Kirim Surat</span>
                        </a>
                    </li>

                    @auth
                    <li class="nav-item">
                        <a href="{{ route('anggota.dashboard') }}" class="nav-link {{ request()->routeIs('anggota.*') ? 'active' : '' }}">
                            <i class="fas fa-folder-plus"></i>
                            <span>Arsip</span>
                        </a>
                    </li>
                    @endauth
                </ul>
            </div>

            <div class="nav-actions">
                <div class="nav-time-chip" title="Waktu Indonesia Tengah (Palu, Sulawesi Tengah)">
                    <span class="live-dot" aria-hidden="true"></span>
                    <span id="navWitaClock">--:-- WITA</span>
                </div>

                @auth
                    <a href="{{ route($dashboardRoute) }}"
                       class="btn-dash-icon"
                       data-tooltip="Dashboard"
                       aria-label="Buka Dashboard"
                       title="Buka Dashboard">
                        <i class="fas fa-gauge"></i>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="nav-logout-form" data-no-prefetch>
                        @csrf
                        <button type="submit"
                                class="btn-logout-icon"
                                data-tooltip="Keluar ({{ auth()->user()->nama_admin }})"
                                aria-label="Keluar"
                                title="Keluar ({{ auth()->user()->nama_admin }})">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="btn-login-icon"
                       data-tooltip="Masuk Portal Admin"
                       aria-label="Masuk ke Portal Admin"
                       title="Masuk Portal Admin">
                        <span class="login-orbit-track" aria-hidden="true"></span>
                        <span class="login-icon-sheen" aria-hidden="true"></span>
                        <i class="fas fa-right-to-bracket"></i>
                    </a>
                @endauth

                <button type="button"
                        class="nav-toggle"
                        id="navToggle"
                        aria-label="Buka Menu Navigasi"
                        aria-expanded="false"
                        aria-controls="navDrawer">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>
    </nav>
</header>

<style>
    /* ===== TOP INSTANT NAVIGATION PROGRESS ===== */
    .nav-progress-bar {
        position: fixed;
        top: 0;
        left: 0;
        width: 0%;
        height: 2.5px;
        background: linear-gradient(90deg, #eab308 0%, #fde047 65%, #ffffff 100%);
        box-shadow: 0 0 10px rgba(234, 179, 8, 0.75);
        z-index: 2500;
        opacity: 0;
        pointer-events: none;
        transition: width 0.25s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
    }
    .nav-progress-bar.active {
        opacity: 1;
    }

    .nav-overlay {
        position: fixed;
        inset: 0;
        background: rgba(7, 25, 45, 0.45);
        backdrop-filter: blur(4px);
        -webkit-backdrop-filter: blur(4px);
        z-index: 1400;
        opacity: 0;
        pointer-events: none;
        transition: opacity 0.22s ease;
    }
    .nav-overlay.show {
        opacity: 1;
        pointer-events: auto;
    }

    /* ===== EXECUTIVE AGENCY GLASS NAVBAR ===== */
    .site-header {
        position: relative;
        z-index: 1500;
    }

    body.has-fixed-header {
        padding-top: 70px;
    }

    .navbar {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 70px;
        z-index: 1500;
        background: linear-gradient(105deg, rgba(8, 30, 52, 0.92) 0%, rgba(15, 59, 94, 0.93) 56%, rgba(19, 71, 112, 0.92) 100%);
        backdrop-filter: blur(20px) saturate(165%);
        -webkit-backdrop-filter: blur(20px) saturate(165%);
        border-bottom: 1px solid rgba(234, 179, 8, 0.42);
        box-shadow: 0 10px 30px -12px rgba(5, 19, 34, 0.45);
        transition: background 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
    }

    .nav-accent-rim {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 2.5px;
        background: linear-gradient(90deg, rgba(234, 179, 8, 0.25) 0%, #eab308 35%, #fde047 50%, #eab308 65%, rgba(234, 179, 8, 0.25) 100%);
        pointer-events: none;
    }

    .navbar.scrolled,
    .navbar.always-solid {
        background: linear-gradient(105deg, rgba(7, 27, 48, 0.985) 0%, rgba(13, 52, 84, 0.985) 58%, rgba(17, 65, 103, 0.985) 100%);
        border-bottom-color: rgba(234, 179, 8, 0.68);
        box-shadow: 0 14px 36px -10px rgba(5, 19, 34, 0.55);
    }

    .nav-container {
        max-width: 1240px;
        height: 100%;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
    }

    /* Brand Identity */
    .nav-brand {
        display: inline-flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        flex-shrink: 0;
        padding: 4px 0;
    }

    .brand-logo {
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: #ffffff;
        padding: 3.5px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255, 255, 255, 0.5);
        box-shadow: 0 6px 16px rgba(5, 19, 34, 0.3);
        transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.25s ease;
    }
    .nav-brand:hover .brand-logo {
        transform: translateY(-1px) scale(1.04);
        box-shadow: 0 8px 20px rgba(234, 179, 8, 0.22);
    }
    .brand-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }
    .brand-fallback {
        font-size: 18px;
        font-weight: 900;
        color: #eab308;
    }

    .brand-text {
        display: flex;
        flex-direction: column;
        line-height: 1.15;
    }
    .brand-title-row {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .brand-name {
        font-size: 18.5px;
        font-weight: 800;
        color: #ffffff;
        letter-spacing: -0.3px;
    }
    .brand-name span {
        color: #eab308;
    }
    .brand-divider {
        width: 1px;
        height: 12px;
        background: rgba(255, 255, 255, 0.22);
    }
    .brand-agency {
        font-size: 9.5px;
        font-weight: 700;
        letter-spacing: 0.7px;
        color: #fde68a;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .brand-sub {
        font-size: 10px;
        font-weight: 500;
        color: rgba(226, 232, 240, 0.72);
        letter-spacing: 0.4px;
        margin-top: 2px;
    }

    /* Sleek Unboxed Editorial Navigation with Magnetic Underline */
    .nav-center {
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 1;
        min-width: 0;
    }

    .nav-menu {
        list-style: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin: 0;
        padding: 0;
    }

    .nav-item {
        position: relative;
    }

    .nav-link {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 14px;
        color: rgba(241, 245, 249, 0.82);
        font-size: 13.5px;
        font-weight: 600;
        font-family: inherit;
        border-radius: 10px;
        text-decoration: none;
        background: transparent;
        border: none;
        cursor: pointer;
        white-space: nowrap;
        transition: color 0.18s ease, background-color 0.18s ease;
    }

    .nav-link::after {
        content: '';
        position: absolute;
        left: 50%;
        bottom: 2px;
        width: 0;
        height: 2.5px;
        border-radius: 99px;
        background: linear-gradient(90deg, #eab308, #fde047);
        transform: translateX(-50%);
        transition: width 0.24s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
        opacity: 0;
    }

    .nav-link i {
        font-size: 12.5px;
        color: rgba(255, 255, 255, 0.65);
        transition: color 0.18s ease, transform 0.2s ease;
    }

    .nav-link:hover,
    .nav-dropdown.open > .nav-dropdown-toggle {
        background: rgba(255, 255, 255, 0.08);
        color: #ffffff;
    }
    .nav-link:hover::after,
    .nav-dropdown.open > .nav-dropdown-toggle::after {
        width: 20px;
        opacity: 0.85;
    }
    .nav-link:hover i,
    .nav-dropdown.open > .nav-dropdown-toggle i {
        color: #fde047;
    }

    .nav-link.active {
        background: rgba(255, 255, 255, 0.12);
        color: #ffffff;
        font-weight: 700;
    }
    .nav-link.active i {
        color: #eab308;
    }
    .nav-link.active::after {
        width: 28px;
        opacity: 1;
        box-shadow: 0 0 10px rgba(234, 179, 8, 0.65);
    }

    .nav-chevron {
        font-size: 10px !important;
        margin-left: 1px;
        transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1) !important;
    }
    .nav-dropdown.open > .nav-dropdown-toggle .nav-chevron {
        transform: rotate(180deg);
    }

    /* Elevated Frosted Dropdown Menu */
    .nav-dropdown-menu {
        position: absolute;
        top: calc(100% + 14px);
        left: 0;
        width: 284px;
        background: rgba(255, 255, 255, 0.985);
        backdrop-filter: blur(18px);
        -webkit-backdrop-filter: blur(18px);
        border: 1px solid #dbe2ea;
        border-radius: 15px;
        padding: 9px;
        box-shadow: 0 24px 48px -12px rgba(7, 27, 48, 0.34), 0 6px 14px -4px rgba(7, 27, 48, 0.08);
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px) scale(0.97);
        transform-origin: top left;
        transition: opacity 0.18s ease, transform 0.22s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.18s;
        z-index: 1600;
        pointer-events: none;
    }
    .nav-dropdown-menu.nav-dropdown-wide {
        width: 304px;
    }
    .nav-dropdown-menu::before {
        content: '';
        position: absolute;
        top: -14px;
        left: 0;
        right: 0;
        height: 14px;
        background: transparent;
    }
    .nav-dropdown-menu::after {
        content: '';
        position: absolute;
        top: -6px;
        left: 26px;
        width: 11px;
        height: 11px;
        background: #ffffff;
        border-top: 1px solid #dbe2ea;
        border-left: 1px solid #dbe2ea;
        transform: rotate(45deg);
    }

    .nav-dropdown.open > .nav-dropdown-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0) scale(1);
        pointer-events: auto;
    }

    .dd-section-label {
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.45px;
        text-transform: uppercase;
        color: #64748b;
        padding: 4px 10px 7px;
        margin-bottom: 4px;
        border-bottom: 1px solid #edf2f7;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 9px 10px;
        border-radius: 10px;
        text-decoration: none;
        color: #1e293b;
        border-left: 2.5px solid transparent;
        transition: background-color 0.16s ease, transform 0.16s ease, border-color 0.16s ease;
    }
    .dropdown-item + .dropdown-item {
        margin-top: 3px;
    }
    .dropdown-item:hover {
        background: #f1f5f9;
        border-left-color: #0f3b5e;
        transform: translateX(2px);
    }
    .dropdown-item.active {
        background: #eff6ff;
        border-left-color: #eab308;
    }

    .dd-icon {
        width: 35px;
        height: 35px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
        transition: transform 0.18s ease;
    }
    .dropdown-item:hover .dd-icon {
        transform: scale(1.06);
    }
    .dd-blue { background: #dbeafe; color: #1d4ed8; }
    .dd-cyan { background: #cffafe; color: #0e7490; }
    .dd-amber { background: #fef3c7; color: #b45309; }
    .dd-emerald { background: #dcfce7; color: #15803d; }
    .dd-indigo { background: #e0e7ff; color: #4338ca; }

    .dd-copy {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-width: 0;
        line-height: 1.25;
    }
    .dd-copy strong {
        font-size: 13px;
        font-weight: 700;
        color: #0f3b5e;
    }
    .dd-copy small {
        font-size: 11px;
        color: #64748b;
        margin-top: 1px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .dd-badge-active {
        font-size: 10px;
        font-weight: 700;
        color: #0f3b5e;
        background: #fef08a;
        padding: 2px 7px;
        border-radius: 999px;
    }
    .dd-arrow {
        font-size: 11px;
        color: #94a3b8;
        opacity: 0;
        transform: translateX(-4px);
        transition: opacity 0.18s ease, transform 0.18s ease, color 0.18s ease;
    }
    .dropdown-item:hover .dd-arrow {
        opacity: 1;
        transform: translateX(0);
        color: #0f3b5e;
    }

    /* ===== RIGHT ACTIONS: WITA CLOCK + ANIMATED ICON-ONLY LOGIN ===== */
    .nav-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .nav-time-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 9px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.1);
        font-size: 11.5px;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        color: rgba(226, 232, 240, 0.88);
        white-space: nowrap;
    }
    .live-dot {
        width: 6.5px;
        height: 6.5px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 8px rgba(34, 197, 94, 0.85);
        animation: liveStatusPulse 2.4s ease-in-out infinite;
    }
    @keyframes liveStatusPulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.45; transform: scale(0.85); }
    }

    .nav-logout-form {
        margin: 0;
        display: inline-flex;
    }

    .btn-login-icon,
    .btn-dash-icon,
    .btn-logout-icon {
        position: relative;
        width: 41px;
        height: 41px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid rgba(250, 204, 21, 0.48);
        background: linear-gradient(145deg, rgba(234, 179, 8, 0.22), rgba(15, 59, 94, 0.65));
        color: #fde047;
        font-size: 16px;
        overflow: visible;
        transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                    background 0.22s ease,
                    color 0.22s ease,
                    border-color 0.22s ease,
                    box-shadow 0.22s ease;
    }

    .btn-login-icon {
        box-shadow: 0 6px 18px rgba(5, 19, 34, 0.35), inset 0 1px 0 rgba(255, 255, 255, 0.22);
    }

    .btn-login-icon .login-orbit-track {
        position: absolute;
        inset: -3px;
        border-radius: 14px;
        border: 1.5px solid transparent;
        background: linear-gradient(135deg, rgba(253, 224, 71, 0.75), rgba(255, 255, 255, 0.08), rgba(234, 179, 8, 0.7)) border-box;
        -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        opacity: 0.75;
        pointer-events: none;
        animation: orbitPulseRing 3s ease-in-out infinite;
    }

    .btn-login-icon .login-icon-sheen {
        position: absolute;
        inset: 0;
        border-radius: 11px;
        overflow: hidden;
        pointer-events: none;
    }
    .btn-login-icon .login-icon-sheen::after {
        content: '';
        position: absolute;
        top: -30%;
        left: -130%;
        width: 60%;
        height: 160%;
        background: linear-gradient(105deg, transparent 20%, rgba(255, 255, 255, 0.48) 50%, transparent 80%);
        transform: skewX(-18deg);
        animation: loginGlossSweep 4s ease-in-out infinite;
    }

    .btn-login-icon i {
        position: relative;
        z-index: 1;
        transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .btn-login-icon:hover,
    .btn-login-icon:focus-visible {
        background: linear-gradient(135deg, #facc15 0%, #eab308 100%);
        color: #0b2c47;
        border-color: #fef08a;
        transform: translateY(-2px) scale(1.06);
        box-shadow: 0 10px 24px rgba(234, 179, 8, 0.44);
        outline: none;
    }
    .btn-login-icon:hover i {
        transform: translateX(2.5px);
    }

    .btn-dash-icon {
        background: rgba(255, 255, 255, 0.12);
        border-color: rgba(255, 255, 255, 0.25);
        color: #ffffff;
    }
    .btn-dash-icon:hover {
        background: #eab308;
        border-color: #eab308;
        color: #0b2c47;
        transform: translateY(-2px);
    }

    .btn-logout-icon {
        background: rgba(239, 68, 68, 0.16);
        border-color: rgba(248, 113, 113, 0.35);
        color: #fecaca;
    }
    .btn-logout-icon:hover {
        background: #dc2626;
        border-color: #ef4444;
        color: #ffffff;
        transform: translateY(-2px);
    }

    @keyframes orbitPulseRing {
        0%, 100% { transform: scale(1); opacity: 0.72; }
        50% { transform: scale(1.07); opacity: 0.3; }
    }
    @keyframes loginGlossSweep {
        0%, 60% { left: -130%; }
        80%, 100% { left: 165%; }
    }

    /* Tooltip on Desktop Hover */
    @media (hover: hover) {
        [data-tooltip]::after {
            content: attr(data-tooltip);
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            background: #0f172a;
            color: #f8fafc;
            font-size: 11px;
            font-weight: 600;
            padding: 5px 10px;
            border-radius: 7px;
            white-space: nowrap;
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.28);
            opacity: 0;
            transform: translateY(-4px);
            pointer-events: none;
            transition: opacity 0.16s ease, transform 0.16s ease;
            z-index: 1700;
        }
        [data-tooltip]:hover::after,
        [data-tooltip]:focus-visible::after {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Mobile Hamburger */
    .nav-toggle {
        display: none;
        width: 40px;
        height: 40px;
        border-radius: 11px;
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        color: #ffffff;
        font-size: 18px;
        cursor: pointer;
        align-items: center;
        justify-content: center;
        transition: background-color 0.2s ease, transform 0.2s ease;
    }
    .nav-toggle:hover {
        background: rgba(255, 255, 255, 0.18);
    }

    @media (prefers-reduced-motion: reduce) {
        .live-dot,
        .btn-login-icon .login-orbit-track,
        .btn-login-icon .login-icon-sheen::after {
            animation: none !important;
        }
        .nav-dropdown-menu,
        .nav-link,
        .nav-link::after,
        .nav-progress-bar {
            transition: none !important;
        }
    }

    /* ===== RESPONSIVE TABLET & MOBILE ===== */
    @media (max-width: 1140px) {
        .nav-container { padding: 0 18px; gap: 12px; }
        .nav-time-chip,
        .brand-divider,
        .brand-agency { display: none; }
        .nav-link { padding: 8px 11px; font-size: 13px; }
    }

    @media (max-width: 992px) {
        body.has-fixed-header {
            padding-top: 62px;
        }
        .navbar {
            height: 62px;
        }
        .nav-container {
            padding: 0 16px;
        }
        .nav-toggle {
            display: inline-flex;
        }

        .nav-center {
            position: fixed;
            top: 62px;
            left: 0;
            right: 0;
            background: #09243b;
            border-bottom: 2px solid #eab308;
            box-shadow: 0 18px 40px rgba(5, 19, 34, 0.5);
            padding: 12px 16px 18px;
            max-height: calc(100vh - 62px);
            overflow-y: auto;
            display: block;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: opacity 0.2s ease, transform 0.22s ease, visibility 0.2s;
            z-index: 1550;
        }
        .nav-center.open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .nav-menu {
            display: flex;
            flex-direction: column;
            align-items: stretch;
            gap: 5px;
            width: 100%;
        }

        .nav-link {
            width: 100%;
            justify-content: flex-start;
            padding: 11px 14px;
            font-size: 14px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.04);
        }
        .nav-link::after {
            display: none;
        }
        .nav-link.active {
            background: rgba(234, 179, 8, 0.16);
            box-shadow: inset 3px 0 0 #eab308;
        }
        .nav-chevron {
            margin-left: auto;
        }

        .nav-dropdown-menu,
        .nav-dropdown-menu.nav-dropdown-wide {
            position: static;
            width: 100%;
            margin-top: 6px;
            background: rgba(5, 19, 34, 0.52);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: none;
            border-radius: 11px;
            padding: 6px;
            display: none;
            opacity: 1;
            visibility: visible;
            transform: none;
            pointer-events: auto;
        }
        .nav-dropdown-menu::before,
        .nav-dropdown-menu::after,
        .dd-section-label {
            display: none;
        }
        .nav-dropdown.open > .nav-dropdown-menu {
            display: block;
        }

        .dropdown-item {
            color: #e2e8f0;
            padding: 9px 10px;
            border-left: none;
        }
        .dropdown-item:hover {
            background: rgba(255, 255, 255, 0.08);
            transform: none;
        }
        .dropdown-item.active {
            background: rgba(234, 179, 8, 0.16);
            box-shadow: inset 0 0 0 1px rgba(234, 179, 8, 0.45);
        }
        .dd-copy strong {
            color: #ffffff;
        }
        .dd-copy small {
            color: #94a3b8;
        }
        .dd-arrow {
            display: none;
        }
    }

    @media (max-width: 520px) {
        body.has-fixed-header { padding-top: 58px; }
        .navbar { height: 58px; }
        .nav-center { top: 58px; max-height: calc(100vh - 58px); }
        .brand-logo { width: 33px; height: 33px; border-radius: 9px; }
        .brand-name { font-size: 16px; }
        .brand-sub { font-size: 9px; }
        .btn-login-icon, .btn-dash-icon, .btn-logout-icon, .nav-toggle {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            font-size: 15px;
        }
    }
</style>

<script>
(function () {
    function startWitaClock() {
        var el = document.getElementById('navWitaClock');
        if (!el) return;
        function update() {
            try {
                var now = new Date();
                var text = new Intl.DateTimeFormat('id-ID', {
                    timeZone: 'Asia/Makassar',
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                }).format(now).replace('.', ':');
                el.textContent = text + ' WITA';
            } catch (err) {
                el.textContent = 'WITA';
            }
        }
        update();
        setInterval(update, 15000);
    }

    function initHeaderControls() {
        var navbar = document.getElementById('mainNav');
        var toggleBtn = document.getElementById('navToggle');
        var navDrawer = document.getElementById('navDrawer');
        var navOverlay = document.getElementById('navOverlay');
        var dropdowns = Array.prototype.slice.call(document.querySelectorAll('[data-dropdown]'));

        startWitaClock();

        if (navbar && !navbar.classList.contains('always-solid')) {
            var onScroll = function () {
                if (window.scrollY > 36) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            };
            onScroll();
            window.addEventListener('scroll', onScroll, { passive: true });
        }

        function closeAllDropdowns(except) {
            dropdowns.forEach(function (dd) {
                if (dd !== except) {
                    dd.classList.remove('open');
                    var btn = dd.querySelector('.nav-dropdown-toggle');
                    if (btn) btn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        function closeDrawer() {
            if (navDrawer) navDrawer.classList.remove('open');
            if (navOverlay) navOverlay.classList.remove('show');
            if (toggleBtn) {
                toggleBtn.setAttribute('aria-expanded', 'false');
                var icon = toggleBtn.querySelector('i');
                if (icon) icon.className = 'fas fa-bars';
            }
        }

        function openDrawer() {
            if (navDrawer) navDrawer.classList.add('open');
            if (navOverlay) navOverlay.classList.add('show');
            if (toggleBtn) {
                toggleBtn.setAttribute('aria-expanded', 'true');
                var icon = toggleBtn.querySelector('i');
                if (icon) icon.className = 'fas fa-times';
            }
        }

        dropdowns.forEach(function (dd) {
            var trigger = dd.querySelector('.nav-dropdown-toggle');
            var closeTimer = null;

            if (!trigger) return;

            trigger.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                var willOpen = !dd.classList.contains('open');
                closeAllDropdowns(willOpen ? dd : null);
                dd.classList.toggle('open', willOpen);
                trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });

            dd.addEventListener('mouseenter', function () {
                if (window.innerWidth <= 992) return;
                if (closeTimer) {
                    clearTimeout(closeTimer);
                    closeTimer = null;
                }
                closeAllDropdowns(dd);
                dd.classList.add('open');
                trigger.setAttribute('aria-expanded', 'true');
            });

            dd.addEventListener('mouseleave', function () {
                if (window.innerWidth <= 992) return;
                closeTimer = setTimeout(function () {
                    dd.classList.remove('open');
                    trigger.setAttribute('aria-expanded', 'false');
                }, 140);
            });
        });

        if (toggleBtn && navDrawer) {
            toggleBtn.addEventListener('click', function (e) {
                e.stopPropagation();
                if (navDrawer.classList.contains('open')) {
                    closeDrawer();
                } else {
                    openDrawer();
                }
            });
        }

        if (navOverlay) {
            navOverlay.addEventListener('click', function () {
                closeDrawer();
                closeAllDropdowns(null);
            });
        }

        if (navDrawer) {
            navDrawer.querySelectorAll('a[href]').forEach(function (link) {
                link.addEventListener('click', function () {
                    closeDrawer();
                    closeAllDropdowns(null);
                });
            });
        }

        document.addEventListener('click', function (e) {
            if (!e.target.closest('[data-dropdown]')) {
                closeAllDropdowns(null);
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeAllDropdowns(null);
                closeDrawer();
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHeaderControls);
    } else {
        initHeaderControls();
    }
})();
</script>
