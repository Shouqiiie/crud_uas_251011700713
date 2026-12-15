@extends('layouts.admin')

@section('title', 'Edit Aplikasi')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.aplikasi.index') }}" class="ad-link d-inline-flex align-items-center gap-1">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        <span>Kembali ke daftar</span>
    </a>
</div>

<div class="ad-panel p-4 p-md-5" style="max-width: 760px;">
    <h1 class="ad-page-title mb-1">Edit Aplikasi Mobile</h1>
    <p class="ad-page-subtitle mb-4">Perbarui informasi untuk <strong>{{ $aplikasi->nama_aplikasi }}</strong>.</p>

    <form method="POST" action="{{ route('admin.aplikasi.update', $aplikasi) }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('admin.aplikasi._form', ['aplikasi' => $aplikasi])

        <div class="d-flex gap-2 mt-4 pt-3 border-top">
            <button type="submit" class="btn btn-ad-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.aplikasi.index') }}" class="btn btn-ad-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
