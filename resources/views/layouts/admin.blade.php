<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin - CEKIDOT')</title>
    <link rel="icon" href="{{ asset('assets/img/logo-sulteng.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
    <style>
        @font-face { font-family: 'Inter'; font-style: normal; font-weight: 400; font-display: swap; src: url('/assets/fonts/inter-400.woff2') format('woff2'); }
        @font-face { font-family: 'Inter'; font-style: normal; font-weight: 500; font-display: swap; src: url('/assets/fonts/inter-500.woff2') format('woff2'); }
        @font-face { font-family: 'Inter'; font-style: normal; font-weight: 600; font-display: swap; src: url('/assets/fonts/inter-600.woff2') format('woff2'); }
        @font-face { font-family: 'Inter'; font-style: normal; font-weight: 700; font-display: swap; src: url('/assets/fonts/inter-700.woff2') format('woff2'); }
        @font-face { font-family: 'Inter'; font-style: normal; font-weight: 800; font-display: swap; src: url('/assets/fonts/inter-800.woff2') format('woff2'); }

        @view-transition {
            navigation: auto;
        }
        .main-content > .overlay {
            animation: adminEntryFade 0.24s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        @keyframes adminEntryFade {
            from { opacity: 0.72; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @media (prefers-reduced-motion: reduce) {
            .main-content > .overlay { animation: none; }
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <button class="sidebar-toggle" id="sidebarToggle"><i class="fas fa-bars"></i></button>

    @include('includes.sidebar')

    <main class="main-content">
        <div class="overlay">
            @yield('content')
        </div>
    </main>

    <script>
        var toggle = document.getElementById('sidebarToggle');
        var sidebar = document.querySelector('.sidebar');
        var overlay = document.getElementById('sidebarOverlay');

        function openSidebar() {
            sidebar.classList.add('open');
            overlay.classList.add('show');
            toggle.querySelector('i').className = 'fas fa-times';
        }
        function closeSidebar() {
            sidebar.classList.remove('open');
            overlay.classList.remove('show');
            toggle.querySelector('i').className = 'fas fa-bars';
        }

        toggle.addEventListener('click', function() {
            sidebar.classList.contains('open') ? closeSidebar() : openSidebar();
        });
        overlay.addEventListener('click', closeSidebar);

        function updateSidebarClock() {
            var now = new Date();
            var h = String(now.getHours()).padStart(2,'0');
            var m = String(now.getMinutes()).padStart(2,'0');
            var s = String(now.getSeconds()).padStart(2,'0');
            var el = document.getElementById('sidebarClock');
            if (el) el.textContent = h + ':' + m + ':' + s;
        }
        updateSidebarClock();
        setInterval(updateSidebarClock, 1000);

        // Prefetch link sidebar admin saat hover agar perpindahan menu dashboard terasa instan
        (function() {
            var prefetched = new Set();
            document.querySelectorAll('.sidebar-nav a[href]').forEach(function(link) {
                link.addEventListener('pointerenter', function() {
                    var href = this.getAttribute('href') || '';
                    if (!href || href.charAt(0) === '#' || prefetched.has(this.href)) return;
                    if (this.href === window.location.href) return;
                    prefetched.add(this.href);
                    var el = document.createElement('link');
                    if (el.relList && el.relList.supports && el.relList.supports('prefetch')) {
                        el.rel = 'prefetch';
                        el.as = 'document';
                        el.href = this.href;
                        document.head.appendChild(el);
                    }
                }, { passive: true });
            });
        })();
    </script>
    @yield('scripts')
</body>
</html>
