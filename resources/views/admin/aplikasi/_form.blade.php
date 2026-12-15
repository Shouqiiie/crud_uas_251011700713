@php
    $isEdit = isset($aplikasi);
@endphp

<div class="row g-3">
    @if ($isEdit)
        <div class="col-md-3">
            <label for="id_aplikasi" class="form-label">ID Aplikasi</label>
            <input
                id="id_aplikasi"
                type="text"
                class="form-control ad-mono bg-light"
                value="{{ $aplikasi->id_aplikasi }}"
                readonly
                disabled
            >
        </div>
    @endif

    <div class="{{ $isEdit ? 'col-md-9' : 'col-12' }}">
        <label for="nama_aplikasi" class="form-label">Nama aplikasi <span class="text-danger">*</span></label>
        <input
            id="nama_aplikasi"
            type="text"
            name="nama_aplikasi"
            value="{{ old('nama_aplikasi', $aplikasi->nama_aplikasi ?? '') }}"
            class="form-control @error('nama_aplikasi') is-invalid @enderror"
            maxlength="150"
            required
        >
        @error('nama_aplikasi')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-7">
        <label for="developer" class="form-label">Developer <span class="text-danger">*</span></label>
        <input
            id="developer"
            type="text"
            name="developer"
            value="{{ old('developer', $aplikasi->developer ?? '') }}"
            class="form-control @error('developer') is-invalid @enderror"
            maxlength="150"
            required
        >
        @error('developer')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-5">
        <label for="versi" class="form-label">Versi <span class="text-danger">*</span></label>
        <input
            id="versi"
            type="text"
            name="versi"
            value="{{ old('versi', $aplikasi->versi ?? '') }}"
            class="form-control ad-mono @error('versi') is-invalid @enderror"
            placeholder="Contoh: 1.0.0 atau 2.3-beta"
            maxlength="50"
            required
        >
        @error('versi')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="4"
            class="form-control @error('deskripsi') is-invalid @enderror"
            maxlength="5000"
            required
        >{{ old('deskripsi', $aplikasi->deskripsi ?? '') }}</textarea>
        @error('deskripsi')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="gambar" class="form-label">
            Gambar / Ikon aplikasi
            @if (! $isEdit)
                <span class="text-danger">*</span>
            @else
                <span class="text-secondary fw-normal">(opsional, kosongkan jika tidak diganti)</span>
            @endif
        </label>

        <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
            <img
                id="gambarPreview"
                src="{{ $isEdit ? $aplikasi->gambar_url : asset('assets/images/placeholder-app.png') }}"
                alt="{{ $isEdit ? 'Gambar ' . $aplikasi->nama_aplikasi : 'Pratinjau gambar' }}"
                class="ad-preview-box {{ $isEdit ? '' : 'd-none' }}"
                onerror="this.onerror=null;this.src='{{ asset('assets/images/placeholder-app.png') }}';"
            >
            <div class="flex-grow-1">
                <input
                    id="gambar"
                    type="file"
                    name="gambar"
                    accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                    class="form-control @error('gambar') is-invalid @enderror"
                    {{ $isEdit ? '' : 'required' }}
                >
                <div class="form-text text-secondary" id="gambarPreviewHint">
                    Format didukung: JPG, JPEG, atau PNG. Ukuran maksimal 2 MB.
                </div>
                @error('gambar')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>
