@extends('layouts.auth')

@section('title', 'Masuk Admin')

@section('content')
<a href="{{ route('home') }}" class="ad-brand login-brand">
    <span class="ad-brand-mark" aria-hidden="true">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/>
            <rect x="14" y="14" width="7" height="7" rx="1"/>
        </svg>
    </span>
    AppDirectory
</a>

<aside class="login-showcase" aria-label="Ilustrasi katalog aplikasi">
    <div>
        <p class="login-headline">Direktori<br>aplikasi <em>mobile.</em></p>
        <figure class="login-samples">
            <figcaption class="login-kicker">Contoh katalog</figcaption>
            @foreach ([['NoteNest', 'Studio Nusa', '1.2.0'], ['StudyFlow', 'EduLab', '2.0.1'], ['FitTrack', 'Motion Studio', '3.1.0']] as [$name, $developer, $version])
                <div class="login-entry">
                    <img width="52" height="52" src="{{ asset('assets/images/'.strtolower($name).'.png') }}" alt="">
                    <div><strong>{{ $name }}</strong><small>{{ $developer }}</small></div>
                    <span class="ad-version">v{{ $version }}</span>
                </div>
            @endforeach
        </figure>
    </div>
</aside>

<section class="login-access" aria-labelledby="login-title">
    <div>
        <p class="login-kicker">Panel administrator</p>
        <h1 id="login-title">Masuk</h1>
        <p class="login-intro">Gunakan akun admin untuk mengelola katalog aplikasi.</p>

        <form method="POST" action="{{ route('login.store') }}" novalidate id="login-form">
            @csrf
            <div class="mb-4">
                <label for="username" class="form-label">Username</label>
                <input id="username" type="text" name="username" value="{{ old('username') }}"
                    class="form-control @error('username') is-invalid @enderror"
                    placeholder="Masukkan username" autocomplete="username" required
                    @error('username') aria-invalid="true" aria-describedby="username-error" @enderror>
                @error('username')
                    <div id="username-error" role="alert" class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="position-relative">
                    <input id="password" type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan password" autocomplete="current-password" required
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    <button type="button" id="toggle-password" aria-controls="password" aria-label="Tampilkan password" hidden>
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                            <path d="M2 12Q12-4 22 12Q12 28 2 12Z"/>
                            <circle cx="12" cy="12" r="3"/>
                            <path class="eye-slash" d="M3 3l18 18"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <div id="password-error" role="alert" class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-ad-primary w-100">
                <span>Masuk ke panel</span>
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 12h16m-7-7 7 7-7 7"/></svg>
            </button>
        </form>
        <a href="{{ route('home') }}" class="ad-link login-return"><span aria-hidden="true">←</span> Kembali ke katalog publik</a>
    </div>
</section>
@endsection
