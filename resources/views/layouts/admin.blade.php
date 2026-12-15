<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin') — AppDirectory</title>
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}?v=directory-description">
</head>
<body>
    <header class="ad-navbar">
        <div class="container d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('admin.aplikasi.index') }}" class="ad-brand">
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
                <span class="text-muted small d-none d-sm-inline">Administrasi</span>
            </div>

            <nav aria-label="Navigasi admin" class="d-flex align-items-center gap-2">
                <a href="{{ route('home') }}" class="btn btn-ad-outline btn-icon">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
                        <polyline points="15 3 21 3 21 9"></polyline>
                        <line x1="10" y1="14" x2="21" y2="3"></line>
                    </svg>
                    <span class="d-none d-sm-inline">Katalog Publik</span>
                </a>

                <span class="small text-secondary px-2 d-none d-md-inline">
                    {{ auth()->user()->username }}
                </span>

                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-ad-danger-outline btn-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <main class="py-4">
        <div class="container">
            @if (session('success'))
                <div class="ad-alert ad-alert-success mb-3" role="status">
                    <span>{{ session('success') }}</span>
                    <button type="button" class="btn-close btn-sm" aria-label="Tutup pesan" onclick="this.parentElement.remove()"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="ad-alert ad-alert-danger mb-3" role="alert">
                    <span>{{ session('error') }}</span>
                    <button type="button" class="btn-close btn-sm" aria-label="Tutup pesan" onclick="this.parentElement.remove()"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <footer class="ad-footer">
        <div class="container d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2">
            <span>Panel Administrasi AppDirectory</span>
            <span>UAS Rekayasa Web &middot; <span class="ad-mono">251011700713</span></span>
        </div>
    </footer>

    <script src="{{ asset('assets/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>
</html>
