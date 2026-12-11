<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CEKIDOT</title>
    <link rel="icon" href="{{ asset('assets/img/logo-sulteng.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
    <style>
        @font-face { font-family: 'Inter'; font-style: normal; font-weight: 400; font-display: swap; src: url('/assets/fonts/inter-400.woff2') format('woff2'); }
        @font-face { font-family: 'Inter'; font-style: normal; font-weight: 500; font-display: swap; src: url('/assets/fonts/inter-500.woff2') format('woff2'); }
        @font-face { font-family: 'Inter'; font-style: normal; font-weight: 600; font-display: swap; src: url('/assets/fonts/inter-600.woff2') format('woff2'); }
        @font-face { font-family: 'Inter'; font-style: normal; font-weight: 700; font-display: swap; src: url('/assets/fonts/inter-700.woff2') format('woff2'); }
        @font-face { font-family: 'Inter'; font-style: normal; font-weight: 800; font-display: swap; src: url('/assets/fonts/inter-800.woff2') format('woff2'); }
        @font-face { font-family: 'Inter'; font-style: normal; font-weight: 900; font-display: swap; src: url('/assets/fonts/inter-900.woff2') format('woff2'); }

        @view-transition {
            navigation: auto;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #09243b;
            background-image:
                radial-gradient(circle at 18% 20%, rgba(234, 179, 8, 0.16), transparent 42%),
                radial-gradient(circle at 82% 82%, rgba(56, 189, 248, 0.14), transparent 45%),
                repeating-linear-gradient(45deg, transparent 0 34px, rgba(255, 255, 255, 0.03) 34px 35px),
                radial-gradient(circle, rgba(255, 255, 255, 0.08) 1px, transparent 1px),
                linear-gradient(135deg, #071e33 0%, #0f3b5e 52%, #134a74 100%);
            background-size: 100% 100%, 100% 100%, 68px 68px, 26px 26px, 100% 100%;
            padding: 20px;
            overflow-x: hidden;
        }

        .login-overlay {
            position: fixed;
            inset: 0;
            background: radial-gradient(circle at 50% 45%, transparent 25%, rgba(5, 19, 34, 0.42) 100%);
            z-index: 0;
            pointer-events: none;
        }

        .login-card {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.93);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            padding: 40px 38px 34px;
            border-radius: 22px;
            width: 100%;
            max-width: 416px;
            box-shadow: 0 28px 70px -15px rgba(7, 25, 45, 0.38), inset 0 1px 0 rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.45);
            overflow: hidden;
            animation: loginCardIn 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
            transition: transform 0.28s ease, opacity 0.28s ease;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #0f3b5e 0%, #eab308 55%, #0f3b5e 100%);
            transform-origin: left center;
            animation: topAccentGrow 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .login-card.is-submitting {
            transform: scale(0.985);
            opacity: 0.92;
        }

        @keyframes loginCardIn {
            from {
                opacity: 0;
                transform: translateY(24px) scale(0.97);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes topAccentGrow {
            from { transform: scaleX(0); }
            to { transform: scaleX(1); }
        }

        @keyframes fieldRise {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes gentleErrorShake {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-6px); }
            45% { transform: translateX(5px); }
            70% { transform: translateX(-3px); }
            85% { transform: translateX(2px); }
        }

        .login-logo {
            text-align: center;
            margin-bottom: 14px;
            animation: fieldRise 0.45s cubic-bezier(0.22, 1, 0.36, 1) 0.05s both;
        }
        .login-logo img {
            height: 76px;
            width: auto;
            display: block;
            margin: 0 auto 8px;
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .login-logo:hover img {
            transform: translateY(-2px) scale(1.03);
        }
        .login-logo .brand-name {
            font-size: 27px;
            font-weight: 900;
            color: #0f3b5e;
            letter-spacing: 0.8px;
            line-height: 1.1;
        }
        .login-logo .brand-name span { color: #eab308; }
        .login-logo .brand-sub {
            font-size: 10.5px;
            color: #64748b;
            font-weight: 600;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .login-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 16px 0 18px;
            animation: fieldRise 0.45s cubic-bezier(0.22, 1, 0.36, 1) 0.09s both;
        }
        .login-divider .line {
            flex: 1;
            height: 1px;
            background: linear-gradient(to right, transparent, #cbd5e1, transparent);
        }
        .login-divider .text {
            font-size: 10.5px;
            color: #64748b;
            font-weight: 700;
            letter-spacing: 1.8px;
            text-transform: uppercase;
        }

        .login-title {
            text-align: center;
            margin-bottom: 22px;
            animation: fieldRise 0.45s cubic-bezier(0.22, 1, 0.36, 1) 0.12s both;
        }
        .login-title h2 {
            font-size: 20px;
            font-weight: 800;
            color: #0f3b5e;
        }
        .login-title p {
            font-size: 12.5px;
            color: #64748b;
            margin-top: 4px;
        }

        .alert-danger {
            background: #fef2f2;
            color: #991b1b;
            padding: 11px 14px;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 18px;
            border: 1px solid #fecaca;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: gentleErrorShake 0.4s ease-out both;
        }
        .alert-danger i {
            font-size: 16px;
            color: #dc2626;
            flex-shrink: 0;
        }

        .form-group {
            margin-bottom: 16px;
            opacity: 0;
            animation: fieldRise 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        .form-group.anim-field-1 { animation-delay: 0.15s; }
        .form-group.anim-field-2 { animation-delay: 0.21s; }

        .form-group label {
            display: block;
            font-weight: 600;
            font-size: 12.5px;
            color: #1e293b;
            margin-bottom: 6px;
            transition: color 0.2s ease;
        }
        .form-group:focus-within label {
            color: #0f3b5e;
        }

        .input-wrapper {
            position: relative;
        }
        .input-wrapper .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
            z-index: 2;
            pointer-events: none;
            transition: color 0.22s ease, transform 0.22s ease;
        }
        .input-wrapper input {
            width: 100%;
            padding: 12px 42px 12px 42px;
            border: 1.5px solid #dbe2ea;
            border-radius: 11px;
            font-size: 13.5px;
            font-family: inherit;
            background: #f8fafc;
            color: #0f172a;
            transition: border-color 0.22s ease, background-color 0.22s ease, box-shadow 0.22s ease, transform 0.2s ease;
        }
        .input-wrapper input:hover {
            border-color: #94a3b8;
            background: #ffffff;
        }
        .input-wrapper input:focus {
            outline: none;
            border-color: #0f3b5e;
            background: #ffffff;
            box-shadow: 0 6px 18px -6px rgba(15, 59, 94, 0.16);
        }
        .input-wrapper .focus-bar {
            position: absolute;
            left: 10px;
            right: 10px;
            bottom: 0;
            height: 2px;
            background: linear-gradient(90deg, #0f3b5e, #eab308);
            border-radius: 2px;
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 0.26s cubic-bezier(0.22, 1, 0.36, 1);
            pointer-events: none;
        }
        .input-wrapper:focus-within .focus-bar {
            transform: scaleX(1);
        }
        .input-wrapper:focus-within .input-icon {
            color: #0f3b5e;
            transform: translateY(-50%) scale(1.08);
        }
        .input-wrapper input::placeholder {
            color: #94a3b8;
            font-size: 13px;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #64748b;
            cursor: pointer;
            font-size: 15px;
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            z-index: 2;
            transition: color 0.18s ease, background-color 0.18s ease, transform 0.15s ease;
        }
        .toggle-password:hover {
            color: #0f3b5e;
            background: rgba(15, 59, 94, 0.08);
        }
        .toggle-password:active {
            transform: translateY(-50%) scale(0.9);
        }

        .submit-wrap {
            opacity: 0;
            animation: fieldRise 0.45s cubic-bezier(0.22, 1, 0.36, 1) 0.27s both;
            margin-top: 8px;
        }

        .btn-login {
            width: 100%;
            padding: 13.5px 18px;
            background: linear-gradient(135deg, #0f3b5e 0%, #174f7d 100%);
            color: #ffffff;
            border: none;
            border-radius: 12px;
            font-size: 14.5px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            letter-spacing: 0.3px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 20px -6px rgba(15, 59, 94, 0.42);
            transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.2s ease,
                        background 0.2s ease;
        }
        .btn-login::after {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 60%;
            height: 100%;
            background: linear-gradient(95deg, transparent 15%, rgba(255, 255, 255, 0.2) 50%, transparent 85%);
            transform: skewX(-18deg);
            transition: left 0.55s ease;
        }
        .btn-login:hover::after {
            left: 145%;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 26px -6px rgba(15, 59, 94, 0.5);
        }
        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login i {
            font-size: 16px;
            transition: transform 0.2s ease;
        }
        .btn-login:hover i {
            transform: translateX(3px);
        }

        .btn-login .spinner {
            display: none;
            width: 18px;
            height: 18px;
            border: 2.5px solid rgba(255, 255, 255, 0.32);
            border-top-color: #eab308;
            border-radius: 50%;
            animation: spin 0.75s linear infinite;
            flex-shrink: 0;
        }
        .btn-login .loading-label {
            display: none;
        }
        .btn-login.loading {
            cursor: wait;
            transform: none;
            background: #0b2d49;
        }
        .btn-login.loading .spinner,
        .btn-login.loading .loading-label {
            display: inline-block;
        }
        .btn-login.loading .btn-text,
        .btn-login.loading > i {
            display: none;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .login-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
            animation: fieldRise 0.45s cubic-bezier(0.22, 1, 0.36, 1) 0.31s both;
        }
        .login-footer a {
            color: #64748b;
            text-decoration: none;
            font-size: 12.5px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 4px 10px;
            border-radius: 8px;
            transition: color 0.18s ease, background-color 0.18s ease, transform 0.18s ease;
        }
        .login-footer a:hover {
            color: #0f3b5e;
            background: #f1f5f9;
        }
        .login-footer a:hover i {
            transform: translateX(-2px);
        }
        .login-footer a i {
            transition: transform 0.18s ease;
        }

        @media (prefers-reduced-motion: reduce) {
            .login-card, .login-card::before, .login-logo, .login-divider,
            .login-title, .form-group, .submit-wrap, .login-footer, .alert-danger {
                animation: none !important;
                opacity: 1 !important;
            }
            .btn-login, .input-wrapper input, .input-wrapper .focus-bar {
                transition: none !important;
            }
        }

        @media (max-width: 992px) {
            body { background-attachment: scroll; }
        }
        @media (max-width: 480px) {
            .login-card { padding: 30px 22px 26px; border-radius: 18px; }
            .login-logo img { height: 64px; }
            .login-logo .brand-name { font-size: 24px; }
            .login-title h2 { font-size: 18px; }
            .input-wrapper input { padding: 11px 38px 11px 38px; font-size: 13px; }
            .btn-login { padding: 12px; font-size: 14px; }
        }
    </style>
</head>
<body>
    <div class="login-overlay"></div>

    <div class="login-card" id="loginCard">
        <div class="login-logo">
            <img src="{{ asset('assets/img/logo-dispar.png') }}" alt="Logo Dinas Pariwisata Sulawesi Tengah">
            <div class="brand-name">CEK<span>IDOT</span></div>
            <div class="brand-sub">Cek IKU &amp; Dokumen Terpadu</div>
        </div>

        <div class="login-divider">
            <span class="line"></span>
            <span class="text">Portal Pegawai &amp; Admin</span>
            <span class="line"></span>
        </div>

        <div class="login-title">
            <h2>Selamat Datang</h2>
            <p>Masuk untuk mengelola data kinerja &amp; dokumen dinas</p>
        </div>

        @if(session('error'))
        <div class="alert-danger" role="alert">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ session('error') }}</span>
        </div>
        @endif

        @if($errors->any())
        <div class="alert-danger" role="alert">
            <i class="fas fa-exclamation-circle"></i>
            <span>{{ $errors->first() }}</span>
        </div>
        @endif

        <form method="post" id="loginForm" autocomplete="off">
            @csrf
            <div class="form-group anim-field-1">
                <label for="usernameInput">Username</label>
                <div class="input-wrapper">
                    <input type="text"
                           name="username"
                           id="usernameInput"
                           value="{{ old('username') }}"
                           placeholder="Masukkan username"
                           required
                           autofocus
                           autocomplete="username">
                    <span class="input-icon"><i class="fas fa-user"></i></span>
                    <span class="focus-bar" aria-hidden="true"></span>
                </div>
            </div>

            <div class="form-group anim-field-2">
                <label for="passwordInput">Password</label>
                <div class="input-wrapper">
                    <input type="password"
                           name="password"
                           id="passwordInput"
                           placeholder="Masukkan password"
                           required
                           autocomplete="current-password">
                    <span class="input-icon"><i class="fas fa-lock"></i></span>
                    <button type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Tampilkan atau sembunyikan password"
                            title="Tampilkan/Sembunyikan password">
                        <i class="fas fa-eye"></i>
                    </button>
                    <span class="focus-bar" aria-hidden="true"></span>
                </div>
            </div>

            <div class="submit-wrap">
                <button type="submit" class="btn-login" id="loginBtn">
                    <i class="fas fa-right-to-bracket"></i>
                    <span class="btn-text">Masuk ke Dashboard</span>
                    <span class="spinner" aria-hidden="true"></span>
                    <span class="loading-label">Memverifikasi...</span>
                </button>
            </div>
        </form>

        <div class="login-footer">
            <a href="{{ route('home') }}">
                <i class="fas fa-arrow-left"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var toggleBtn = document.getElementById('togglePassword');
        var passwordInput = document.getElementById('passwordInput');
        var loginCard = document.getElementById('loginCard');
        var loginForm = document.getElementById('loginForm');
        var loginBtn = document.getElementById('loginBtn');

        if (toggleBtn && passwordInput) {
            toggleBtn.addEventListener('click', function() {
                var isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                var icon = this.querySelector('i');
                if (icon) {
                    icon.className = isPassword ? 'fas fa-eye-slash' : 'fas fa-eye';
                }
            });
        }

        if (loginForm && loginBtn) {
            loginForm.addEventListener('submit', function(e) {
                if (typeof loginForm.checkValidity === 'function' && !loginForm.checkValidity()) {
                    return;
                }
                loginBtn.classList.add('loading');
                loginBtn.disabled = true;
                if (loginCard) {
                    loginCard.classList.add('is-submitting');
                }
            });
        }

        window.addEventListener('pageshow', function() {
            if (loginBtn) {
                loginBtn.classList.remove('loading');
                loginBtn.disabled = false;
            }
            if (loginCard) {
                loginCard.classList.remove('is-submitting');
            }
        });
    });
    </script>
</body>
</html>
