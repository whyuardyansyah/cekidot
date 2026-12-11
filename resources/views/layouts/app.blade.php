<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CEKIDOT - Dinas Pariwisata')</title>
    <link rel="icon" href="{{ asset('assets/img/logo-sulteng.png') }}" type="image/png">
    <link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <script type="speculationrules">
    {
        "prefetch": [
            {
                "where": {
                    "and": [
                        { "href_matches": "/*" },
                        { "not": { "href_matches": "/logout" } },
                        { "not": { "href_matches": "/storage/*" } },
                        { "not": { "href_matches": "/admin/*" } },
                        { "not": { "selector_matches": "[download], [data-no-prefetch]" } }
                    ]
                },
                "eagerness": "moderate"
            }
        ]
    }
    </script>
    @yield('styles')
    @stack('styles')
</head>
<body class="has-fixed-header">
    @include('includes.header')

    <main>
        @yield('content')
    </main>

    @include('includes.footer')

    <script src="{{ asset('assets/js/script.js') }}" defer></script>
    @yield('scripts')
    @stack('scripts')
</body>
</html>
