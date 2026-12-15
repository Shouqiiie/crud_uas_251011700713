<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'AppDirectory') — Katalog Aplikasi Mobile</title>
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}?v=directory-panel">
    @stack('styles')
</head>
<body>
    <header class="ad-navbar">
        <div class="container d-flex align-items-center justify-content-between gap-3">
            <a href="{{ route('home') }}" class="ad-brand">
                <span class="ad-brand-mark" aria-hidden="true">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                        <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                        <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                    </svg>
                </span>
                <span>AppDirectory</span>
            </a>

            <nav aria-label="Navigasi utama" class="d-flex align-items-center gap-2">
                @auth
                    <a href="{{ route('admin.aplikasi.index') }}" class="btn btn-ad-primary btn-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 20h9"></path>
                            <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4Z"></path>
                        </svg>
                        <span>Panel Admin</span>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ad-outline btn-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                            <polyline points="10 17 15 12 10 7"></polyline>
                            <line x1="15" y1="12" x2="3" y2="12"></line>
                        </svg>
                        <span>Masuk Admin</span>
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="ad-footer">
        <div class="container d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
            <span>AppDirectory — Katalog Data Aplikasi Mobile</span>
            <span>Muhammad Shouqi &middot; NIM <span class="ad-mono">251011700713</span></span>
        </div>
    </footer>

    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
