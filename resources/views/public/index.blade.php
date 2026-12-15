@extends('layouts.public')

@section('title', 'AppDirectory')

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/catalog.css') }}">
@endpush

@section('content')
<section class="catalog-hero">
    <div class="container">
        <div>
            <h1>Jelajahi <em>aplikasi.</em></h1>
            <form method="GET" action="{{ route('home') }}" role="search" class="catalog-search">
                <label for="search-q" class="visually-hidden">Cari nama aplikasi atau developer</label>
                <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/>
                </svg>
                <input id="search-q" type="search" name="q" value="{{ $q }}" placeholder="Cari aplikasi atau developer">
                <button type="submit" class="btn btn-ad-primary">Cari</button>
            </form>
        </div>
        @if ($aplikasi->count() >= 3)
            <div class="catalog-stack" aria-hidden="true">
                @foreach ($aplikasi->getCollection()->take(3) as $sample)
                    <div>
                        <img src="{{ $sample->gambar_url }}" alt="" onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder-app.png') }}'">
                        <span class="text-truncate">{{ $sample->nama_aplikasi }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="container catalog-list">
    <div class="catalog-heading">
        <h2>{{ $q === '' ? 'Semua aplikasi' : 'Hasil pencarian' }}</h2>
        <span>{{ $q === '' ? $totalAplikasi : $aplikasi->total() }} aplikasi</span>
        @if ($q !== '' && $aplikasi->isNotEmpty())
            <a class="ad-link ms-auto" href="{{ route('home') }}">Reset pencarian</a>
        @endif
    </div>
    @if ($aplikasi->count() === 0)
        <div class="ad-empty">
            <h3 class="h5 fw-semibold mb-2">
                @if ($q !== '')
                    Tidak ada hasil untuk "{{ $q }}"
                @else
                    Belum ada aplikasi yang terdaftar
                @endif
            </h3>
            <p class="text-secondary mb-3">
                @if ($q !== '')
                    Coba gunakan kata kunci nama aplikasi atau developer yang berbeda.
                @else
                    Data aplikasi mobile yang ditambahkan oleh administrator akan muncul di sini.
                @endif
            </p>
            @if ($q !== '')
                <a href="{{ route('home') }}" class="btn btn-ad-outline">Tampilkan semua aplikasi</a>
            @endif
        </div>
    @else
        <div class="catalog-grid">
            @foreach ($aplikasi as $app)
                <article class="catalog-card">
                    <div class="catalog-identity">
                        <img src="{{ $app->gambar_url }}" alt="Ikon {{ $app->nama_aplikasi }}" width="64" height="64"
                             onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder-app.png') }}'">
                        <div>
                            <h3><a class="stretched-link" href="{{ route('aplikasi.show', $app) }}">{{ $app->nama_aplikasi }}</a></h3>
                            <div class="catalog-dev">{{ $app->developer }}</div>
                        </div>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 19 19 5M6 5h13v13"/>
                        </svg>
                    </div>
                    <p>{{ \Illuminate\Support\Str::limit($app->deskripsi, 150) }}</p>
                    <footer>
                        <span>v{{ ltrim($app->versi, 'vV') }}</span>
                        <span>ID #{{ $app->id_aplikasi }}</span>
                    </footer>
                </article>
            @endforeach
        </div>

        @if ($aplikasi->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $aplikasi->links('pagination::bootstrap-5') }}
            </div>
        @endif
    @endif
</section>
@endsection
