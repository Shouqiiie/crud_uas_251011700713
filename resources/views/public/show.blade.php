@extends('layouts.public')

@section('title', $aplikasi->nama_aplikasi)

@section('content')
<section class="container py-4 py-md-5">
    <div class="mb-3">
        <a href="{{ route('home') }}" class="ad-link d-inline-flex align-items-center gap-1">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Kembali ke katalog</span>
        </a>
    </div>

    <div class="directory-panel p-4 p-md-5">
        <div class="d-flex flex-column flex-sm-row align-items-start gap-4 pb-4 border-bottom">
            <img
                src="{{ $aplikasi->gambar_url }}"
                alt="Ikon {{ $aplikasi->nama_aplikasi }}"
                class="ad-app-icon-lg"
                onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder-app.png') }}';"
            >
            <div class="flex-grow-1">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="ad-version">v{{ ltrim($aplikasi->versi, 'vV') }}</span>
                    <span class="ad-id-tag">ID #{{ $aplikasi->id_aplikasi }}</span>
                </div>
                <h1 class="ad-page-title">{{ $aplikasi->nama_aplikasi }}</h1>
                <p class="ad-page-subtitle">Dikembangkan oleh <strong class="text-dark fw-medium">{{ $aplikasi->developer }}</strong></p>
            </div>
        </div>

        <div class="row g-4 pt-4">
            <div class="col-md-8">
                <h2 class="h6 fw-semibold text-dark mb-2">Deskripsi aplikasi</h2>
                <p class="text-secondary mb-0" style="white-space: pre-line;">{{ $aplikasi->deskripsi }}</p>
            </div>
            <div class="col-md-4">
                <div class="p-3 rounded-2" style="background-color: var(--ad-surface-muted); border: 1px solid var(--ad-border);">
                    <h2 class="h6 fw-semibold text-dark mb-3">Informasi teknis</h2>
                    <dl class="mb-0 small">
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <dt class="text-secondary fw-normal">ID Aplikasi</dt>
                            <dd class="mb-0 ad-mono fw-medium">#{{ $aplikasi->id_aplikasi }}</dd>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <dt class="text-secondary fw-normal">Nama</dt>
                            <dd class="mb-0 fw-medium text-end">{{ $aplikasi->nama_aplikasi }}</dd>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <dt class="text-secondary fw-normal">Developer</dt>
                            <dd class="mb-0 fw-medium text-end">{{ $aplikasi->developer }}</dd>
                        </div>
                        <div class="d-flex justify-content-between pt-2">
                            <dt class="text-secondary fw-normal">Versi</dt>
                            <dd class="mb-0 ad-mono fw-medium">{{ $aplikasi->versi }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
