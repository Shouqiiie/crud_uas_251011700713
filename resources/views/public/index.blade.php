@extends('layouts.public')

@section('title', 'Katalog Aplikasi Mobile')

@section('content')
<section class="ad-header-band">
    <div class="container">
        <div class="row align-items-end g-3">
            <div class="col-lg-7">
                <h1 class="ad-page-title">Katalog Aplikasi Mobile</h1>
                <p class="ad-page-subtitle">
                    Daftar informasi aplikasi mobile yang tersimpan di AppDirectory.
                    @if ($totalAplikasi > 0)
                        Menampilkan <span class="ad-mono">{{ $totalAplikasi }}</span> aplikasi terdaftar.
                    @endif
                </p>
            </div>
            <div class="col-lg-5">
                <form method="GET" action="{{ route('home') }}" class="d-flex gap-2" role="search">
                    <label for="search-q" class="visually-hidden">Cari aplikasi atau developer</label>
                    <input
                        id="search-q"
                        type="search"
                        name="q"
                        value="{{ $q }}"
                        class="form-control"
                        placeholder="Cari nama aplikasi atau developer"
                    >
                    <button type="submit" class="btn btn-ad-primary text-nowrap">Cari</button>
                    @if ($q !== '')
                        <a href="{{ route('home') }}" class="btn btn-ad-outline text-nowrap">Reset</a>
                    @endif
                </form>
            </div>
        </div>
    </div>
</section>

<section class="container">
    @if ($aplikasi->count() === 0)
        <div class="ad-empty">
            <h2 class="h5 fw-semibold mb-2">
                @if ($q !== '')
                    Tidak ada hasil untuk "{{ $q }}"
                @else
                    Belum ada aplikasi yang terdaftar
                @endif
            </h2>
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
        <div class="row g-3 g-md-4">
            @foreach ($aplikasi as $app)
                <div class="col-12 col-sm-6 col-lg-4">
                    <article class="ad-card">
                        <div class="d-flex align-items-start gap-3">
                            <img
                                src="{{ $app->gambar_url }}"
                                alt="Ikon {{ $app->nama_aplikasi }}"
                                class="ad-app-icon"
                                onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder-app.png') }}';"
                            >
                            <div class="min-w-0 flex-grow-1">
                                <h2 class="ad-card-title text-truncate">{{ $app->nama_aplikasi }}</h2>
                                <p class="ad-card-dev text-truncate">{{ $app->developer }}</p>
                                <div class="mt-2">
                                    <span class="ad-version">v{{ ltrim($app->versi, 'vV') }}</span>
                                </div>
                            </div>
                        </div>

                        <p class="ad-card-desc">
                            {{ \Illuminate\Support\Str::limit($app->deskripsi, 125) }}
                        </p>

                        <div class="ad-card-footer">
                            <span class="ad-id-tag">ID #{{ $app->id_aplikasi }}</span>
                            <a href="{{ route('aplikasi.show', $app) }}" class="ad-link">
                                Lihat detail &rarr;
                            </a>
                        </div>
                    </article>
                </div>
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
