@extends('layouts.auth')

@section('title', 'Masuk Admin')

@section('content')
<div class="ad-auth-wrap">
    <div class="text-center mb-4">
        <a href="{{ route('home') }}" class="ad-brand justify-content-center mb-2">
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
        <h1 class="ad-page-title">Masuk Administrator</h1>
        <p class="ad-page-subtitle">Gunakan akun admin untuk mengelola data aplikasi mobile</p>
    </div>

    <div class="ad-panel p-4">
        <form method="POST" action="{{ route('login.store') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input
                    id="username"
                    type="text"
                    name="username"
                    value="{{ old('username') }}"
                    class="form-control @error('username') is-invalid @enderror"
                    autocomplete="username"
                    required
                    autofocus
                >
                @error('username')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    autocomplete="current-password"
                    required
                >
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-ad-primary w-100">Masuk</button>
        </form>
    </div>

    <div class="text-center mt-3">
        <a href="{{ route('home') }}" class="ad-link">Kembali ke katalog publik</a>
    </div>
</div>
@endsection
